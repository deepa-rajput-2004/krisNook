<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{

    public function index()
    {
        $products = Product::where('status', 'publish')
                    ->inRandomOrder()
                    ->take(12)
                    ->get();

        $categories = Category::all();                    

        return view('site.home', compact('products', 'categories'));
    }


    public function single($id)
    {
        $product = Product::findOrFail($id);

        // current product ko exclude karna
        $products = Product::where('id','!=',$id)
                    ->latest()
                    ->take(8)
                    ->get();

        return view('site.single', compact('product','products'));
    }


    // 🔎 SEARCH FUNCTION
    public function liveSearch(Request $request)
{
    $query = $request->search;

    $products = Product::where('name','LIKE',"%{$query}%")
                ->take(5)
                ->get();

    return response()->json($products);
}

}