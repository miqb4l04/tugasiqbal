<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $nip = session('nip');

        if (!$nip) {
            return redirect('/login')->withErrors('Silakan login dulu');
        }

        $query = Peminjaman::where('nip', $nip)
            ->when($request->q, function ($qBuilder, $q) {
                $qBuilder->where('keperluan', 'like', "%{$q}%");
            });

        $peminjaman = $query->orderByDesc('tgl_pinjam')->paginate(10);

        return view('user.peminjaman.index', compact('peminjaman'));
    }

    public function store(Request $request)
    {
        $nip  = session('nip');
        $nama = session('nama');

        if (!$nip || !$nama) {
            return redirect('/login')->withErrors('Silakan login dulu');
        }

        $request->validate([
            'tgl_rencana_kembali' => 'required|date',
            'keperluan'           => 'required',
        ]);

        Peminjaman::create([
            'id_pinjam'           => uniqid("PIN"),
            'nama'                => $nama,
            'nip'                 => $nip,
            'tgl_pinjam'          => now(),
            'tgl_rencana_kembali' => $request->tgl_rencana_kembali,
            'keperluan'           => $request->keperluan,
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil ditambahkan');
    }
}
