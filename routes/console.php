<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\CompostLog;
use App\Mail\CompostNotificationMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Carbon;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Daily scheduler for compost harvest reminders
Schedule::call(function () {
    $today = Carbon::today();

    // H-14 Reminder (14 days before tanggal_panen_estimasi, i.e. Day 16)
    $logsH14 = CompostLog::whereDate('tanggal_panen_estimasi', $today->copy()->addDays(14))->get();
    foreach ($logsH14 as $log) {
        if ($log->user && $log->user->email) {
            Mail::to($log->user->email)->send(new CompostNotificationMail($log, 'reminder_h14'));
        }
    }

    // H-7 Reminder (7 days before tanggal_panen_estimasi, i.e. Day 23)
    $logsH7 = CompostLog::whereDate('tanggal_panen_estimasi', $today->copy()->addDays(7))->get();
    foreach ($logsH7 as $log) {
        if ($log->user && $log->user->email) {
            Mail::to($log->user->email)->send(new CompostNotificationMail($log, 'reminder_h7'));
        }
    }

    // Hari H-30 / Estimasi Kematangan (exact target date, Day 30)
    $logsH30 = CompostLog::whereDate('tanggal_panen_estimasi', $today)->get();
    foreach ($logsH30 as $log) {
        if ($log->user && $log->user->email) {
            Mail::to($log->user->email)->send(new CompostNotificationMail($log, 'reminder_h30'));
        }
    }

    // Hari Ke-45 / Tahap Akhir (15 days after tanggal_panen_estimasi, Day 45)
    $logsH45 = CompostLog::whereDate('tanggal_panen_estimasi', $today->copy()->subDays(15))->get();
    foreach ($logsH45 as $log) {
        if ($log->user && $log->user->email) {
            Mail::to($log->user->email)->send(new CompostNotificationMail($log, 'reminder_h45'));
        }
    }
})->daily();

// Test command to trigger reminders instantly
Artisan::command('compost:test-reminders', function () {
    $this->info('Memulai pengecekan pengingat panen kompos...');
    $today = Carbon::today();
    $sentCount = 0;

    // H-14 Reminder
    $logsH14 = CompostLog::whereDate('tanggal_panen_estimasi', $today->copy()->addDays(14))->get();
    $this->info('Ditemukan ' . $logsH14->count() . ' setoran untuk pengingat H-14.');
    foreach ($logsH14 as $log) {
        if ($log->user && $log->user->email) {
            Mail::to($log->user->email)->send(new CompostNotificationMail($log, 'reminder_h14'));
            $this->line('Mengirim email H-14 ke: ' . $log->user->email . ' (Setoran #' . $log->id . ')');
            $sentCount++;
        }
    }

    // H-7 Reminder
    $logsH7 = CompostLog::whereDate('tanggal_panen_estimasi', $today->copy()->addDays(7))->get();
    $this->info('Ditemukan ' . $logsH7->count() . ' setoran untuk pengingat H-7.');
    foreach ($logsH7 as $log) {
        if ($log->user && $log->user->email) {
            Mail::to($log->user->email)->send(new CompostNotificationMail($log, 'reminder_h7'));
            $this->line('Mengirim email H-7 ke: ' . $log->user->email . ' (Setoran #' . $log->id . ')');
            $sentCount++;
        }
    }

    // H-30 Reminder
    $logsH30 = CompostLog::whereDate('tanggal_panen_estimasi', $today)->get();
    $this->info('Ditemukan ' . $logsH30->count() . ' setoran untuk pengingat Hari ke-30 (Maturity).');
    foreach ($logsH30 as $log) {
        if ($log->user && $log->user->email) {
            Mail::to($log->user->email)->send(new CompostNotificationMail($log, 'reminder_h30'));
            $this->line('Mengirim email H-30 ke: ' . $log->user->email . ' (Setoran #' . $log->id . ')');
            $sentCount++;
        }
    }

    // H-45 Reminder
    $logsH45 = CompostLog::whereDate('tanggal_panen_estimasi', $today->copy()->subDays(15))->get();
    $this->info('Ditemukan ' . $logsH45->count() . ' setoran untuk pengingat Hari ke-45 (Extended).');
    foreach ($logsH45 as $log) {
        if ($log->user && $log->user->email) {
            Mail::to($log->user->email)->send(new CompostNotificationMail($log, 'reminder_h45'));
            $this->line('Mengirim email H-45 ke: ' . $log->user->email . ' (Setoran #' . $log->id . ')');
            $sentCount++;
        }
    }

    $this->info('Selesai! Total email pengingat terkirim: ' . $sentCount);
})->purpose('Mengirimkan email pengingat panen secara instan untuk testing');

// Send custom test email
Artisan::command('compost:send-test-email {email} {type=submitted} {log_id?}', function ($email, $type, $log_id = null) {
    $validTypes = ['submitted', 'reminder_h14', 'reminder_h7', 'reminder_h30', 'reminder_h45'];
    if (!in_array($type, $validTypes)) {
        $this->error('Tipe tidak valid! Pilih: submitted, reminder_h14, reminder_h7, reminder_h30, atau reminder_h45.');
        return;
    }

    if ($log_id) {
        $log = CompostLog::find($log_id);
        if (!$log) {
            $this->error('Log setoran dengan ID #' . $log_id . ' tidak ditemukan di database.');
            return;
        }
    } else {
        // Fetch the latest log
        $log = CompostLog::latest()->first();
        if (!$log) {
            // Fallback: create a mock log in the database if there is none
            $user = User::first() ?? User::create([
                'nama_lengkap' => 'Nolan Tino',
                'email' => $email,
                'password' => bcrypt('password'),
                'peran' => 'warga',
                'wilayah_rw' => 'RW 02',
                'status' => 'Aktif',
                'tgl_terdaftar' => now(),
            ]);

            $log = CompostLog::create([
                'user_id' => $user->id,
                'nama_penyumbang' => $user->nama_lengkap,
                'wilayah_rw' => $user->wilayah_rw ?? '-',
                'berat_sampah' => 4.5,
                'jenis_sampah' => 'Campuran',
                'tanggal_input' => now()->format('Y-m-d'),
                'tanggal_panen_estimasi' => now()->addDays(30)->format('Y-m-d'),
                'sync_status' => 'pending',
            ]);
        }
    }

    $this->info('Mengirim test email (' . $type . ') untuk Setoran ID #' . $log->id . ' (Penyumbang: ' . $log->nama_penyumbang . ') ke: ' . $email);

    Mail::to($email)->send(new CompostNotificationMail($log, $type));
    
    $this->info('Test email tipe "' . $type . '" berhasil dicatat ke storage/logs/laravel.log!');
})->purpose('Mengirim test email setoran dengan tipe spesifik ke alamat email spesifik');
