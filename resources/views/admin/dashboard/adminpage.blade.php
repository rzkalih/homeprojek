<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | VillageControl</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F7F6F4] text-gray-800">

    <!-- NAVBAR ADMIN -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-6 h-16 flex justify-between items-center">

            <!-- Logo -->
            <span class="font-semibold text-lg tracking-wide">
                VillageControl <span class="text-xs text-gray-500">Admin</span>
            </span>

            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-8 text-sm text-gray-600">
                <a href="{{ route('admin.dashboard') }}" class="text-gray-800 font-medium">
                    Dashboard
                </a>
                <a href="{{ route('admin.activities.index') }}" class="hover:text-gray-800 transition">
                    Activities
                </a>
                <a href="{{ route('admin.transactions.index') }}" class="hover:text-gray-800 transition">
                    Finance
                </a>
                <a href="#" class="hover:text-gray-800 transition">
                    Information
                </a>

            </div>

            <!-- Logout (desktop only) -->
            <form method="POST" action="{{ route('logout') }}" class="hidden md:block">
                @csrf
                <button
                    class="border border-gray-800 text-gray-800 px-4 py-2 rounded-md text-sm hover:bg-gray-800 hover:text-white transition">
                    Logout
                </button>
            </form>

            <!-- Mobile Button -->
            <button id="mobile-menu-button" class="md:hidden text-gray-800">
                ☰
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t px-6 pb-4">
            <a href="{{ route('admin.dashboard') }}" class="block py-2 text-gray-800 font-medium">
                Dashboard
            </a>
            <a href="{{ route('admin.activities.index') }}" class="block py-2 text-gray-600 hover:text-gray-800">
                Activities
            </a>
            <a href="{{ route('admin.transactions.index') }}" class="block py-2 text-gray-600 hover:text-gray-800">
                Finance
            </a>
            <a href="#" class="block py-2 text-gray-600 hover:text-gray-800">
                Information
            </a>


            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <button
                    class="w-full border border-gray-800 py-2 rounded-md text-sm hover:bg-gray-800 hover:text-white transition">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- HEADER -->
    <section class="max-w-7xl mx-auto px-6 mt-14">
        <div class="bg-white rounded-2xl shadow-sm p-10">
            <span class="text-xs tracking-widest text-gray-500 uppercase">
                Admin Panel
            </span>
            <h1 class="text-3xl font-semibold mt-2">
                Dashboard Pengelola RT 10 Blok S
            </h1>
            <p class="text-gray-600 mt-2 max-w-xl">
                Kelola kegiatan warga, keuangan lingkungan, informasi, dan masukan warga
                dalam satu sistem terpusat.
            </p>
        </div>
    </section>

    <!-- QUICK ACTION -->
    <section class="max-w-7xl mx-auto px-6 mt-10 mb-20">
        <div class="grid md:grid-cols-3 gap-6">

            <a href="{{ route('admin.activities.index') }}"
                class="bg-white rounded-xl p-6 shadow-sm hover:shadow transition">
                <h3 class="font-semibold mb-2">Kelola Kegiatan</h3>
                <p class="text-sm text-gray-600">
                    Tambah, edit, dan atur agenda kegiatan warga.
                </p>
            </a>

            <a href="{{ route('admin.transactions.index') }}"
                class="bg-white rounded-xl p-6 shadow-sm hover:shadow transition">
                <h3 class="font-semibold mb-2">Kelola Keuangan</h3>
                <p class="text-sm text-gray-600">
                    Catat pemasukan dan pengeluaran kas lingkungan.
                </p>
            </a>

            <a href="#"
                class="bg-white rounded-xl p-6 shadow-sm hover:shadow transition">
                <h3 class="font-semibold mb-2">Informasi & Pengumuman</h3>
                <p class="text-sm text-gray-600">
                    Sampaikan informasi penting kepada warga.
                </p>
            </a>

        </div>
    </section>

    <!-- SCRIPT -->
    <script>
        const btn = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>

</body>

</html>