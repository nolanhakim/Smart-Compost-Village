<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Compost Village - Notifikasi Admin</title>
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
            white-space: pre-line;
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
                <h2 class="title">{{ $title }}</h2>
            </div>

            <div class="divider"></div>

            <!-- Body Content -->
             <div class="intro-text">Halo <strong>{{ $user->nama_lengkap }}</strong>,

{{ $messageContent }}</div>

            <div class="divider"></div>

            <div class="intro-text" style="font-size: 13px; color: #64748b; margin-bottom: 0; text-align: center;">
                Anda dapat mengakses akun Anda dan layanan sistem kami melalui platform online Smart Compost Village.
            </div>
        </div>

        <!-- Footer -->
        <div class="footer-text">
            Smart Compost Village © 2026<br>
            Sistem Pengelolaan Sampah Organik Modern berbasis Komunitas<br>
            Surat ini dikirimkan oleh administrator sistem, mohon untuk tidak membalas email ini secara langsung.
        </div>
    </div>
</body>
</html>
