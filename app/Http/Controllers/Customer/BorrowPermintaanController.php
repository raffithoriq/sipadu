<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Borrowing;
use Illuminate\Support\Facades\Auth;

class BorrowPermintaanController extends Controller
{
    public function form(Product $product)
    {
        return view('customer.borrow.FromPermintaan', compact('product'));
    }

    public function store(Request $request, Product $product)
    {
        // Validasi dulu
        $request->validate([
            'amount' => 'required|integer|min:1',
            'notes'  => 'nullable|string|max:500',
        ]);

        // Simpan ke tabel borrowings
        Borrowing::create([
            'product_id'   => $product->id,
            'user_id'      => Auth::id(),
            'qty'          => $request->amount,
            'notes'        => $request->notes, 
            'return_date'  => null,
            'status'       => 'pending',
            'request' => 'Permintaan Barang',
        ]);

        // Kalau mau kurangi stok sesuai jumlah permintaan:
        $product->decrement('stock', $request->amount);

        return redirect()
            ->route('customer.dashboard')
            ->with('success', 'Permintaan berhasil dikirim!');
    }
}

