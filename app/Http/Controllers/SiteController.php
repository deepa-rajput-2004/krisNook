<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class SiteController extends Controller
{
    public function summer()
    {
        $products = Product::all();
        return view('site.components.summer', compact('products'));
    }

    public function single($id)
    {
        $product = Product::findOrFail($id);

        // gallery decode
        $product->gallery_images = $product->gallery_images
            ? (is_array($product->gallery_images)
                ? $product->gallery_images
                : json_decode($product->gallery_images, true))
            : [];

        // related products
        $products = Product::where('id','!=',$id)->latest()->take(8)->get();

        return view('site.single', [
            'product' => $product,
            'products' => $products
        ]);
    }
}