<?php

namespace App\Http\Controllers\Admin;

use App\Models\Rent;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\TransactionDetail;
use App\Http\Controllers\Controller;
use App\Models\Borrowing; // kalau perlu

class TransactionController extends Controller
{


public function product()
{
    $transactions = Transaction::with(['user', 'product.category'])
        ->latest()
        ->paginate(10);

    // total barang keluar (ambil dari kolom qty di transactions)
    $grandstock = Transaction::sum('qty');

    return view('admin.transaction.product', compact('transactions', 'grandstock'));
}

}
