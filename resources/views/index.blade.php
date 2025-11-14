<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Mahasiswa</title>

    {{-- Masukkan CSS dari header tadi --}}
    @include('layouts.styles')
</head>
<body>

    @include('layouts.header')

    <div style="padding: 20px;">
        <h1>Daftar Mahasiswa</h1>

        @auth
            {{-- Tampilkan data mahasiswa --}}
        @else
            <p>Silakan <a href="{{ route('login') }}">login</a> untuk melihat data.</p>
        @endauth
    </div>

    @include('layouts.footer')

</body>
</html>
