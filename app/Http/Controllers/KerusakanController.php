<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kerusakan;
use Illuminate\Support\Facades\Auth;

class KerusakanController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/login')->withErrors('Silakan login dulu');
        }

        $kerusakans = Kerusakan::where('nip', $user->nip)
            ->when($request->q, function ($qBuilder, $q) {
                $qBuilder->where('deskripsi_rusak', 'like', "%{$q}%");
            })
            ->orderByDesc('tgl_lapor')
            ->paginate(10);

        // ✅ variabel harus sama
        return view('home', [
            'tab' => 'kerusakan',
            'kerusakans' => $kerusakans,
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/login')->withErrors('Silakan login dulu');
        }

        $request->validate([
            'id_barang' => 'required',
            'deskripsi_rusak' => 'required',
        ]);

        Kerusakan::create([
            'id_rusak' => uniqid("RUS"),
            'id_barang' => $request->id_barang,
            'nip' => $user->nip,
            'deskripsi_rusak' => $request->deskripsi_rusak,
            'penanganan' => 'Dalam antrean',
            'tgl_lapor' => now(),
        ]);

        return redirect()->route('kerusakan.index')->with('success', 'Laporan kerusakan berhasil ditambahkan');
    }
}
