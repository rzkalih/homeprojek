<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Finance Management</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body class="bg-[#F7F6F4] text-gray-800">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-6 h-16 flex justify-between items-center">

            <span class="font-semibold text-lg tracking-wide">
                VillageControl <span class="text-xs text-gray-500">Admin</span>
            </span>

            <div class="hidden md:flex space-x-8 text-sm text-gray-600">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-800">Dashboard</a>
                <a href="{{ route('admin.activities.index') }}" class="hover:text-gray-800">Activities</a>
                <a href="{{ route('admin.transactions.index') }}" class="text-gray-800 font-medium">Finance</a>
                <a href="#" class="hover:text-gray-800">Information</a>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="hidden md:block">
                @csrf
                <button class="border border-gray-800 px-4 py-2 rounded-md text-sm hover:bg-gray-800 hover:text-white">
                    Logout
                </button>
            </form>

            <button id="mobile-menu-button" class="md:hidden">☰</button>
        </div>

        <!-- MOBILE -->
        <div id="mobile-menu" class="hidden bg-white border-t px-6 pb-4">
            <a href="{{ route('admin.dashboard') }}" class="block py-2">Dashboard</a>
            <a href="{{ route('admin.activities.index') }}" class="block py-2">Activities</a>
            <a href="{{ route('admin.transactions.index') }}" class="block py-2 font-medium">Finance</a>

            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <button class="w-full border py-2 rounded-md hover:bg-gray-800 hover:text-white">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- HEADER -->
    <section class="max-w-7xl mx-auto px-6 mt-14">
        <div class="bg-white rounded-2xl shadow-sm p-8 flex flex-col md:flex-row md:items-center md:justify-between gap-6">

            <!-- KIRI -->
            <div>
                <span class="text-xs uppercase tracking-widest text-gray-500">
                    Finance Management
                </span>
                <h1 class="text-3xl font-semibold mt-2">Kelola Keuangan Warga</h1>
                <p class="text-gray-600 mt-1">Pencatatan pemasukan & pengeluaran RT</p>
            </div>

            <!-- KANAN -->
            <div class="flex gap-3 items-center">

                <!-- FILTER TAHUN -->
                <form method="GET">
                    <select name="year"
                        onchange="this.form.submit()"
                        class="border border-gray-300 rounded-md px-4 py-2 text-sm focus:outline-none">

                        @for($y = now()->year; $y >= now()->year - 5; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                        @endfor
                    </select>
                </form>

                <!-- ADD TRANSACTION -->
                <a href="{{ route('admin.transactions.create') }}"
                    class="bg-gray-800 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700">
                    + Add Transaction
                </a>

                <!-- EXPORT PDF -->
                <a href="{{ route('transactions.export.pdf', ['year' => $year]) }}"
                    class="border border-gray-800 px-4 py-2 rounded-md text-sm hover:bg-gray-800 hover:text-white">
                    Export PDF
                </a>

                <!-- EXPORT EXCEL -->
                <a href="{{ route('transactions.export.excel', ['year' => $year]) }}"
                    class="border border-gray-800 px-4 py-2 rounded-md text-sm hover:bg-gray-800 hover:text-white transition">
                    Export Excel
                </a>

            </div>
        </div>
    </section>


    <!-- SUMMARY -->
    <section class="max-w-7xl mx-auto px-6 mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <p class="text-sm text-gray-500">Total Kas</p>
            <p class="text-2xl font-semibold mt-1">
                Rp {{ number_format($totalKas, 0, ',', '.') }}
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm p-6">
            <p class="text-sm text-gray-500">Pemasukan</p>
            <p class="text-2xl font-semibold text-green-600 mt-1">
                Rp {{ number_format($totalMasuk, 0, ',', '.') }}
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm p-6">
            <p class="text-sm text-gray-500">Pengeluaran</p>
            <p class="text-2xl font-semibold text-red-500 mt-1">
                Rp {{ number_format($totalKeluar, 0, ',', '.') }}
            </p>
        </div>
    </section>

    <!-- CHART -->
    <section class="max-w-7xl mx-auto px-6 mt-8">
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <h2 class="font-semibold mb-4">Statistik Keuangan</h2>
            <div class="h-80">
                <canvas id="financeChart"></canvas>
            </div>
        </div>
    </section>

    <!-- TABLE -->
    <section class="max-w-7xl mx-auto px-6 mt-8 mb-20">
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

            <table class="w-full text-sm">
                <thead class="bg-[#EAE7E2]">
                    <tr>
                        <th class="px-6 py-4 text-left">No</th>
                        <th class="px-6 py-4 text-left">Deskripsi</th>
                        <th class="px-6 py-4 text-left">Tanggal</th>
                        <th class="px-6 py-4 text-left">Jenis</th>
                        <th class="px-6 py-4 text-left">Jumlah</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @foreach($transactions as $key => $trx)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">{{ $transactions->firstItem() + $key }}</td>
                        <td class="px-6 py-4 font-medium">{{ $trx->description }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $trx->date }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $trx->type == 'income' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ ucfirst($trx->type) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-semibold">
                            Rp {{ number_format($trx->amount, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <form action="{{ route('admin.transactions.destroy', $trx->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')"
                                class="inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="text-red-600 hover:underline">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="p-6">
                {{ $transactions->links('pagination::tailwind') }}
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const chartData = @json($chartData);

        const monthNames = [
            'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
        ];

        const labels = chartData.map(item => monthNames[item.month - 1]);
        const kasMasuk = chartData.map(item => item.masuk);
        const kasKeluar = chartData.map(item => item.keluar);

        new Chart(document.getElementById('financeChart'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                        label: 'Pemasukan',
                        data: kasMasuk,
                        backgroundColor: '#22c55e'
                    },
                    {
                        label: 'Pengeluaran',
                        data: kasKeluar,
                        backgroundColor: '#ef4444'
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>




</body>

</html>