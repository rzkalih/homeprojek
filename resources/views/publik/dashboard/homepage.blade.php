<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VillageControl</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body class="bg-[#F7F6F4] text-gray-800">

    <!-- NAV -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-6 h-16 flex justify-between items-center">

            <span class="font-semibold text-lg">
                VillageControl
            </span>

            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-6 text-sm text-gray-600">
                <a href="#" class="text-gray-800 font-medium">Home</a>
                <a href="{{ route('public.activities.index') }}" class="hover:text-gray-800">Kegiatan</a>
                <a href="{{ route('public.transactions.index') }}" class="hover:text-gray-800">Keuangan</a>
                <a href="#" class="hover:text-gray-800">Information</a>
            </div>

            <!-- Login Desktop Only -->
            @guest
            <a href="{{ route('login') }}"
                class="hidden md:inline-block bg-gray-800 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700 transition">
                Login Admin
            </a>
            @endguest

            <!-- Mobile Button -->
            <button id="mobile-menu-button" class="md:hidden text-gray-800 text-lg">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t px-6 pb-4">
            <a href="#" class="block py-2 text-gray-800 font-medium">Home</a>
            <a href="{{ route('public.activities.index') }}" class="block py-2 text-gray-600 hover:text-gray-800">
                Kegiatan
            </a>
            <a href="{{ route('public.transactions.index') }}" class="block py-2 text-gray-600 hover:text-gray-800">
                Keuangan
            </a>
            <a href="#" class="block py-2 text-gray-600 hover:text-gray-800">
                Information
            </a>

            @guest
            <a href="{{ route('login') }}"
                class="block mt-4 bg-gray-800 text-white text-center py-2 rounded-md text-sm hover:bg-gray-700 transition">
                Login Admin
            </a>
            @endguest
        </div>
    </nav>

    <!-- HERO -->
    <section class="max-w-7xl mx-auto px-6 py-20">
        <div class="grid md:grid-cols-2 gap-12 items-center">

            <div>
                <h1 class="text-4xl font-semibold leading-snug mb-6">
                    Mewujudkan Lingkungan <br>
                    yang Harmonis & Pembangunan berkelanjutan serta Transparansi
                </h1>
                <p class="text-gray-600 max-w-md">
                    VillageControl membantu warga mengakses informasi kegiatan,
                    keuangan, dan pengumuman lingkungan secara terpusat dan mudah.
                </p>
            </div>

            <div class="rounded-2xl overflow-hidden h-72 shadow-sm">
                <img
                    src="{{ asset('images/lingkungan.jpg') }}"
                    alt="Lingkungan RT 10 Blok S"
                    class="w-full h-full object-cover">
            </div>


        </div>
    </section>

    <!-- SUMMARY -->
    <section class="max-w-7xl mx-auto px-6 pb-20">
        <div class="grid md:grid-cols-3 gap-6">

            <div class="bg-white rounded-xl p-6 shadow-sm">
                <h3 class="font-semibold mb-3">Kegiatan Warga</h3>
                <p class="text-gray-600 text-sm">
                    Informasi lengkap agenda lingkungan seperti kerja bakti,
                    rapat warga, dan acara sosial.
                </p>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-sm">
                <h3 class="font-semibold mb-3">Kas Lingkungan</h3>
                <p class="text-gray-600 text-sm">
                    Transparansi pemasukan dan pengeluaran kas agar
                    pengelolaan keuangan lebih dipercaya.
                </p>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-sm">
                <h3 class="font-semibold mb-3">Pengumuman</h3>
                <p class="text-gray-600 text-sm">
                    Informasi penting dari pengurus lingkungan
                    yang mudah diakses oleh seluruh warga.
                </p>
            </div>

        </div>
    </section>

    <!-- VALUE -->
    <section class="max-w-7xl mx-auto px-6 pb-24">
        <div class="bg-white rounded-2xl p-10 shadow-sm grid md:grid-cols-3 gap-8 text-center">

            <div>
                <h4 class="font-semibold mb-2">Transparan</h4>
                <p class="text-sm text-gray-600">
                    Semua informasi dapat diakses dengan jelas oleh warga.
                </p>
            </div>

            <div>
                <h4 class="font-semibold mb-2">Terstruktur</h4>
                <p class="text-sm text-gray-600">
                    Data tersimpan rapi dan mudah dipahami.
                </p>
            </div>

            <div>
                <h4 class="font-semibold mb-2">Terpercaya</h4>
                <p class="text-sm text-gray-600">
                    Meningkatkan kepercayaan antara warga dan pengurus.
                </p>
            </div>

        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-white border-t py-6 text-center text-sm text-gray-500">
        © {{ date('Y') }} VillageControl
    </footer>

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