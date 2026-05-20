@extends('layouts.app')

@section('content')

<div class="bg-gray-100 py-10">

    <div class="max-w-7xl mx-auto px-6">

        <h1 class="text-3xl font-semibold text-[#c48a45] mb-8">Checkout</h1>

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- LEFT SIDE -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Contact Information -->
                    <div class="bg-white rounded-lg shadow p-6">

                        <h2 class="font-semibold text-lg mb-4 flex items-center gap-2">
                            <span class="bg-orange-200 text-orange-700 w-6 h-6 flex items-center justify-center rounded-full text-sm">1</span>
                            Contact Information
                        </h2>

                        <input type="email" name="email"
                            value="{{ old('email', auth()->user()->email ?? '') }}"
                            class="w-full border rounded px-4 py-2" required>

                        <label class="flex items-center mt-3 text-sm text-gray-600">
                            <input type="checkbox" class="mr-2">
                            Email me with news and offers
                        </label>

                    </div>

                    <!-- Shipping Address -->
                    <div class="bg-white rounded-lg shadow p-6">

                        <h2 class="font-semibold text-lg mb-4 flex items-center gap-2">
                            <span class="bg-orange-200 text-orange-700 w-6 h-6 flex items-center justify-center rounded-full text-sm">2</span>
                            Shipping Address
                        </h2>

                        @if(count($addresses) > 0)
                            <div class="mb-6">
                                <p class="text-sm font-bold text-gray-500 uppercase tracking-widest mb-3 ml-1">Select a saved address</p>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach($addresses as $addr)
                                        <label class="relative border-2 rounded-xl p-4 cursor-pointer hover:border-pink-600 transition-all peer-checked:border-pink-600 has-[:checked]:border-pink-600 has-[:checked]:bg-pink-50/10">
                                            <input type="radio" name="saved_address" class="hidden" 
                                                data-fname="{{ explode(' ', $addr->full_name)[0] ?? '' }}"
                                                data-lname="{{ explode(' ', $addr->full_name)[1] ?? '' }}"
                                                data-address="{{ $addr->address_line1 }}"
                                                data-apartment="{{ $addr->address_line2 }}"
                                                data-city="{{ $addr->city }}"
                                                data-state="{{ $addr->state }}"
                                                data-pincode="{{ $addr->pincode }}"
                                                data-phone="{{ $addr->phone }}"
                                                onclick="fillAddress(this)">
                                            <div class="space-y-1">
                                                <div class="flex items-center justify-between">
                                                    <span class="text-[10px] font-black uppercase tracking-widest text-pink-600 bg-pink-50 px-2 py-0.5 rounded-md">{{ $addr->type }}</span>
                                                    @if($addr->is_default)
                                                        <span class="text-[10px] font-black uppercase text-gray-400">Default</span>
                                                    @endif
                                                </div>
                                                <p class="font-bold text-gray-900">{{ $addr->full_name }}</p>
                                                <p class="text-xs text-gray-500 leading-relaxed">{{ $addr->address_line1 }}, {{ $addr->city }}</p>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                            <div class="relative flex items-center py-4">
                                <div class="flex-grow border-t border-gray-200"></div>
                                <span class="flex-shrink mx-4 text-gray-400 text-xs font-black uppercase tracking-widest">Or enter manually</span>
                                <div class="flex-grow border-t border-gray-200"></div>
                            </div>
                        @endif

                        <div class="grid grid-cols-2 gap-4 mb-4">

                            <input type="text" name="first_name" id="first_name" placeholder="First Name"
                                value="{{ old('first_name') }}" class="border rounded px-4 py-2" required>

                            <input type="text" name="last_name" id="last_name" placeholder="Last Name"
                                value="{{ old('last_name') }}" class="border rounded px-4 py-2" required>

                        </div>

                        <input type="text" name="address" id="address" placeholder="Address"
                            value="{{ old('address') }}" class="border rounded px-4 py-2 w-full mb-4" required>

                        <input type="text" name="apartment" id="apartment" placeholder="Apartment, suite, etc. (optional)"
                            value="{{ old('apartment') }}" class="border rounded px-4 py-2 w-full mb-4">

                        <div class="grid grid-cols-3 gap-4 mb-4">

                            <input type="text" name="city" id="city" placeholder="City"
                                value="{{ old('city') }}" class="border rounded px-4 py-2" required>

                            <select name="state" id="state" class="border rounded px-4 py-2" required>
                                <option value="">Select State</option>
                                <option value="Andhra Pradesh">Andhra Pradesh</option>
                                <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                <option value="Assam">Assam</option>
                                <option value="Bihar">Bihar</option>
                                <option value="Chhattisgarh">Chhattisgarh</option>
                                <option value="Goa">Goa</option>
                                <option value="Gujarat">Gujarat</option>
                                <option value="Haryana">Haryana</option>
                                <option value="Himachal Pradesh">Himachal Pradesh</option>
                                <option value="Jharkhand">Jharkhand</option>
                                <option value="Karnataka">Karnataka</option>
                                <option value="Kerala">Kerala</option>
                                <option value="Madhya Pradesh">Madhya Pradesh</option>
                                <option value="Maharashtra">Maharashtra</option>
                                <option value="Manipur">Manunipur</option>
                                <option value="Meghalaya">Meghalaya</option>
                                <option value="Mizoram">Mizoram</option>
                                <option value="Nagaland">Nagaland</option>
                                <option value="Odisha">Odisha</option>
                                <option value="Punjab">Punjab</option>
                                <option value="Rajasthan">Rajasthan</option>
                                <option value="Sikkim">Sikkim</option>
                                <option value="Tamil Nadu">Tamil Nadu</option>
                                <option value="Telangana">Telangana</option>
                                <option value="Tripura">Tripura</option>
                                <option value="Uttar Pradesh">Uttar Pradesh</option>
                                <option value="Uttarakhand">Uttarakhand</option>
                                <option value="West Bengal">West Bengal</option>
                                <option value="Delhi">Delhi</option>
                            </select>

                            <input type="text" name="pincode" id="pincode" placeholder="PIN Code"
                                value="{{ old('pincode') }}" class="border rounded px-4 py-2" required>

                        </div>

                        <input type="text" name="phone" id="phone" placeholder="Phone"
                            value="{{ old('phone') }}" class="border rounded px-4 py-2 w-full" required>

                    </div>

                    <!-- Payment Method -->
                    <div class="bg-white rounded-lg shadow p-6">

                        <h2 class="font-semibold text-lg mb-4 flex items-center gap-2">
                            <span class="bg-orange-200 text-orange-700 w-6 h-6 flex items-center justify-center rounded-full text-sm">3</span>
                            Payment Method
                        </h2>

                        <div class="space-y-3">

                            <label class="flex items-center border rounded p-3">
                                <input type="radio" name="payment_method" value="upi" class="mr-3" {{ old('payment_method') == 'upi' ? 'checked' : '' }}>
                                UPI (Google Pay / PhonePe / Paytm)
                                <span class="text-xs text-red-500 ml-2">Unavailable</span>
                            </label>

                            <label class="flex items-center border rounded p-3">
                                <input type="radio" name="payment_method" value="card" class="mr-3" {{ old('payment_method') == 'card' ? 'checked' : '' }}>
                                Credit / Debit Card
                                <span class="text-xs text-red-500 ml-2">Unavailable</span>
                            </label>

                            <label class="flex items-center border border-orange-400 bg-orange-50 rounded p-3">
                                <input type="radio" name="payment_method" value="cod" class="mr-3" checked>
                                Cash on Delivery
                            </label>

                        </div>

                    </div>

                    <div class="flex justify-between items-center">

                        <a href="/cart" class="text-sm text-gray-500">
                            ← Return to Cart
                        </a>

                        <button type="submit" class="bg-[#c48a45] text-white px-8 py-3 rounded-lg">
                            Pay Now
                        </button>

                    </div>

                </div>

                <!-- RIGHT SIDE ORDER SUMMARY -->
                <div class="bg-white rounded-lg shadow p-6 h-fit">

                    <h2 class="font-semibold text-lg mb-6">Order Summary</h2>

                    @php $total = 0; @endphp

                    @if(session('cart'))

                        @foreach(session('cart') as $item)

                            @php
                                $total += $item['price'] * $item['quantity'];
                            @endphp

                            <div class="flex items-center justify-between mb-4">

                                <div class="flex items-center gap-3">

                                    <img src="{{ asset('storage/'.$item['image']) }}" class="w-12 h-12 rounded object-cover">

                                    <div class="text-sm">

                                        <p>{{ $item['name'] }}</p>

                                        <p class="text-gray-400 text-xs">
                                            Qty {{ $item['quantity'] }}
                                        </p>

                                    </div>

                                </div>

                                <span class="text-sm font-medium">
                                    ₹{{ $item['price'] * $item['quantity'] }}
                                </span>

                            </div>

                        @endforeach

                    @endif

                    <!-- Coupon -->
                    <form action="{{ route('cart.coupon.apply') }}" method="POST" class="flex gap-2 mb-4 w-full">
                        @csrf
                        <input type="text" name="code" placeholder="Coupon Code" class="border px-3 py-2 w-full rounded" value="{{ session('coupon') }}">
                        <button type="submit" class="w-full bg-black text-white px-4 py-2 rounded my-2 text-lg font-bold text-white uppercase">Apply</button>
                    </form>

                    @if(session('coupon'))
                    <div class="flex items-center justify-between bg-green-50 px-3 py-1 rounded mb-4">
                        <span class="text-[10px] font-bold text-green-600 uppercase">{{ session('coupon') }}</span>
                        <a href="{{ route('cart.coupon.remove') }}" class="text-red-400">×</a>
                    </div>
                    @endif

                    <hr class="mb-4">

                    <div class="flex justify-between text-sm mb-2">
                        <span>Subtotal</span>
                        <span>₹{{ number_format($subtotal, 2) }}</span>
                    </div>

                    @if($discount > 0)
                    <div class="flex justify-between text-sm mb-2 text-green-600">
                        <span>Discount</span>
                        <span>- ₹{{ number_format($discount, 2) }}</span>
                    </div>
                    @endif

                    <div class="flex justify-between text-sm mb-4">
                        <span>Shipping</span>
                        <span>₹0.00</span>
                    </div>

                    <div class="flex justify-between text-lg font-semibold text-[#c48a45]">
                        <span>Total</span>
                        <span>₹{{ number_format($subtotal - $discount, 2) }}</span>
                    </div>

                </div>

            </div>

        </form>

    </div>

</div>

<script>
function fillAddress(el) {
    document.getElementById('first_name').value = el.getAttribute('data-fname');
    document.getElementById('last_name').value = el.getAttribute('data-lname');
    document.getElementById('address').value = el.getAttribute('data-address');
    document.getElementById('apartment').value = el.getAttribute('data-apartment');
    document.getElementById('city').value = el.getAttribute('data-city');
    document.getElementById('state').value = el.getAttribute('data-state');
    document.getElementById('pincode').value = el.getAttribute('data-pincode');
    document.getElementById('phone').value = el.getAttribute('data-phone');
}
</script>

@endsection
