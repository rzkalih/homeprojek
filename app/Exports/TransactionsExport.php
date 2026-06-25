<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TransactionsExport implements FromCollection, WithHeadings
{
    protected $year;

    public function __construct($year)
    {
        $this->year = $year;
    }

    public function collection()
    {
        return Transaction::whereYear('date', $this->year)
            ->orderBy('date')
            ->get([
                'date',
                'description',
                'type',
                'amount',
                'category'
            ]);
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Deskripsi',
            'Jenis',
            'Jumlah',
            'Kategori'
        ];
    }
}
