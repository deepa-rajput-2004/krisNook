<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
{
    $orders = Order::where('user_id', auth()->id())
                ->latest()
                ->paginate(5);

    return view('site.user.orders', compact('orders'));
}
}