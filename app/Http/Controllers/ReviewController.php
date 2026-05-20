<?php
// app/Http/Controllers/ReviewController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string'
        ]);

        if (!auth()->check()) {
            return redirect()->route('login')->with('info', 'Please login to write a review.');
        }

        $userId = auth()->id();
        $productId = $request->product_id;

        // Verify if user has purchased this product and get the order
        $orderItem = \App\Models\OrderItem::whereHas('order', function ($query) use ($userId) {
                $query->where('user_id', $userId)->where('status', 'completed');
            })
            ->where('product_id', $productId)
            ->whereDoesntHave('review', function($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->first();

        if (!$orderItem) {
            // Check if they ever purchased it
            $everPurchased = \App\Models\Order::where('user_id', $userId)
                ->whereHas('items', function ($query) use ($productId) {
                    $query->where('product_id', $productId);
                })
                ->where('status', 'completed')
                ->exists();

            if (!$everPurchased) {
                return back()->with('error', 'Please purchase this product before writing a review.');
            } else {
                return back()->with('error', 'You have already reviewed this product for all your orders.');
            }
        }

        Review::create([
            'user_id' => $userId,
            'product_id' => $productId,
            'order_id' => $orderItem->order_id,
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);

        return back()->with('success', 'Review submitted!');
    }
}