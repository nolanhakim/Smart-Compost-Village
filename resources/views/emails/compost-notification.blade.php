<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Compost Village - Notifikasi</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #fafbfc;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 24px;
            font-weight: 800;
            color: #1e5c3f;
            display: inline-block;
            margin-bottom: 10px;
            text-decoration: none;
        }
        .title {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 10px 0;
        }
        .subtitle {
            font-size: 14px;
            color: #64748b;
            margin: 0;
        }
        .divider {
            height: 1px;
            background-color: #f1f5f9;
            margin: 25px 0;
        }
        .intro-text {
            font-size: 14px;
            line-height: 1.6;
            color: #334155;
            margin-bottom: 25px;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            background-color: #f8fafc;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #f1f5f9;
        }
        .details-row {
            border-bottom: 1px solid #f1f5f9;
        }
        .details-row:last-child {
            border-bottom: none;
        }
        .details-label {
            padding: 16px 20px;
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            width: 35%;
        }
        .details-value {
            padding: 16px 20px;
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
        }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: 700;
            border-radius: 9999px;
            text-transform: uppercase;
        }
        .badge-success {
            background-color: #d1e7dd;
            color: #0f5132;
        }
        .footer-text {
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
            margin-top: 30px;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <!-- Header -->
            <div class="header">
                <div class="logo">Smart Compost Village</div>
                @if($type === 'submitted')
                    <h2 class="title">Setoran Sampah Berhasil Diterima</h2>
                    <p class="subtitle">Terima kasih atas kontribusi Anda menjaga kebersihan desa.</p>
                @elseif($type === 'reminder_h14')
                    <h2 class="title">Pengingat H-14 Pengomposan</h2>
                    <p class="subtitle">Proses dekomposisi sampah organik sedang berlangsung.</p>
                @elseif($type === 'reminder_h7')
                    <h2 class="title">Pengingat H-7 Pengomposan</h2>
                    <p class="subtitle">Kompos Anda diperkirakan akan siap dalam waktu 7 hari.</p>
                @elseif($type === 'reminder_h30')
                    <h2 class="title">Estimasi Kematangan Kompos (Hari Ke-30)</h2>
                    <p class="subtitle">Kompos Anda diperkirakan telah memasuki tahap kematangan.</p>
                @elseif($type === 'reminder_h45')
                    <h2 class="title">Batas Akhir Siklus Pengomposan (Hari Ke-45)</h2>
                    <p class="subtitle">Proses pengomposan telah selesai sepenuhnya.</p>
                @endif
            </div>

            <div class="divider"></div>

            <!-- Body Content -->
             <div class="intro-text">
                @if($type === 'submitted')
                    Halo <strong>{{ $log->user->nama_lengkap ?? $log->nama_penyumbang }}</strong>, setoran sampah organik baru Anda telah berhasil dicatat ke dalam sistem. Tim kami akan terus memantau proses pengomposan ini. Berikut adalah rincian setoran Anda:
                @elseif($type === 'reminder_h14')
                    Halo <strong>{{ $log->user->nama_lengkap ?? $log->nama_penyumbang }}</strong>, setoran sampah organik Anda telah berjalan selama 16 hari (H-14 menuju estimasi kematangan). Proses pembusukan berjalan dengan baik dan suhu internal terpantau stabil.
                @elseif($type === 'reminder_h7')
                    Halo <strong>{{ $log->user->nama_lengkap ?? $log->nama_penyumbang }}</strong>, setoran sampah organik Anda telah berjalan selama 23 hari (H-7 menuju estimasi kematangan). Tekstur sampah saat ini mulai melunak dan berubah warna menjadi kecokelatan.
                @elseif($type === 'reminder_h30')
                    Halo <strong>{{ $log->user->nama_lengkap ?? $log->nama_penyumbang }}</strong>, kompos Anda diperkirakan telah memasuki tahap kematangan. Silakan lakukan pemeriksaan warna, aroma, tekstur, dan suhu. Apabila kompos belum matang sempurna, proses dapat dilanjutkan hingga sekitar hari ke-45.
                @elseif($type === 'reminder_h45')
                    Halo <strong>{{ $log->user->nama_lengkap ?? $log->nama_penyumbang }}</strong>, setoran sampah organik Anda kini telah memasuki hari ke-45. Silakan lakukan pengecekan akhir dan lakukan pemanenan kompos berkualitas Anda.
                @endif
            </div>

            <!-- Details Card -->
            <table class="details-table">
                <tr class="details-row">
                    <td class="details-label">ID Setoran</td>
                    <td class="details-value">LOG-{{ \Illuminate\Support\Carbon::parse($log->tanggal_input)->format('Y') }}-{{ str_pad($log->id, 3, '0', STR_PAD_LEFT) }}</td>
                </tr>
                <tr class="details-row">
                    <td class="details-label">Nama Penyumbang</td>
                    <td class="details-value">{{ $log->user->nama_lengkap ?? $log->nama_penyumbang }}</td>
                </tr>
                <tr class="details-row">
                    <td class="details-label">Jenis Sampah</td>
                    <td class="details-value">{{ $log->jenis_sampah }}</td>
                </tr>
                <tr class="details-row">
                    <td class="details-label">Berat Sampah</td>
                    <td class="details-value" style="color: #1e5c3f; font-weight: 800;">{{ number_format($log->berat_sampah, 1) }} Kg</td>
                </tr>
                <tr class="details-row">
                    <td class="details-label">Tanggal Setor</td>
                    <td class="details-value">{{ \Illuminate\Support\Carbon::parse($log->tanggal_input)->translatedFormat('d F Y') }}</td>
                </tr>
                <tr class="details-row">
                    <td class="details-label">Estimasi Panen</td>
                    <td class="details-value" style="color: #d97706; font-weight: 700;">{{ \Illuminate\Support\Carbon::parse($log->tanggal_panen_estimasi)->translatedFormat('d F Y') }}</td>
                </tr>
            </table>

            <div class="divider"></div>

            <div class="intro-text" style="font-size: 13px; color: #64748b; margin-bottom: 0; text-align: center;">
                Anda dapat memantau status setoran dan estimasi panen secara berkala melalui platform online kami.
            </div>
        </div>

        <!-- Footer -->
        <div class="footer-text">
            Smart Compost Village © 2026<br>
            Sistem Pengelolaan Sampah Organik Modern berbasis Komunitas<br>
            Surat ini dikirimkan secara otomatis oleh sistem, mohon untuk tidak membalas email ini.
        </div>
    </div>
</body>
</html>
