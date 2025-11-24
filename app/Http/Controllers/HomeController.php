<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Kerusakan;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil data dari session
        $nip    = session('nip');
        $nama   = session('nama');
        $bidang = session('bidang');

        // Ambil data dari model masing-masing controller
        // (PeminjamanController biasanya ambil dari Peminjaman::all())
        // (KerusakanController biasanya ambil dari Kerusakan::all())
        $peminjaman = Peminjaman::all();
        $kerusakan  = Kerusakan::all();

        // Kirim semua data ke view index.blade.php
        return view('index', compact('nip', 'nama', 'bidang', 'peminjaman', 'kerusakan'));
    }
}
