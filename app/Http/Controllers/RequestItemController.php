<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\RequestItem;
use Illuminate\Support\Facades\Auth;

class RequestItemController extends Controller
{
    public function store($slug)
    {
        $product = Product::where('slug',$slug)->firstOrFail();

        RequestItem::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'qty' => 1,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Permintaan barang berhasil diajukan!');
    }
}

