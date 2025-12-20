<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Borrowing;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class BorrowController extends Controller
{

    public function form(Product $product)
    {
        return view('customer.borrow.form', compact('product'));
    }

    public function index(Product $product)
    {
        $borrows = Borrowing::where('product_id', $product->id)
            ->where('user_id', auth()->id())
            ->paginate(10);

        return view('customer.borrow.index', compact('borrows'));
    }


    public function store(Request $request, $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        // Validasi input dari form
        $request->validate([
            'amount'     => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        Borrowing::create([
            'product_id'  => $product->id,
            'user_id'     => Auth::id(),
            'qty'         => $request->amount,
            'start_date'  => $request->start_date,
            'end_date'    => $request->end_date,
            'return_date' => null,                   
            'status'      => 'pending',
            'request'     => 'Peminjaman Barang',
        ]);

        // kurangi stok sesuai jumlah yang dipinjam
        $product->decrement('stock', $request->amount);

        return redirect()
            ->route('customer.dashboard')
            ->with('success', 'Pengajuan berhasil dikirim!');
    }
}
