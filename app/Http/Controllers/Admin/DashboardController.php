<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\Vehicle;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $categories = Category::count();
        // $suppliers = Supplier::count();
        $products = Product::count();
        $customers = User::count();
        $transactions = TransactionDetail::sum('quantity');
        $transactionThisMonth = TransactionDetail::whereMonth('created_at', date('m'))
            ->sum('quantity');
        $productsOutStock = Product::where('stock', '<=', 10)->paginate(5);
        $orders = Order::where('status', 0)->get();

        $bestProduct = DB::table('transaction_details')
            ->select(DB::raw('products.name as name, SUM(transaction_details.quantity) as total'))
            ->join('products', 'products.id', 'transaction_details.product_id')
            ->groupBy('transaction_details.product_id', 'products.name')
            ->orderBy('total', 'DESC')
            ->limit(5)
            ->get();
        $label = [];
        $total = [];

        if (count($bestProduct)) {
            foreach ($bestProduct as $data) {
                $label[] = $data->name;
                $total[] = (int) $data->total;
            }
        } else {
            $label[] = '';
            $total[] = '';
        }

        // INI HARUS DITAMBAHKAN
        $title = 'Dashboard Admin';

        return view('admin.dashboard', [
            'categories' => $categories,
            // 'suppliers' => $suppliers,
            'products' => $products,
            'customers' => $customers,
            'transactions' => $transactions,
            'transactionThisMonth' => $transactionThisMonth,
            'productsOutStock' => $productsOutStock,
            'orders' => $orders,
            'label' => $label,
            'total' => $total,
            'title' => $title,
        ]);
    }
}
