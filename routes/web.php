<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Models\User;
use Illuminate\Support\Carbon;

/*
|--------------------------------------------------------------------------
| Guest Routes (only accessible when NOT logged in)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::get('/register', function () {
        return view('auth.register');
    });

    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');

    Route::get('/check-email', function (\Illuminate\Http\Request $request) {
        $exists = \App\Models\User::where('email', $request->query('email'))->exists();
        return response()->json(['exists' => $exists]);
    })->middleware('throttle:20,1');

    Route::get('/check-name', function (\Illuminate\Http\Request $request) {
        $exists = \App\Models\User::where('nama_lengkap', $request->query('name'))->exists();
        return response()->json(['exists' => $exists]);
    })->middleware('throttle:20,1');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes (only accessible when logged in)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/profile', [App\Http\Controllers\UserController::class, 'updateProfile'])->name('profile.update');

    // Warga Dashboard (Redirect admins and owners to /admin)
    Route::get('/', function () {
        if (auth()->user()->peran === 'admin' || auth()->user()->peran === 'owner') {
            return redirect('/admin')->with('success', session('success'))->with('error', session('error'));
        }

        // Fetch logs for the logged-in citizen
        $logs = \App\Models\CompostLog::where('user_id', auth()->id())->orderBy('id', 'asc')->get();

        $formattedLogs = $logs->map(function($log) {
            return [
                'db_id' => $log->id,
                'id' => 'LOG-' . Carbon::parse($log->tanggal_input)->format('Y') . '-' . str_pad($log->id, 3, '0', STR_PAD_LEFT),
                'name' => $log->nama_penyumbang,
                'rw' => $log->wilayah_rw,
                'weight' => (float)$log->berat_sampah,
                'category' => $log->jenis_sampah,
                'date' => Carbon::parse($log->tanggal_input)->translatedFormat('d M Y'),
                'rawDate' => $log->tanggal_input,
                'harvestDate' => Carbon::parse($log->tanggal_panen_estimasi)->translatedFormat('d M Y'),
                'syncStatus' => $log->sync_status,
            ];
        });

        return view('welcome', compact('formattedLogs'));
    });

    // Admin Dashboard (requires admin role)
    Route::middleware('admin')->group(function () {
        Route::get('/admin', function () {
            $users = User::all();
            
            $formattedUsers = $users->map(function($user) {
                // Generate initials
                $words = explode(' ', $user->nama_lengkap);
                $initials = '';
                foreach ($words as $w) {
                    $initials .= strtoupper($w[0] ?? '');
                }
                $initials = substr($initials, 0, 2);

                // Define roles in UI format
                $roleName = $user->peran === 'owner' ? 'Owner' : ($user->peran === 'admin' ? 'Admin' : 'Warga');

                // Define RW in UI format
                $rwName = ($user->peran === 'admin' || $user->peran === 'owner') ? '-' : ($user->wilayah_rw ?? '-');

                // Clean RW name to match UI filters (e.g., "RW 02 / RW 05" -> "RW 02")
                $rwClean = $rwName;
                if (preg_match('/(RW\s*\d+)/i', $rwName, $matches)) {
                    $rwClean = $matches[1];
                }

                // Deterministic background for avatar initials based on user ID
                $bgs = [
                    'bg-[#1e5c3f] text-white', 
                    'bg-blue-600 text-white', 
                    'bg-emerald-600 text-white', 
                    'bg-orange-600 text-white', 
                    'bg-purple-600 text-white', 
                    'bg-indigo-600 text-white', 
                    'bg-teal-600 text-white'
                ];
                $bg = $bgs[$user->id % count($bgs)];

                return [
                    'db_id' => $user->id,
                    'id' => 'USR-' . str_pad($user->id, 3, '0', STR_PAD_LEFT),
                    'name' => $user->nama_lengkap,
                    'email' => $user->email,
                    'role' => $roleName,
                    'rw' => $rwClean,
                    'status' => $user->status,
                    'initials' => $initials,
                    'bg' => $bg,
                    'joined' => $user->tgl_terdaftar ? Carbon::parse($user->tgl_terdaftar)->translatedFormat('d M Y') : '-',
                    'raw_rw' => $user->wilayah_rw,
                ];
            });

            $logs = \App\Models\CompostLog::orderBy('id', 'asc')->get();

            $formattedLogs = $logs->map(function($log) {
                return [
                    'db_id' => $log->id,
                    'id' => 'LOG-' . Carbon::parse($log->tanggal_input)->format('Y') . '-' . str_pad($log->id, 3, '0', STR_PAD_LEFT),
                    'name' => $log->nama_penyumbang,
                    'rw' => $log->wilayah_rw,
                    'weight' => (float)$log->berat_sampah,
                    'category' => $log->jenis_sampah,
                    'date' => Carbon::parse($log->tanggal_input)->translatedFormat('d M Y'),
                    'rawDate' => $log->tanggal_input,
                    'harvestDate' => Carbon::parse($log->tanggal_panen_estimasi)->translatedFormat('d M Y'),
                    'syncStatus' => $log->sync_status,
                ];
            });

            $activities = \App\Models\ActivityLog::orderBy('created_at', 'desc')->get();

            $formattedActivities = $activities->map(function($act) {
                $words = explode(' ', $act->username);
                $initials = '';
                foreach ($words as $w) {
                    $initials .= strtoupper($w[0] ?? '');
                }
                $initials = substr($initials, 0, 2);

                $bg = 'bg-[#1e5c3f] text-white';
                if ($act->user_role === 'Owner') {
                    $bg = 'bg-amber-600 text-white';
                } elseif ($act->user_role === 'Warga') {
                    $bg = 'bg-purple-600 text-white';
                }

                return [
                    'id' => 'ACT-' . $act->created_at->format('Y') . '-' . str_pad($act->id, 3, '0', STR_PAD_LEFT),
                    'user' => $act->username,
                    'role' => $act->user_role,
                    'action' => $act->action,
                    'category' => $act->category,
                    'time' => $act->created_at->translatedFormat('d M Y, H.i.s'),
                    'details' => $act->details,
                    'status' => $act->status,
                    'initials' => $initials,
                    'bg' => $bg
                ];
            });

            $emailLogs = \App\Models\EmailLog::orderBy('created_at', 'desc')->get();

            $formattedEmails = $emailLogs->map(function($email) {
                return [
                    'id' => 'EML-' . $email->created_at->format('Y') . '-' . str_pad($email->id, 3, '0', STR_PAD_LEFT),
                    'db_id' => $email->id,
                    'sender' => $email->sender_name,
                    'recipient_email' => $email->recipient_email,
                    'recipient_name' => $email->recipient_name,
                    'subject' => $email->subject,
                    'title' => $email->title,
                    'message' => $email->message,
                    'type' => $email->type === 'broadcast' ? 'Broadcast' : ($email->type === 'password_reset' ? 'Password Reset' : ($email->type === 'compost_reminder' ? 'Reminder Kompos' : 'Kustom')),
                    'time' => $email->created_at->translatedFormat('d M Y, H.i.s'),
                ];
            });

            return view('admin', compact('formattedUsers', 'formattedLogs', 'formattedActivities', 'formattedEmails'));
        });

        Route::post('/admin/users', [App\Http\Controllers\UserController::class, 'store'])->name('admin.users.store');
        Route::put('/admin/users/{user}', [App\Http\Controllers\UserController::class, 'update'])->name('admin.users.update');
        Route::delete('/admin/users/{user}', [App\Http\Controllers\UserController::class, 'destroy'])->name('admin.users.destroy');
        Route::post('/admin/users/{user}/send-email', [App\Http\Controllers\UserController::class, 'sendCustomEmail'])->name('admin.users.send-email');
        Route::post('/admin/emails/broadcast', [App\Http\Controllers\UserController::class, 'sendBroadcastEmail'])->name('admin.emails.broadcast');
        Route::post('/admin/log-sync', function () {
            \App\Models\ActivityLog::log(
                'Melakukan Sinkronisasi Google Sheets',
                'Sistem',
                'Berhasil mensinkronkan data setoran warga ke Google Sheets.',
                'success'
            );
            return response()->json(['success' => true]);
        });
        Route::delete('/admin/deposits/{log}', [App\Http\Controllers\CompostLogController::class, 'destroy'])->name('admin.deposits.destroy');
    });

    // Compost Log Submission
    Route::post('/deposits', [App\Http\Controllers\CompostLogController::class, 'store'])->name('deposits.store');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
