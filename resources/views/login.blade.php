<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Pengguna - BPS Jateng</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    <!-- KIRI: Info + gambar -->
    <div class="w-1/2 bg-orange-500 text-white p-12 relative flex flex-col justify-between">
        <div>
            <div class="flex items-center gap-3 mb-8">
                <img src="{{ asset('img/logo_bps.png') }}" alt="Logo BPS" class="w-16">
                <div class="text-white leading-tight">
                    <p class="text-sm font-medium">Badan Pusat Statistik</p>
                    <p class="text-sm">Provinsi Jawa Tengah</p>
                </div>
            </div>
            <h1 class="text-3xl font-bold uppercase leading-tight">
                Sistem Pengelolaan<br>Perangkat Teknologi Informasi
            </h1>
            <p class="mt-4 text-white/90">Badan Pusat Statistik Provinsi Jawa Tengah</p>
        </div>

        <div class="relative w-full flex justify-start mt-auto">
            <img src="{{ asset('img/operator.png') }}" alt="Ilustrasi Operator" class="w-[300px]">
        </div>

        <div class="absolute bottom-4 left-4 text-xs text-white/80">
            &copy; 2025 Badan Pusat Statistik Provinsi Jawa Tengah
        </div>
    </div>

    <!-- KANAN: Form login -->
    <div class="w-1/2 bg-[#fefefe] flex items-center justify-center">
        <form action="{{ route('login.process') }}" method="POST" class="bg-white rounded-2xl shadow-xl p-10 w-[380px]">
            @csrf
            <h2 class="text-2xl font-semibold text-center text-sky-700 mb-6">Login Pengguna</h2>

            <div class="mb-4">
                <label class="block mb-1 text-gray-700">Username</label>
                <input type="text" name="username" class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-sky-400">
                @error('username')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1 text-gray-700">Password</label>
                <input type="password" name="password" class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-sky-400">
            </div>

            <div class="flex items-center mb-4">
                <input type="checkbox" id="remember" name="remember" class="mr-2">
                <label for="remember" class="text-sm text-gray-600">Remember</label>
            </div>

            <button type="submit" class="w-full py-2 bg-orange-500 text-white font-semibold rounded-md hover:bg-orange-600 transition">
                Login
            </button>

            <div class="text-center mt-4">
                <a href="#" class="text-sm text-sky-500 hover:underline">Lupa kata sandi</a>
            </div>
        </form>
    </div>

</body>
</html>
