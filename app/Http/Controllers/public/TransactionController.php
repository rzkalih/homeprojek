<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $year  = $request->year ?? date('Y');
        $month = $request->month;

        // QUERY DASAR
        $query = Transaction::whereYear('date', $year);

        if ($month) {
            $query->whereMonth('date', $month);
        }

        // ⬇️ WAJIB PAGINATE (BIAR links() TIDAK ERROR)
        $transactions = $query
            ->orderBy('date', 'desc')
            ->paginate(10)
            ->withQueryString();

        // TOTAL
        $totalMasuk = (clone $query)->where('type', 'masuk')->sum('amount');
        $totalKeluar = (clone $query)->where('type', 'keluar')->sum('amount');
        $totalKas = $totalMasuk - $totalKeluar;

        // === STATISTIK BULANAN (DIAGRAM BATANG) ===
        $chartLabels = [];
        $chartDataMasuk = [];
        $chartDataKeluar = [];

        for ($m = 1; $m <= 12; $m++) {
            $chartLabels[] = Carbon::create()
                ->month($m)
                ->translatedFormat('F');

            $chartDataMasuk[] = Transaction::whereYear('date', $year)
                ->whereMonth('date', $m)
                ->where('type', 'masuk')
                ->sum('amount');

            $chartDataKeluar[] = Transaction::whereYear('date', $year)
                ->whereMonth('date', $m)
                ->where('type', 'keluar')
                ->sum('amount');
        }

        return view('publik.transactions.index', compact(
            'transactions',
            'totalMasuk',
            'totalKeluar',
            'totalKas',
            'chartLabels',
            'chartDataMasuk',
            'chartDataKeluar',
            'year',
            'month'
        ));
    }
}
