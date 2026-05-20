<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Coupon;

class CartController extends Controller
{

    public function index()
    {
        $cart = session()->get('cart', []);
        $subtotal = 0;
        foreach($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $coupon = null;
        $discount = 0;
        if(session()->has('coupon')) {
            $coupon = Coupon::where('code', session('coupon'))->first();
            if($coupon && $coupon->isValid($subtotal)) {
                $discount = $coupon->calculateDiscount($subtotal);
            } else {
                session()->forget('coupon');
            }
        }

        return view('site.cart', compact('subtotal', 'discount', 'coupon'));
    }

    public function applyCoupon(Request $request)
    {
        $coupon = Coupon::where('code', $request->code)->first();

        if(!$coupon) {
            return back()->with('error', 'Invalid coupon code.');
        }

        $subtotal = 0;
        foreach(session('cart', []) as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        if(!$coupon->isValid($subtotal)) {
            return back()->with('error', 'Coupon is either expired or minimum amount not met.');
        }

        session()->put('coupon', $coupon->code);

        return back()->with('success', 'Coupon applied successfully!');
    }

    public function removeCoupon()
    {
        session()->forget('coupon');
        return back()->with('success', 'Coupon removed.');
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $quantity = $request->input('quantity', 1);
        $sizeName = $request->input('size');

        $cart = session()->get('cart', []);

        $price = $product->discount_price ?? $product->price;

        // Check if size has a specific price
        if ($sizeName) {
            $size = $product->sizes()->where('name', $sizeName)->first();
            if ($size && $size->pivot->price) {
                $price = $size->pivot->price;
            }
        }

        $cartKey = $id;
        if($sizeName){
            $cartKey = $id . '_' . $sizeName;
        }

        if(isset($cart[$cartKey])){
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            $cart[$cartKey] = [
                "product_id" => $id,
                "name" => $product->name,
                "price" => $price,
                "image" => $product->main_image,
                "quantity" => $quantity,
                "size" => $sizeName
            ];
        }

        session()->put('cart', $cart);

        if ($request->has('buy_now')) {
            if (!auth()->check()) {
                return redirect()->route('login')->with('info', 'Please login to continue checkout.');
            }
            return redirect()->route('checkout.index');
        }

        return redirect()->back()->with('success', 'Product added to cart!');
    }


    public function remove($id)
    {
        $cart = session()->get('cart');

        if(isset($cart[$id])){
            unset($cart[$id]);
        }

        session()->put('cart', $cart);

        return redirect()->back();
    }


    public function clear()
    {
        session()->forget('cart');

        return redirect()->back();
    }

}