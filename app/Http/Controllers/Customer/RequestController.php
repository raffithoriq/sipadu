<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use Illuminate\Support\Facades\Auth;

class RequestController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with('product') // pakai relasi ke produk
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('customer.request', compact('borrowings'));
    }

    // method lain: form(), store(), dll tetap di sini...
}
