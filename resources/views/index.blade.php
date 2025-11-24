@extends('layouts.app') <!-- ganti sesuai layout utama -->

@section('content')
<div class="container mx-auto p-4">

    <!-- Info User dari session -->
    <div class="mb-6 p-4 bg-gray-100 rounded">
        <p><strong>NIP:</strong> {{ $nip }}</p>
        <p><strong>Nama:</strong> {{ $nama }}</p>
        <p><strong>Bidang:</strong> {{ $bidang }}</p>
    </div>

    <!-- Section Peminjaman -->
    <h2 class="text-xl font-bold mb-2">Data Peminjaman</h2>
    <table class="w-full border border-gray-300 mb-6">
        <thead class="bg-gray-200">
            <tr>
                <th class="border px-2 py-1">No</th>
                <th class="border px-2 py-1">Nama Peminjam</th>
                <th class="border px-2 py-1">Tanggal Pinjam</th>
                <th class="border px-2 py-1">Barang</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjaman as $i => $pinjam)
                <tr>
                    <td class="border px-2 py-1">{{ $i + 1 }}</td>
                    <td class="border px-2 py-1">{{ $pinjam->nama }}</td>
                    <td class="border px-2 py-1">{{ $pinjam->tgl_pinjam }}</td>
                    <td class="border px-2 py-1">{{ $pinjam->barang }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Section Kerusakan -->
    <h2 class="text-xl font-bold mb-2">Data Kerusakan</h2>
    <table class="w-full border border-gray-300">
        <thead class="bg-gray-200">
            <tr>
                <th class="border px-2 py-1">No</th>
                <th class="border px-2 py-1">Nama Barang</th>
                <th class="border px-2 py-1">Keterangan</th>
                <th class="border px-2 py-1">Tanggal Lapor</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kerusakan as $i => $kerus)
                <tr>
                    <td class="border px-2 py-1">{{ $i + 1 }}</td>
                    <td class="border px-2 py-1">{{ $kerus->nama_barang }}</td>
                    <td class="border px-2 py-1">{{ $kerus->keterangan }}</td>
                    <td class="border px-2 py-1">{{ $kerus->tgl_lapor }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
