<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Carbon\Carbon;

class BarangKeluarExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function collection()
    {
        // Ambil data transaksi barang keluar
        return Transaction::with(['user', 'details.product', 'details.product.category'])
            ->get()
            ->map(function ($transaction) {
                return [
                    'Nama Customer' => $transaction->user->name,
                    'Bidang' => $transaction->user->department ?? '-',
                    'Nama Produk' => $transaction->details->pluck('product.name')->implode(', '),
                    'Kategori Produk' => $transaction->details->pluck('product.category.name')->implode(', '),
                    'Kuantitas' => $transaction->details->map(function ($details) {
                        return $details->quantity . ' - ' . $details->product->unit;
                    })->implode(', '),
                    'Tanggal Pengambilan' => $transaction->taken_at
                        ? Carbon::parse($transaction->taken_at)->format('d M Y H:i') // Pastikan formatnya
                        : 'Belum Diambil',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Nama Customer',
            'Bidang',
            'Nama Produk',
            'Kategori Produk',
            'Kuantitas',
            'Tanggal Pengambilan',
        ];
    }
}
