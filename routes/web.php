<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ➕ Tambahkan route untuk index di sini
Route::get('/index', function () {
    return view('index');
})->name('index');

// Route daftar mahasiswa (sample data)
Route::get('/daftar-mahasiswa', function () {
    $mahasiswa = [
        ['nim' => '120221001', 'nama' => 'Andi', 'prodi' => 'Teknologi Informasi', 'sks' => 150, 'ipk' => 3.80, 'status' => 'Lulus', 'kategori' => 'Mahasiswa Akhir'],
        ['nim' => '120221002', 'nama' => 'Budi', 'prodi' => 'Sistem Informasi', 'sks' => 90,  'ipk' => 3.50, 'status' => 'Belum Lulus', 'kategori' => 'Mahasiswa Madya'],
        ['nim' => '120221003', 'nama' => 'Citra', 'prodi' => 'Rekayasa Perangkat Lunak', 'sks' => 70,  'ipk' => 3.20, 'status' => 'Belum Lulus', 'kategori' => 'Mahasiswa Baru'],
        ['nim' => '120221004', 'nama' => 'Dewi', 'prodi' => 'Teknik Elektro', 'sks' => 140, 'ipk' => 3.90, 'status' => 'Belum Lulus', 'kategori' => 'Mahasiswa Akhir'],
    ];

    return view('daftar_mahasiswa', compact('mahasiswa'));
})->middleware('auth')->name('daftar-mahasiswa');

require __DIR__.'/auth.php';
