<!DOCTYPE html>
<html>
<head>
    <title>Di Luar Jam Kerja</title>
    <style>
        body { font-family: Arial; text-align: center; padding: 50px; }
        .alert { background: #ff9800; padding: 20px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="alert">
        <h2> Akses Ditolak</h2>
        <p>{{ session('message') }}</p>
        <p>Silakan coba lagi pada jam kerja (Senin-Jumat, 08:00 - 17:00 WIB).</p>
        <a href="/">Kembali ke Beranda</a>
    </div>
</body>
</html>