@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <!-- Header dalam halaman -->
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-gray-800">Laporan Kerusakan</h1>
        <div class="flex items-center space-x-2">
            <input type="text" placeholder="Search..." class="rounded border px-2 py-1 text-sm" />
            <button class="bg-sky-500 text-white px-3 py-1 text-sm rounded">Search</button>
        </div>
    </div>

    <!-- Tombol Tambah -->
    <div class="flex justify-end mb-2">
        <button onclick="document.getElementById('modalLapor').classList.remove('hidden')"
                class="bg-sky-500 hover:bg-sky-600 text-white px-3 py-1 rounded text-sm">
            + Lapor/Tambah
        </button>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border border-collapse">
            <thead class="bg-blue-900 text-white">
                <tr>
                    <th class="px-2 py-2 border">No</th>
                    <th class="px-2 py-2 border">ID Barang</th>
                    <th class="px-2 py-2 border">NIP</th>
                    <th class="px-2 py-2 border">Tanggal Lapor</th>
                    <th class="px-2 py-2 border">Deskripsi</th>
                    <th class="px-2 py-2 border">Petugas Penerima</th>
                    <th class="px-2 py-2 border">Petugas Perbaikan</th>
                    <th class="px-2 py-2 border">Status</th>
                    <th class="px-2 py-2 border">Unduh/Cetak</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kerusakans as $index => $item)
                <tr class="border">
                    <td class="px-2 py-1 border">{{ $index + 1 }}</td>
                    <td class="px-2 py-1 border">{{ $item->id_barang }}</td>
                    <td class="px-2 py-1 border">{{ auth()->user()->nip }}</td>
                    <td class="px-2 py-1 border">{{ $item->created_at->format('Y-m-d') }}</td>
                    <td class="px-2 py-1 border">{{ $item->deskripsi }}</td>
                    <td class="px-2 py-1 border">{{ $item->petugas_penerima ?? '-' }}</td>
                    <td class="px-2 py-1 border">{{ $item->petugas_perbaikan ?? '-' }}</td>
                    <td class="px-2 py-1 border">
                        @if($item->status == 'diproses')
                            <span class="text-green-600 font-semibold">Diproses</span>
                        @else
                            <span class="text-yellow-600 font-semibold">Dalam Antrean</span>
                        @endif
                    </td>
                    <td class="px-2 py-1 border">
                        <div class="dropdown relative">
                            <button class="bg-blue-700 text-white px-2 py-1 rounded inline-flex items-center">↓</button>
                            <ul class="dropdown-menu absolute hidden bg-white text-black mt-1 border rounded shadow-lg">
                                <li><a href="{{ route('kerusakan.download', $item->id) }}" class="block px-4 py-2 hover:bg-gray-100">Unduh PDF</a></li>
                                <li><a href="{{ route('kerusakan.cetak', $item->id) }}" class="block px-4 py-2 hover:bg-gray-100">Cetak</a></li>
                            </ul>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-4">Belum ada laporan kerusakan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Form Tambah -->
<div id="modalLapor" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg">
        <div class="flex justify-between items-center bg-blue-900 text-white px-4 py-2 rounded-t-lg">
            <h2 class="text-lg font-bold">Form Laporan Kerusakan</h2>
            <button onclick="document.getElementById('modalLapor').classList.add('hidden')">✕</button>
        </div>
        <form method="POST" action="{{ route('kerusakan.store') }}" enctype="multipart/form-data" class="p-4 space-y-3">
            @csrf
            <div>
                <label class="block text-sm">Nama</label>
                <input type="text" value="{{ auth()->user()->nama }}" readonly class="w-full border px-2 py-1 rounded">
            </div>
            <div>
                <label class="block text-sm">NIP</label>
                <input type="text" value="{{ auth()->user()->nip }}" readonly class="w-full border px-2 py-1 rounded">
            </div>
            <div>
                <label class="block text-sm">Bidang</label>
                <input type="text" value="{{ auth()->user()->bidang }}" readonly class="w-full border px-2 py-1 rounded">
            </div>
            <div>
                <label class="block text-sm">Pilih Merk</label>
                <select name="id_barang" class="w-full border px-2 py-1 rounded">
                    @foreach($barang as $b)
                        <option value="{{ $b->id }}">{{ $b->merk }} - {{ $b->nama_barang }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm">Upload File (opsional)</label>
                <input type="file" name="file" class="w-full border px-2 py-1 rounded">
            </div>
            <div>
                <label class="block text-sm">Tanggal</label>
                <input type="text" value="{{ now()->format('Y-m-d') }}" readonly class="w-full border px-2 py-1 rounded">
            </div>
            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="document.getElementById('modalLapor').classList.add('hidden')" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">Batal</button>
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">Submit</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Dropdown interaction
    document.querySelectorAll(".dropdown").forEach(function(dropdown) {
        dropdown.addEventListener("mouseenter", function () {
            this.querySelector(".dropdown-menu").classList.remove("hidden");
        });
        dropdown.addEventListener("mouseleave", function () {
            this.querySelector(".dropdown-menu").classList.add("hidden");
        });
    });
</script>
@endsection
