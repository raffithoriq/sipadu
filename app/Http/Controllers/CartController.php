<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Enums\OrderStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::where('user_id', Auth::id())->latest()->get();
        $grandstock = $carts->sum('stock');

        if ($carts->count() > 0) {
            return view('landing.cart.index', compact('carts', 'grandstock'));
        }

        return back()->with('toast_error', 'Keranjang anda kosong');
    }

    public function store(Request $request, Product $product)
    {
        $user = Auth::user();

        $alreadyInCart = $user->carts()->where('product_id', $product->id)->first();
        if ($alreadyInCart) {
            if ($request->ajax()) {
                return response()->json(['message' => 'Produk sudah ada di keranjang!'], 409);
            }
            return back()->with('toast_error', 'Produk sudah ada di keranjang');
        }

        $user->carts()->create([
            'product_id' => $product->id,
            'stock' => 1,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'message' => 'Produk berhasil ditambahkan!',
                'cart_count' => $user->carts()->count(),
            ]);
        }

        return redirect()->route('customer.dashboard')->with('toast_success', 'Produk berhasil ditambahkan!');
    }


    public function update(Request $request, Cart $cart)
    {
        $request->validate([
            'stock' => 'required|numeric|min:1',
        ]);

        $product = $cart->product; // lebih efisien daripada Product::find()

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan'], 404);
        }

        // Hitung stok tersedia (stok total - jumlah yang sudah dipesan oleh user lain)
        $stokTersedia = $product->stock;

        if ($request->stock > $stokTersedia) {
            return response()->json(['success' => false, 'message' => 'Stok tidak cukup'], 422);
        }

        $cart->update([
            'stock' => $request->stock,
        ]);

        $totalItems = Cart::where('user_id', auth()->id())->count();
        $totalQty = Cart::where('user_id', auth()->id())->sum('stock');

        return response()->json([
            'success' => true,
            'total_items' => $totalItems,
            'total_qty' => $totalQty,
        ]);
    }



    public function destroy(Cart $cart)
    {
        $cart->delete();

        $remaining = Cart::where('user_id', Auth::id())->count();

        if ($remaining >= 1) {
            return back()->with('toast_success', 'Produk berhasil dikeluarkan dari keranjang');
        }

        return redirect(route('customer.dashboard'))->with('toast_success', 'Keranjang anda kosong');
    }

    // Optional: Repeat order logic (tidak wajib jika tidak digunakan)
    public function order(Product $product)
    {
        $user = Auth::user();
        $orders = Order::where('user_id', $user->id)->where('name', $product->name)->get();

        foreach ($orders as $order) {
            $item = Product::where('name', $order->name)->where('stock', $order->stock)->first();

            if ($item) {
                $order->update([
                    'status' => OrderStatus::Done,
                ]);

                $user->carts()->create([
                    'product_id' => $product->id,
                    'stock' => $item->stock,
                ]);
            }
        }

        return redirect(route('cart.index'))->with('toast_success', 'Produk berhasil ditambahkan keranjang');
    }
}