<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Home - SIPPTI+</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            sidebar.classList.toggle('-translate-x-full');
            mainContent.classList.toggle('ml-0');
            mainContent.classList.toggle('ml-64');
        }
    </script>
</head>
<body class="bg-gray-100 text-gray-900 flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <div id="sidebar" class="bg-[#003366] text-white w-64 p-6 space-y-4 fixed h-full -translate-x-full transition-transform duration-300 ease-in-out z-30">
        <a href="{{ route('home') }}" class="block py-2 hover:bg-[#002244] rounded {{ request()->routeIs('home') ? 'bg-[#002244] font-bold' : '' }}">Home</a>
        <a href="{{ route('kerusakan.index') }}" class="block py-2 hover:bg-[#002244] rounded {{ request()->routeIs('kerusakan.*') ? 'bg-[#002244] font-bold' : '' }}">Kerusakan</a>
        <a href="{{ route('peminjaman.index') }}" class="block py-2 hover:bg-[#002244] rounded {{ request()->routeIs('peminjaman.*') ? 'bg-[#002244] font-bold' : '' }}">Peminjaman</a>

        <form action="{{ route('logout') }}" method="POST" class="pt-4">
            @csrf
            <button type="submit" class="w-full bg-red-500 hover:bg-red-600 px-3 py-2 rounded">Logout</button>
        </form>
    </div>

    <!-- Main Content -->
    <div id="main-content" class="flex-1 flex flex-col ml-0 transition-all duration-300 ease-in-out min-h-screen">

        <!-- Header -->
        <header class="flex justify-between items-center bg-[#003366] text-white px-6 py-4">
            <div class="flex items-center space-x-4">
                <button onclick="toggleSidebar()" class="text-white focus:outline-none text-2xl">&#9776;</button>
                <h1 class="text-xl font-semibold">SIPPTI+</h1>
            </div>
        </header>

        <!-- Content -->
        <main class="flex-1 p-6 bg-gray-100">
            <h2 class="text-2xl font-bold mb-4">Selamat datang, {{ auth()->user()->nama }} 👋</h2>
            <p class="text-gray-700">NIP: {{ auth()->user()->nip }}</p>
            <p class="text-gray-700">Bidang: {{ auth()->user()->bidang }}</p>

            <div class="mt-6">
                <p class="text-gray-700">Gunakan menu di sidebar untuk mengelola <b>Kerusakan</b> atau <b>Peminjaman</b>.</p>
            </div>
        </main>
    </div>

</body>
</html>