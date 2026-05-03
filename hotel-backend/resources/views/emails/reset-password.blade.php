<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px;
        }
        .info-box {
            background-color: #e8f4fd;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            border-left: 4px solid #2a5298;
        }
        .kode {
            background-color: #f0f0f0;
            padding: 15px;
            text-align: center;
            font-size: 32px;
            letter-spacing: 5px;
            font-weight: bold;
            color: #2a5298;
            border-radius: 8px;
            margin: 20px 0;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 15px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #eee;
        }
        .warning {
            color: #e74c3c;
            font-size: 12px;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Hotel Management System</h1>
            <p>Reset Password</p>
        </div>
        
        <div class="content">
            <div class="info-box">
                <strong>📋 Informasi Akun:</strong><br>
                Nama: {{ $nama_user }}<br>
                Role: {{ $role }}<br>
                Email Akun: {{ $user_email }}
            </div>
            
            <p>Berikut adalah kode verifikasi untuk mereset password akun di atas:</p>
            
            <div class="kode">
                {{ $kode }}
            </div>
            
            <p>Kode ini hanya berlaku selama <strong>15 menit</strong>.</p>
            <p>Jika Anda tidak merasa melakukan permintaan ini, abaikan email ini.</p>
            
            <div class="warning">
                ⚠️ Jangan berikan kode ini kepada siapapun demi keamanan akun Anda.
            </div>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} Hotel Management System. All rights reserved.</p>
            <p>Email ini dikirim secara otomatis, mohon tidak membalas email ini.</p>
        </div>
    </div>
</body>
</html>