@extends('layouts.app')

@section('content')

<div class="bg-gray-50 min-h-screen py-16">
    <div class="max-w-7xl mx-auto px-6">

        <div class="flex items-center justify-between mb-10">
            <h1 class="text-4xl font-black text-gray-900 tracking-tight">Shopping Bag</h1>
            <p class="text-gray-500 font-medium">
                {{ session('cart') ? count(session('cart')) : 0 }} items in your bag
            </p>
        </div>

        @if(session('cart') && count(session('cart')) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">

            <!-- CART ITEMS -->
            <div class="lg:col-span-8 space-y-6">
                
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="hidden md:grid grid-cols-12 bg-gray-50/50 px-8 py-4 text-xs font-black uppercase tracking-widest text-gray-400 border-b border-gray-100">
                        <div class="col-span-6">Product Details</div>
                        <div class="col-span-2 text-center">Price</div>
                        <div class="col-span-2 text-center">Quantity</div>
                        <div class="col-span-2 text-right">Total</div>
                    </div>

                    <div class="divide-y divide-gray-100">
                        @foreach(session('cart') as $id => $item)
                        <div class="grid grid-cols-1 md:grid-cols-12 items-center gap-6 px-6 md:px-8 py-8 group transition-all duration-300 hover:bg-gray-50/30">
                            
                            <!-- Product Info -->
                            <div class="col-span-1 md:col-span-6 flex items-center gap-4 md:gap-6">
                                <div class="relative w-20 h-20 md:w-24 md:h-24 flex-shrink-0 rounded-2xl overflow-hidden bg-gray-100 group-hover:shadow-lg transition-shadow duration-500">
                                    <img src="{{ asset('storage/'.$item['image']) }}" 
                                         class="w-full h-full object-cover transition duration-700 group-hover:scale-110" 
                                         alt="{{ $item['name'] }}">
                                </div>
                                <div class="space-y-1">
                                    <h3 class="font-bold text-gray-900 group-hover:text-pink-600 transition-colors text-sm md:text-base">{{ $item['name'] }}</h3>
                                    @if(isset($item['size']) && $item['size'])
                                        <p class="text-[10px] md:text-xs text-gray-500 font-bold uppercase tracking-wider">Size: {{ $item['size'] }}</p>
                                    @endif
                                    <p class="text-[10px] md:text-xs text-gray-400 font-bold uppercase tracking-wider">SKU: #{{ str_pad($item['product_id'] ?? $id, 5, '0', STR_PAD_LEFT) }}</p>
                                    <a href="{{ route('cart.remove', $id) }}" class="inline-flex items-center gap-1.5 text-[10px] md:text-xs font-bold text-red-400 hover:text-red-600 transition-colors pt-2">
                                        <i data-feather="trash-2" class="w-3.5 h-3.5"></i>
                                        Remove Item
                                    </a>
                                </div>
                            </div>

                            <!-- Mobile view for Price, Qty, Total -->
                            <div class="col-span-1 md:col-span-6 grid grid-cols-3 md:grid-cols-6 items-center gap-4">
                                <!-- Price -->
                                <div class="md:col-span-2 text-left md:text-center">
                                    <p class="md:hidden text-[10px] font-black text-gray-400 uppercase mb-1">Price</p>
                                    <span class="text-sm font-black text-gray-900">₹{{ number_format($item['price'], 2) }}</span>
                                </div>

                                <!-- Quantity -->
                                <div class="md:col-span-2 flex flex-col md:items-center">
                                    <p class="md:hidden text-[10px] font-black text-gray-400 uppercase mb-1">Qty</p>
                                    <div class="flex items-center justify-center bg-gray-50 rounded-xl p-2 w-fit md:mx-auto border border-gray-100">
                                        <span class="text-sm font-black text-gray-900 px-2 md:px-4">{{ $item['quantity'] }}</span>
                                    </div>
                                </div>

                                <!-- Total -->
                                <div class="md:col-span-2 text-right">
                                    <p class="md:hidden text-[10px] font-black text-gray-400 uppercase mb-1">Total</p>
                                    <span class="text-base md:text-lg font-black text-gray-900">₹{{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- CART ACTIONS -->
                <div class="flex flex-col sm:flex-row items-center justify-between gap-6 px-4">
                    <a href="{{ route('site.collection') }}" class="inline-flex items-center gap-2 text-sm font-black text-gray-400 hover:text-pink-600 transition-colors group">
                        <i data-feather="arrow-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i>
                        CONTINUE SHOPPING
                    </a>
                    <a href="{{ route('cart.clear') }}" class="inline-flex items-center gap-2 text-xs font-black text-gray-400 hover:text-red-500 transition-colors">
                        <i data-feather="refresh-cw" class="w-3.5 h-3.5"></i>
                        CLEAR ENTIRE BAG
                    </a>
                </div>

            </div>

            <!-- ORDER SUMMARY -->
            <div class="lg:col-span-4">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 sticky top-24 space-y-8">
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">Order Summary</h2>

                    <!-- Coupon Code -->
                    <div class="space-y-4">
                        <form action="{{ route('cart.coupon.apply') }}" method="POST" class="flex gap-2">
                            @csrf
                            <input type="text" name="code" placeholder="PROMO CODE" class="flex-1 bg-gray-50 border-none rounded-xl px-4 py-3 font-bold text-xs uppercase tracking-widest focus:ring-2 focus:ring-pink-600" value="{{ session('coupon') }}">
                            <button type="submit" class="bg-black text-white px-6 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-pink-600 transition-all">APPLY</button>
                        </form>
                        @if(session('coupon'))
                        <div class="flex items-center justify-between bg-green-50 px-4 py-2 rounded-xl border border-green-100">
                            <span class="text-[10px] font-black text-green-600 uppercase tracking-widest">Applied: {{ session('coupon') }}</span>
                            <a href="{{ route('cart.coupon.remove') }}" class="text-red-400 hover:text-red-600">
                                <i data-feather="x-circle" class="w-4 h-4"></i>
                            </a>
                        </div>
                        @endif
                        @if(session('error'))
                            <p class="text-red-500 text-[10px] font-black uppercase tracking-widest px-2">{{ session('error') }}</p>
                        @endif
                    </div>

                    <div class="space-y-4">
                        <div class="flex justify-between items-center text-sm font-bold text-gray-400">
                            <span>Bag Subtotal</span>
                            <span class="text-gray-900">₹{{ number_format($subtotal, 2) }}</span>
                        </div>
                        @if($discount > 0)
                        <div class="flex justify-between items-center text-sm font-bold text-green-500">
                            <span>Discount</span>
                            <span>- ₹{{ number_format($discount, 2) }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between items-center text-sm font-bold text-gray-400">
                            <span>Estimated Shipping</span>
                            <span class="text-green-500">FREE</span>
                        </div>
                        <div class="flex justify-between items-center text-sm font-bold text-gray-400">
                            <span>Tax (Included)</span>
                            <span class="text-gray-900">₹0.00</span>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-gray-100">
                        <div class="flex justify-between items-center mb-8">
                            <span class="text-lg font-black text-gray-900 uppercase tracking-widest">Total</span>
                            <span class="text-3xl font-black text-pink-600 tracking-tight">₹{{ number_format($subtotal - $discount, 2) }}</span>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="block w-full bg-black text-white text-center font-black py-5 rounded-2xl shadow-xl hover:bg-pink-600 transition-all duration-300 tracking-widest text-sm mb-4">
                            CHECKOUT NOW
                        </a>

                        <div class="flex items-center justify-center gap-4 py-4">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/98/Visa_Inc._logo_%282005%E2%80%932014%29.svg/1280px-Visa_Inc._logo_%282005%E2%80%932014%29.svg.png?_=20170118154621" class="h-3 opacity-30" alt="Visa">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" class="h-5 opacity-30" alt="Mastercard">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" class="h-3 opacity-30" alt="PayPal">
                        </div>
                    </div>
                </div>
            </div>

        </div>
        @else
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 py-32 text-center">
            <div class="w-24 h-24 bg-pink-50 rounded-full flex items-center justify-center mx-auto mb-8">
                <i data-feather="shopping-bag" class="w-10 h-10 text-pink-600"></i>
            </div>
            <h2 class="text-3xl font-black text-gray-900 tracking-tight mb-4">Your bag is empty</h2>
            <p class="text-gray-500 max-w-xs mx-auto mb-10 font-medium">Looks like you haven't added anything to your bag yet. Explore our divine collection!</p>
            <a href="{{ route('site.collection') }}" class="inline-flex items-center gap-3 bg-black text-white font-black px-10 py-5 rounded-2xl shadow-xl hover:bg-pink-600 transition-all duration-300 tracking-widest text-sm">
                START SHOPPING
                <i data-feather="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
        @endif

    </div>
</div>

@endsection
