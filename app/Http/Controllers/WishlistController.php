<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Display the wishlist page
     */
    public function index()
    {
        $wishlists = Wishlist::with('product')->where('user_id', Auth::id())->get();
        return view('site.user.wishlist', compact('wishlists'));
    }

    /**
     * Add a product to the wishlist
     */
    public function add($product_id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('info', 'Please login to add items to your wishlist.');
        }

        $user_id = Auth::id();

        if (!Wishlist::where('user_id', $user_id)->where('product_id', $product_id)->exists()) {
            Wishlist::create([
                'user_id' => $user_id,
                'product_id' => $product_id
            ]);
        }

        // Update session count
        $count = Wishlist::where('user_id', $user_id)->count();
        session(['wishlist_count' => $count]);

        if (request()->ajax()) {
            return response()->json(['success' => true, 'count' => $count]);
        }

        return back()->with('success', 'Product added to your wishlist!');
    }

    /**
     * Remove a product from the wishlist
     */
    public function remove($id)
    {
        $wishlist = Wishlist::where('id', $id)->where('user_id', Auth::id())->first();
        
        if ($wishlist) {
            $wishlist->delete();
            
            // Update session count
            $count = Wishlist::where('user_id', Auth::id())->count();
            session(['wishlist_count' => $count]);

            if (request()->ajax()) {
                return response()->json(['success' => true, 'count' => $count]);
            }
            return back()->with('success', 'Product removed from wishlist.');
        }

        if (request()->ajax()) {
            return response()->json(['success' => false], 404);
        }
        return back()->with('error', 'Item not found.');
    }
}