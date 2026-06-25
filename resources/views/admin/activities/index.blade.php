<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Activity Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body class="bg-[#F7F6F4] text-gray-800">

    <!-- NAVBAR ADMIN -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-6 h-16 flex justify-between items-center">

            <span class="font-semibold text-lg tracking-wide">
                VillageControl <span class="text-xs text-gray-500">Admin</span>
            </span>

            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-8 text-sm text-gray-600">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-800 transition">Dashboard</a>
                <a href="{{ route('admin.activities.index') }}" class="text-gray-800 font-medium">Activities</a>
                <a href="{{ route('admin.transactions.index') }}" class="hover:text-gray-800 transition">Finance</a>
                <a href="#" class="hover:text-gray-800 transition">Information</a>
            </div>

            <!-- Logout Desktop -->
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
            <a href="{{ route('admin.dashboard') }}" class="block py-2 text-gray-600 hover:text-gray-800">Dashboard</a>
            <a href="{{ route('admin.activities.index') }}" class="block py-2 text-gray-800 font-medium">Activities</a>
            <a href="{{ route('admin.transactions.index') }}" class="block py-2 text-gray-600 hover:text-gray-800">Finance</a>
            <a href="#" class="block py-2 text-gray-600 hover:text-gray-800">Information</a>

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
        <div class="bg-white rounded-2xl shadow-sm p-8 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <span class="text-xs tracking-widest text-gray-500 uppercase">
                    Activity Management
                </span>
                <h1 class="text-3xl font-semibold mt-2">
                    Kelola Kegiatan Warga
                </h1>
                <p class="text-gray-600 mt-1">
                    Tambah, ubah, dan hapus aktivitas lingkungan
                </p>
            </div>

            <div class="flex gap-3 w-full md:w-auto">
                <select class="border border-gray-300 rounded-md px-4 py-2 text-sm"
                    onchange="filterStatus(this.value)">
                    <option value="">Semua Status</option>
                    <option value="Coming Soon">Coming Soon</option>
                    <option value="Sedang Berjalan">Sedang Berjalan</option>
                    <option value="Sudah Selesai">Sudah Selesai</option>
                </select>

                <a href="{{ route('admin.activities.create') }}"
                    class="bg-gray-800 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700 transition">
                    + Add Activity
                </a>
            </div>
        </div>
    </section>

    <!-- TABLE -->
    <section class="max-w-7xl mx-auto px-6 mt-8 mb-20">
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

            <table class="w-full text-sm">
                <thead class="bg-[#EAE7E2] text-gray-700">
                    <tr>
                        <th class="px-6 py-4 text-left font-medium">No</th>
                        <th class="px-6 py-4 text-left font-medium">Nama Kegiatan</th>
                        <th class="px-6 py-4 text-left font-medium">Tanggal</th>
                        <th class="px-6 py-4 text-left font-medium">Status</th>
                        <th class="px-6 py-4 text-center font-medium">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @foreach($activities as $key => $activity)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">{{ $key + 1 }}</td>
                        <td class="px-6 py-4 font-medium">{{ $activity->name }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $activity->date }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ statusColor($activity->status) }}">
                                {{ $activity->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center flex justify-center gap-4">
                            <a href="{{ route('admin.activities.edit', $activity->id) }}"
                                class="text-yellow-500 hover:text-yellow-600 text-lg">
                                <i class="fas fa-edit"></i>
                            </a>

                            <button onclick="openModal('{{ url('/activities/' . $activity->id) }}')"
                                class="text-red-500 hover:text-red-600 text-lg">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="p-6">
                {{ $activities->links('pagination::tailwind') }}
            </div>
        </div>
    </section>

    <!-- DELETE MODAL -->
    <div id="deleteModal" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center">
        <div class="bg-white rounded-xl p-6 w-96 shadow-lg">
            <h2 class="font-semibold text-lg mb-3">Konfirmasi Hapus</h2>
            <p class="text-sm text-gray-600 mb-6">
                Apakah Anda yakin ingin menghapus aktivitas ini?
            </p>

            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeModal()"
                        class="px-4 py-2 text-sm border rounded-md hover:bg-gray-100">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-sm bg-red-600 text-white rounded-md hover:bg-red-700">
                        Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>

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

        function openModal(actionUrl) {
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteForm').action = actionUrl;
        }

        function closeModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }
    </script>

</body>

</html>