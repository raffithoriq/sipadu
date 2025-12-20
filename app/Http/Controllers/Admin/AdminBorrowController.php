<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\Transaction;
use Illuminate\Http\Request;

class AdminBorrowController extends Controller
{
    public function index()
    {
        $borrows = Borrowing::with('product', 'user')
            ->latest()
            ->paginate(15);

        return view('admin.borrow.index', compact('borrows'));
    }

    public function approve(Request $request, Borrowing $borrowing)
    {
        // Validasi input dari modal
        $request->validate([
            'taken_at' => 'required|date',
        ]);

        // Kalau sudah disetujui sebelumnya, jangan bikin transaksi dua kali
        if ($borrowing->status === 'disetujui') {
            return back()->with('info', 'Peminjaman ini sudah disetujui sebelumnya.');
        }

        // 1) Update borrowing: status + tanggal pengambilan
        $borrowing->update([
            'status'   => 'disetujui',
            'taken_at' => $request->taken_at,
        ]);

        // 2) Buat nomor invoice
        $invoice = 'INV-' . now()->format('YmdHis') . '-' . $borrowing->id;

        // 3) Simpan ke tabel transactions
        Transaction::create([
            'user_id'     => $borrowing->user_id,
            'product_id'  => $borrowing->product_id,
            'category_id' => $borrowing->product->category_id ?? null,
            'qty'         => $borrowing->qty,
            'invoice'     => $invoice,
            'taken_at'    => $request->taken_at,
        ]);

        return back()->with('success', 'Peminjaman disetujui dan transaksi berhasil dibuat!');
    }

    public function reject(Borrowing $borrowing)
    {
        $borrowing->update(['status' => 'ditolak']);
        return back()->with('success', 'Peminjaman ditolak!');
    }

    public function updateStatus(Request $request, $id)
    {
        $req = Borrowing::findOrFail($id);

        $request->validate([
            'status' => 'required',
            'ulasan' => 'required_if:status,ditolak'
        ]);

        $req->status = $request->status;
        $req->ulasan = $request->ulasan;
        $req->save();

        return back()->with('success', 'Status berhasil diupdate');
    }
}
