<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Transaction;
use Pusher\Pusher;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class TransactionController extends Controller
{
    public function store()
    {
        $length = 8;
        $random = '';

        for ($i = 0; $i < $length; $i++) {
            $random .= rand(0, 1) ? rand(0, 9) : chr(rand(ord('a'), ord('z')));
        }

        $invoice = 'INV-' . Str::upper($random);

        $transaction = Transaction::create([
            'invoice' => $invoice,
            'user_id' => Auth::id(),
            'taken_at' => now(),
        ]);

        $carts = Cart::where('user_id', Auth::id())->get();

        foreach ($carts as $cart) {
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'product_id' => $cart->product_id,
                'quantity' => $cart->stock,
            ]);
            Product::whereId($cart->product_id)->decrement('stock', $cart->stock);
        }

        Cart::where('user_id', Auth::id())->delete();


        // Kirim notifikasi ke semua admin
        $options = [
            'cluster' => env('PUSHER_APP_CLUSTER'),
            'useTLS' => true
        ];
        $pusher = new Pusher(
            env('PUSHER_APP_KEY'),
            env('PUSHER_APP_SECRET'),
            env('PUSHER_APP_ID'),
            $options
        );

        $admin = User::where('name', 'Admin')->first();

        if ($admin) {
            $eventName = 'notif.admin.order'; // atau gunakan format yang konsisten, aman, dan mudah dikenali

            $response = $pusher->trigger('my-channel', 'notif.admin.order', [
                'pengguna' => Auth::user()->name,
                'department' => Auth::user()->department,
                'title'    => 'Order Masuk',
                'icon'     => 'success',
            ]);

            $return_data = [
                'response_code' => $response ? 1 : 0,
                'message'       => $response ? 'Success.' : 'Failed to send notification.',
            ];
        } else {
            $return_data = [
                'response_code' => 0,
                'message'       => 'Admin user not found.',
            ];
        }

        return redirect(route('customer.dashboard'))->with('toast_success', 'Terimakasih pesanan anda akan segera di proses');
    }
    public function takeProduct($transactionId)
    {
        $transaction = Transaction::find($transactionId);
        if ($transaction) {
            $transaction->taken_at = now();  // Menyimpan tanggal dan waktu saat produk diambil
            $transaction->save();
        }

        return redirect()->route('transactions.index');
    }
}
