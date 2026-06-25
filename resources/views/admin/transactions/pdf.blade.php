<h2>Laporan Keuangan RT 10 - {{ $year }}</h2>

<p>Total Kas: Rp {{ number_format($totalKas,0,',','.') }}</p>
<p>Pemasukan: Rp {{ number_format($totalMasuk,0,',','.') }}</p>
<p>Pengeluaran: Rp {{ number_format($totalKeluar,0,',','.') }}</p>

<table width="100%" border="1" cellspacing="0" cellpadding="5">
    <tr>
        <th>Tanggal</th>
        <th>Deskripsi</th>
        <th>Jenis</th>
        <th>Jumlah</th>
    </tr>

    @foreach($transactions as $trx)
    <tr>
        <td>{{ $trx->date }}</td>
        <td>{{ $trx->description }}</td>
        <td>{{ ucfirst($trx->type) }}</td>
        <td>Rp {{ number_format($trx->amount,0,',','.') }}</td>
    </tr>
    @endforeach
</table>