<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            display: flex; 
            flex-direction: column; 
            min-height: 100vh; 
        }
        main { flex: 1; }
        .navbar-header { background: #2c3e50; padding: 15px 20px; }
        .navbar-header .brand { color: white; font-size: 16px; font-weight: 500; margin: 0; }
        .footer { background: #2c3e50; color: #ddd; padding: 15px 0; margin-top: auto; }
        .footer-text { text-align: center; font-size: 14px; }
    </style>
</head>
<body>
    <div class="navbar-header">
        <p class="brand">Daftar Mahasiswa</p>
    </div>

    <main class="container mt-4">
        <h1 class="mb-4">Daftar Mahasiswa</h1>
        <p>Silakan <a href="{{ route('login') }}">login</a> untuk melihat data.</p>
    </main>

    <footer class="footer">
        <div class="container">
            <p class="footer-text">© 2025 Daftar Mahasiswa | Nama: [Isi dengan Nama Anda] | NIM: [Isi dengan NIM Anda]</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
