<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activities</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body class="bg-[#F7F6F4] text-gray-800">

    <!-- NAV -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-6 h-16 flex justify-between items-center">

            <span class="font-semibold text-lg tracking-wide">
                VillageControl
            </span>

            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-8 text-sm text-gray-600">
                <a href="/" class="hover:text-gray-800 transition">Home</a>
                <a href="{{ route('public.activities.index') }}"
                    class="text-gray-800 font-medium">
                    Activities
                </a>
                <a href="{{ route('public.transactions.index') }}" class="hover:text-gray-800 transition">
                    Finance
                </a>
                <a href="#" class="hover:text-gray-800 transition">
                    Information
                </a>
            </div>

            <!-- Login DESKTOP ONLY -->
            @guest
            <a href="{{ route('login') }}"
                class="hidden md:inline-block border border-gray-800 text-gray-800 px-4 py-2 rounded-md text-sm hover:bg-gray-800 hover:text-white transition">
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
            <a href="/" class="block py-2 text-gray-600 hover:text-gray-800">Home</a>
            <a href="{{ route('public.activities.index') }}"
                class="block py-2 text-gray-800 font-medium">
                Activities
            </a>
            <a href="{{ route('public.transactions.index') }}"
                class="block py-2 text-gray-600 hover:text-gray-800">
                Finance
            </a>
            <a href="#" class="block py-2 text-gray-600 hover:text-gray-800">
                Information
            </a>

            <!-- Login MOBILE ONLY -->
            @guest
            <a href="{{ route('login') }}"
                class="block mt-4 border border-gray-800 text-center py-2 rounded-md text-sm hover:bg-gray-800 hover:text-white transition">
                Login Admin
            </a>
            @endguest
        </div>
    </nav>

    <!-- HEADER -->
    <section class="max-w-6xl mx-auto px-6 mt-14">
        <div class="bg-white rounded-2xl shadow-sm p-8 flex flex-col md:flex-row md:items-center md:justify-between gap-6">

            <div>
                <span class="text-xs tracking-widest text-gray-500 uppercase">
                    Lingkungan RT 10 Blok S
                </span>
                <h1 class="text-3xl font-semibold mt-2">
                    Kegiatan Warga
                </h1>
                <p class="text-gray-600 mt-1">
                    Informasi agenda dan aktivitas lingkungan
                </p>
            </div>

            <select
                class="border border-gray-300 rounded-md px-4 py-2 w-full md:w-56 text-sm"
                onchange="filterStatus(this.value)">
                <option value="">Semua Status</option>
                <option value="Coming Soon">Coming Soon</option>
                <option value="Sedang Berjalan">Sedang Berjalan</option>
                <option value="Sudah Selesai">Sudah Selesai</option>
            </select>
        </div>
    </section>

    <!-- TABLE -->
    <section class="max-w-6xl mx-auto px-6 mt-8 mb-20">
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

            <table class="w-full text-sm">
                <thead class="bg-[#EAE7E2] text-gray-700">
                    <tr>
                        <th class="px-6 py-4 text-left font-medium">No</th>
                        <th class="px-6 py-4 text-left font-medium">Nama Kegiatan</th>
                        <th class="px-6 py-4 text-left font-medium">Tanggal</th>
                        <th class="px-6 py-4 text-left font-medium">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($activities as $key => $activity)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">{{ $key + 1 }}</td>
                        <td class="px-6 py-4 font-medium">
                            {{ $activity->name }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ $activity->date }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ statusColor($activity->status) }}">
                                {{ $activity->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-12 text-gray-500">
                            Belum ada kegiatan lingkungan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="p-6">
                {{ $activities->links('pagination::tailwind') }}
            </div>
        </div>
    </section>

    <!-- SCRIPT -->
    <script>
        function filterStatus(status) {
            document.querySelectorAll('tbody tr').forEach(row => {
                row.style.display =
                    row.innerText.includes(status) || status === "" ? "table-row" : "none";
            });
        }

        const btn = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>

</body>

</html>