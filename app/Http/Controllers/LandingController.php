<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $search = $request->search;

        $products = Product::with('category')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            })->latest()->paginate(6);

        $categories = Category::limit(12)->get();  // Anda dapat menyesuaikan dengan kebutuhan

        $title = 'Dashboard Customer';  // Ganti dengan judul yang sesuai

        return view('landing.welcome', [
            'products' => $products,
            'categories' => $categories,
            'search' => $search,
            'title' => $title
        ]);
    }    
}
