<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $data = [
            [
                'nim' => '230001',
                'nama' => 'Budi',
                'prodi' => 'Informatika',
                'sks' => 100,
                'ipk' => 3.7
            ],
            [
                'nim' => '230002',
                'nama' => 'Sari',
                'prodi' => 'Sistem Informasi',
                'sks' => 70,
                'ipk' => 3.2
            ],
        ];

        return view('index', compact('data'));
    }
}
