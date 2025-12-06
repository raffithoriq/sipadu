<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Borrowing;
use Illuminate\Support\Facades\Auth;

class BorrowController extends Controller
{
    public function store($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        Borrowing::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'qty' => 1,
            'return_date' => null,
            'status' => 'pending',
        ]);

        // kurangi stok
        $product->decrement('stock', 1);

        return back()->with('success', 'Peminjaman berhasil diajukan!');
    }
}
