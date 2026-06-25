<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finannce</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <canvas id="myChart"></canvas>
</head>

<body>



    <div class="container mx-auto p-6">
        <!-- Heading -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-4xl font-extrabold text-gray-900">Pengelolaan Kas</h1>
            <a href="{{ route('transaksi.create') }}" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-3 rounded-lg shadow-lg hover:shadow-2xl transition">Tambah Transaksi</a>
        </div>

        <!-- Filter Form -->
        <div class="mb-6 p-4 bg-white shadow-lg rounded-lg">
            <form action="{{ route('kas.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <input type="date" name="filter_hari" class="border p-3 rounded-lg w-full" placeholder="Tanggal">
                <input type="number" name="filter_bulan" placeholder="Bulan" class="border p-3 rounded-lg w-full" min="1" max="12">
                <input type="number" name="filter_tahun" placeholder="Tahun" class="border p-3 rounded-lg w-full" min="1900">
                <button type="submit" class="bg-green-500 text-white px-6 py-3 rounded-lg shadow-md hover:bg-green-600 transition">Filter</button>
            </form>
        </div>

        <!-- Grafik dan Daftar Kas (dalam dua kolom) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Grafik Kas -->
            <div class="p-6 bg-white shadow-lg rounded-lg">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Grafik Kas</h2>
                <div class="relative">
                    <canvas id="kasChart"></canvas>
                </div>
            </div>

            <!-- Kas Data Table -->
            <div class="bg-white p-6 rounded-lg shadow-lg">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Daftar Kas</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full table-auto border-collapse">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="px-6 py-3 text-left text-gray-700">Tanggal</th>
                                <th class="px-6 py-3 text-left text-gray-700">Jumlah</th>
                                <th class="px-6 py-3 text-left text-gray-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kas as $item)
                            <tr class="border-b hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-gray-700">{{ $item->created_at->format('Y-m-d') }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ number_format($item->jumlah, 2) }}</td>
                                <td class="px-6 py-4 text-blue-500">
                                    <a href="{{ route('kas.edit', $item->id) }}" class="hover:underline">Edit</a>
                                    <form action="{{ route('kas.destroy', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Script untuk Grafik -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('kasChart').getContext('2d');


        const kasChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: kasData.labels, // Label untuk grafik (misalnya bulan)
                datasets: [{
                    label: 'Total Kas',
                    data: kasData.data, // Data untuk grafik
                    backgroundColor: '#4caf50',
                    borderColor: '#388e3c',
                    borderWidth: 1
                }]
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