<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finance | Public</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body class="bg-[#F7F6F4] text-gray-800">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-6 h-16 flex justify-between items-center">

            <span class="font-semibold text-lg tracking-wide">
                VillageControl
            </span>

            <div class="hidden md:flex space-x-8 text-sm text-gray-600">
                <a href="/" class="hover:text-gray-800">Home</a>
                <a href="{{ route('public.activities.index') }}" class="hover:text-gray-800">Activities</a>
                <a href="{{ route('public.transactions.index') }}" class="text-gray-800 font-medium">Finance</a>
                <a href="" class="text-gray-800 ">Information</a>
            </div>

            <a href="{{ route('login') }}"
                class="hidden md:block border border-gray-800 px-4 py-2 rounded-md text-sm hover:bg-gray-800 hover:text-white">
                Login
            </a>

            <button id="mobile-menu-button" class="md:hidden">☰</button>
        </div>

        <!-- MOBILE MENU -->
        <div id="mobile-menu" class="hidden bg-white border-t px-6 pb-4">
            <a href="/" class="block py-2">Home</a>
            <a href="{{ route('public.activities.index') }}" class="block py-2">Activities</a>
            <a href="{{ route('public.transactions.index') }}" class="block py-2 font-medium">Finance</a>
            <a href="" class="block py-2">Information</a>

            <a href="{{ route('login') }}"
                class="block mt-4 border py-2 rounded-md text-center hover:bg-gray-800 hover:text-white">
                Login
            </a>
        </div>
    </nav>

    <!-- HEADER -->
    <section class="max-w-7xl mx-auto px-6 mt-14">
        <div class="bg-white rounded-2xl shadow-sm p-8 flex flex-col md:flex-row md:items-center md:justify-between gap-6">

            <div>
                <span class="text-xs uppercase tracking-widest text-gray-500">
                    Finance Information
                </span>
                <h1 class="text-3xl font-semibold mt-2">Keuangan Warga</h1>
                <p class="text-gray-600 mt-1">Transparansi pemasukan & pengeluaran</p>
            </div>

            <!-- FILTER -->
            <div class="flex gap-3 items-center">

                <!-- FILTER TAHUN -->
                <form method="GET">
                    <input type="hidden" name="month" value="{{ $month }}">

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

                <!-- FILTER BULAN -->
                <form method="GET">
                    <input type="hidden" name="year" value="{{ $year }}">

                    <select name="month"
                        onchange="this.form.submit()"
                        class="border border-gray-300 rounded-md px-4 py-2 text-sm focus:outline-none">
                        <option value="">Semua Bulan</option>
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                            </option>
                            @endfor
                    </select>
                </form>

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
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @foreach($transactions as $i => $trx)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">{{ $i + 1 }}</td>
                        <td class="px-6 py-4 font-medium">{{ $trx->description }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $trx->date }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                {{ $trx->type == 'masuk' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ ucfirst($trx->type) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-semibold">
                            Rp {{ number_format($trx->amount, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const labels = @json($chartLabels);
        const masuk = @json($chartDataMasuk);
        const keluar = @json($chartDataKeluar);

        new Chart(document.getElementById('financeChart'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                        label: 'Pemasukan',
                        data: masuk,
                        backgroundColor: '#22c55e'
                    },
                    {
                        label: 'Pengeluaran',
                        data: keluar,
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

        document.getElementById('mobile-menu-button').onclick = () => {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        }
    </script>

</body>

</html>