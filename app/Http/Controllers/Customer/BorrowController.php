<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Borrowing;
use Illuminate\Support\Facades\Auth;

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


    public function store($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        Borrowing::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'qty' => 1,
            'return_date' => null,
            'status' => 'pending',
            'request' => 'Peminjaman Barang',
        ]);

        // kurangi stok
        $product->decrement('stock', 1);

        return redirect()->route('customer.dashboard')->with('success', 'Pengajuan berhasil dikirim!');

    }
}
