<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TransactionsExport;




class TransactionController extends Controller
{

    public function index(Request $request)
    {
        $year = $request->year ?? date('Y');

        $transactions = Transaction::whereYear('date', $year)
            ->orderBy('date', 'desc')
            ->paginate(10);

        $totalMasuk = Transaction::whereYear('date', $year)
            ->where('type', 'masuk')
            ->sum('amount');

        $totalKeluar = Transaction::whereYear('date', $year)
            ->where('type', 'keluar')
            ->sum('amount');

        $totalKas = $totalMasuk - $totalKeluar;

        // DATA CHART PER BULAN
        $chartData = Transaction::selectRaw("
            MONTH(date) as month,
            SUM(CASE WHEN type = 'masuk' THEN amount ELSE 0 END) as masuk,
            SUM(CASE WHEN type = 'keluar' THEN amount ELSE 0 END) as keluar
        ")
            ->whereYear('date', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.transactions.index', compact(
            'transactions',
            'totalKas',
            'totalMasuk',
            'totalKeluar',
            'chartData',
            'year'
        ));
    }





    // Menampilkan form untuk menambah transaksi
    public function create()
    {
        return view('admin.transactions.create');
    }

    // Menyimpan transaksi baru
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'type' => 'required|in:masuk,keluar',
            'category' => 'nullable|string|max:100',
        ]);

        Transaction::create($request->all());

        return redirect()->route('admin.transactions.index')->with('success', 'Transaksi berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->delete();

        return redirect()
            ->route('admin.transactions.index')
            ->with('success', 'Transaksi berhasil dihapus!');
    }

    public function exportPdf(Request $request)
    {
        $year = $request->year ?? date('Y');

        $transactions = Transaction::whereYear('date', $year)->get();

        $totalMasuk = Transaction::whereYear('date', $year)
            ->where('type', 'masuk')->sum('amount');

        $totalKeluar = Transaction::whereYear('date', $year)
            ->where('type', 'keluar')->sum('amount');

        $totalKas = $totalMasuk - $totalKeluar;

        $pdf = Pdf::loadView('admin.transactions.pdf', compact(
            'transactions',
            'totalMasuk',
            'totalKeluar',
            'totalKas',
            'year'
        ));

        return $pdf->download("Laporan-Keuangan-{$year}.pdf");
    }

    public function exportExcel(Request $request)
    {
        $year = $request->year ?? now()->year;

        return Excel::download(
            new TransactionsExport($year),
            "laporan-kas-$year.xlsx"
        );
    }
}
