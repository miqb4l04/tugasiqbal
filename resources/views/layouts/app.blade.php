<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'SIPPTI+')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
        }
    </script>
</head>
<body class="bg-gray-100 flex">

    <!-- Sidebar -->
    <div id="sidebar" class="bg-blue-700 text-white w-64 p-6 space-y-4 fixed h-full -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out z-30">
        <h2 class="text-lg font-bold mb-6">SIPPTI+</h2>
        <a href="{{ route('home') }}" class="block py-2 px-2 rounded {{ request()->routeIs('home') ? 'bg-blue-900 font-bold' : 'hover:bg-blue-800' }}">Home</a>
        <a href="{{ route('kerusakan.index') }}" class="block py-2 px-2 rounded {{ request()->routeIs('kerusakan.*') ? 'bg-blue-900 font-bold' : 'hover:bg-blue-800' }}">Kerusakan</a>
        <a href="{{ route('peminjaman.index') }}" class="block py-2 px-2 rounded {{ request()->routeIs('peminjaman.*') ? 'bg-blue-900 font-bold' : 'hover:bg-blue-800' }}">Peminjaman</a>
        <form action="{{ route('logout') }}" method="POST" class="mt-6">
            @csrf
            <button type="submit" class="w-full text-left bg-red-500 hover:bg-red-600 px-3 py-2 rounded">Logout</button>
        </form>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col ml-0 md:ml-64 transition-all duration-300 ease-in-out">
        <!-- Header -->
        <header class="flex items-center bg-blue-600 text-white px-6 py-4">
            <button onclick="toggleSidebar()" class="text-2xl mr-4 md:hidden">&#9776;</button>
            <h1 class="text-lg font-semibold">@yield('title', 'Dashboard')</h1>
        </header>

        <!-- Konten -->
        <main class="p-6 bg-white min-h-screen">
            @yield('content')
        </main>
    </div>
</body>
</html>
