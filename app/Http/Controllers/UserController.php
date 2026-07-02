<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $allowedRoles = ['admin', 'warga'];
        if (auth()->user()->peran === 'owner') {
            $allowedRoles[] = 'owner';
        }

        $request->validate([
            'nama_lengkap' => 'required|string|max:255|unique:users,nama_lengkap',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'peran' => ['required', 'string', Rule::in($allowedRoles)],
            'wilayah_rw' => 'required_if:peran,warga|nullable|string|max:100',
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.unique' => 'Nama lengkap sudah terdaftar.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'peran.required' => 'Peran wajib dipilih.',
            'wilayah_rw.required_if' => 'Wilayah RW wajib diisi jika peran adalah Warga.',
        ]);

        User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'peran' => $request->peran,
            'wilayah_rw' => $request->peran === 'warga' ? $request->wilayah_rw : null,
            'tgl_terdaftar' => now(),
            'status' => 'Aktif',
        ]);

        \App\Models\ActivityLog::log(
            'Menambahkan Pengguna Baru',
            'Admin',
            'Menambahkan ' . $request->nama_lengkap . ' sebagai ' . (ucfirst($request->peran)) . '.',
            'success'
        );

        return redirect('/admin?tab=users')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        // Security constraint: admin cannot edit owner
        if ($user->peran === 'owner' && auth()->user()->peran !== 'owner') {
            return redirect('/admin?tab=users')->with('error', 'Anda tidak memiliki hak akses untuk mengubah data pemilik (Owner).');
        }

        $allowedRoles = ['admin', 'warga'];
        if (auth()->user()->peran === 'owner') {
            $allowedRoles[] = 'owner';
        }

        $request->validate([
            'nama_lengkap' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'nama_lengkap')->ignore($user->id),
            ],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:8',
            'peran' => ['required', 'string', Rule::in($allowedRoles)],
            'wilayah_rw' => 'required_if:peran,warga|nullable|string|max:100',
            'status' => 'required|string|in:Aktif,Nonaktif',
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.unique' => 'Nama lengkap sudah terdaftar.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
            'peran.required' => 'Peran wajib dipilih.',
            'wilayah_rw.required_if' => 'Wilayah RW wajib diisi jika peran adalah Warga.',
            'status.required' => 'Status wajib dipilih.',
        ]);

        $data = [
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
            'peran' => $request->peran,
            'wilayah_rw' => $request->peran === 'warga' ? $request->wilayah_rw : null,
            'status' => $request->status,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Security constraint: admin cannot deactivate or demote themselves
        if (auth()->id() === $user->id) {
            if ($request->status === 'Nonaktif') {
                return redirect('/admin?tab=users')->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
            }
            if ($request->peran !== $user->peran) {
                return redirect('/admin?tab=users')->with('error', 'Anda tidak dapat mengubah peran Anda sendiri.');
            }
        }

        $user->update($data);

        // Keep compost logs in sync
        $user->compostLogs()->update([
            'nama_penyumbang' => $user->nama_lengkap,
            'wilayah_rw' => $user->wilayah_rw ?? '-',
        ]);

        \App\Models\ActivityLog::log(
            'Memperbarui Data Pengguna',
            'Admin',
            'Memperbarui informasi data diri ' . $user->nama_lengkap . '.',
            'success'
        );

        return redirect('/admin?tab=users')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        // Security constraint: admin cannot delete owner
        if ($user->peran === 'owner' && auth()->user()->peran !== 'owner') {
            return redirect('/admin?tab=users')->with('error', 'Anda tidak memiliki hak akses untuk menghapus data pemilik (Owner).');
        }

        // Don't allow an admin to delete their own account
        if (auth()->id() === $user->id) {
            return redirect('/admin?tab=users')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $name = $user->nama_lengkap;
        // Delete associated compost logs first to prevent any orphan records or email triggers
        $user->compostLogs()->delete();
        $user->delete();

        \App\Models\ActivityLog::log(
            'Menghapus Pengguna',
            'Admin',
            'Menghapus akun pengguna ' . $name . '.',
            'warning'
        );

        return redirect('/admin?tab=users')->with('success', 'Pengguna berhasil dihapus.');
    }

    /**
     * Update the authenticated user's profile.
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'nama_lengkap' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'nama_lengkap')->ignore($user->id),
            ],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.unique' => 'Nama lengkap sudah terdaftar.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
        ]);

        $user->update([
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
        ]);

        // Keep compost logs in sync
        $user->compostLogs()->update([
            'nama_penyumbang' => $request->nama_lengkap,
        ]);

        \App\Models\ActivityLog::log(
            'Memperbarui Profil Mandiri',
            'Admin',
            'Memperbarui informasi profil mandiri.',
            'success'
        );

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }

    /**
     * Send a custom email from admin to user.
     */
    public function sendCustomEmail(Request $request, User $user)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
        ], [
            'subject.required' => 'Subjek email wajib diisi.',
            'title.required' => 'Judul pesan wajib diisi.',
            'message.required' => 'Isi pesan wajib diisi.',
        ]);

        try {
            \Illuminate\Support\Facades\Mail::to($user->email)->send(
                new \App\Mail\AdminCustomMail(
                    $user,
                    $request->subject,
                    $request->title,
                    $request->message
                )
            );

            // Log this email to DB
            \App\Models\EmailLog::log(
                auth()->id(),
                auth()->user()->nama_lengkap,
                $user->email,
                $user->nama_lengkap,
                $request->subject,
                $request->title,
                $request->message,
                'custom'
            );

            \App\Models\ActivityLog::log(
                'Mengirim Email ke Pengguna',
                'Admin',
                'Mengirim email kustom ke ' . $user->nama_lengkap . ' (' . $request->subject . ').',
                'info'
            );

            return redirect('/admin?tab=users')->with('success', 'Email berhasil dikirim ke ' . $user->nama_lengkap . '.');
        } catch (\Exception $e) {
            logger('Gagal mengirim email kustom dari admin: ' . $e->getMessage());
            return redirect('/admin?tab=users')->with('error', 'Gagal mengirim email: ' . $e->getMessage());
        }
    }

    /**
     * Send a broadcast email from admin to all citizens or all users.
     */
    public function sendBroadcastEmail(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'target' => 'required|string|in:semua,warga,admin,spesifik',
        ], [
            'subject.required' => 'Subjek email wajib diisi.',
            'title.required' => 'Judul pesan wajib diisi.',
            'message.required' => 'Isi pesan wajib diisi.',
            'target.required' => 'Target penerima wajib dipilih.',
        ]);

        if ($request->target === 'spesifik') {
            $request->validate([
                'user_id' => 'required|exists:users,id',
            ], [
                'user_id.required' => 'Pengguna spesifik wajib dipilih.',
                'user_id.exists' => 'Pengguna tidak ditemukan.',
            ]);

            $recipient = User::find($request->user_id);
            
            try {
                \Illuminate\Support\Facades\Mail::to($recipient->email)->send(
                    new \App\Mail\AdminCustomMail(
                        $recipient,
                        $request->subject,
                        $request->title,
                        $request->message
                    )
                );
                
                // Log custom email to DB
                \App\Models\EmailLog::log(
                    auth()->id(),
                    auth()->user()->nama_lengkap,
                    $recipient->email,
                    $recipient->nama_lengkap,
                    $request->subject,
                    $request->title,
                    $request->message,
                    'custom'
                );

                \App\Models\ActivityLog::log(
                    'Mengirim Email ke Pengguna',
                    'Admin',
                    'Mengirim email kustom ke ' . $recipient->nama_lengkap . ' (' . $request->subject . ').',
                    'info'
                );

                return redirect('/admin?tab=emails')->with('success', 'Email berhasil dikirim ke ' . $recipient->nama_lengkap . '.');
            } catch (\Exception $e) {
                logger('Gagal kirim email spesifik: ' . $e->getMessage());
                return redirect('/admin?tab=emails')->with('error', 'Gagal mengirim email: ' . $e->getMessage());
            }
        }

        $query = User::where('status', 'Aktif');
        if ($request->target === 'warga') {
            $query->where('peran', 'warga');
        } elseif ($request->target === 'admin') {
            $query->where('peran', 'admin');
        }

        $recipients = $query->get();

        if ($recipients->isEmpty()) {
            return redirect('/admin?tab=emails')->with('error', 'Tidak ada penerima aktif untuk target yang dipilih.');
        }

        $successCount = 0;
        $failedCount = 0;

        foreach ($recipients as $recipient) {
            try {
                \Illuminate\Support\Facades\Mail::to($recipient->email)->send(
                    new \App\Mail\AdminCustomMail(
                        $recipient,
                        $request->subject,
                        $request->title,
                        $request->message
                    )
                );
                $successCount++;
            } catch (\Exception $e) {
                logger('Gagal kirim broadcast ke ' . $recipient->email . ': ' . $e->getMessage());
                $failedCount++;
            }
        }

        // Log broadcast email to DB
        \App\Models\EmailLog::log(
            auth()->id(),
            auth()->user()->nama_lengkap,
            'Broadcast (' . ucfirst($request->target) . ')',
            'Semua Penerima (' . $successCount . ' Terkirim)',
            $request->subject,
            $request->title,
            $request->message,
            'broadcast'
        );

        \App\Models\ActivityLog::log(
            'Mengirim Email Broadcast',
            'Admin',
            'Mengirim email broadcast ke target ' . $request->target . ' (' . $successCount . ' terkirim, ' . $failedCount . ' gagal).',
            'success'
        );

        return redirect('/admin?tab=emails')->with('success', 'Broadcast selesai! ' . $successCount . ' email berhasil dikirim.');
    }
}
