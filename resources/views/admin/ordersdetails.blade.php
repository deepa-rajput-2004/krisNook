@extends('admin.layout')

@section('content')

<div class="max-w-7xl mx-auto">

    <!-- Header -->
    <div class="flex justify-between items-start mb-6 ">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Order #{{ $order->order_number }}
            </h1>
            <p class="text-gray-500 mt-1">
                {{ $order->created_at->format('M d, Y, h:i A') }}
            </p>
        </div>

        <div class="flex items-center gap-3">
            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                @csrf
                <select name="status" onchange="this.form.submit()" class="border rounded-lg px-4 py-2">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </form>

            <button class="bg-blue-100 text-blue-600 px-4 py-2 rounded-lg">
                Invoice
            </button>

            <button class="bg-red-100 text-red-600 px-4 py-2 rounded-lg">
                Delete Order
            </button>

        </div>
    </div>


    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left Section -->
<div class="lg:col-span-2 bg-white rounded-xl shadow overflow-hidden">

    <!-- Header -->
    <div class="px-6 py-4 border-b font-semibold text-gray-700">
        Order Details
    </div>

    <!-- Table Header -->
    <div class="hidden md:grid grid-cols-12 gap-4 px-6 py-3 bg-gray-50 text-sm font-semibold text-gray-500">
        <div class="col-span-6">PRODUCT</div>
        <div class="col-span-2 text-right">PRICE</div>
        <div class="col-span-2 text-center">QTY</div>
        <div class="col-span-2 text-right">TOTAL</div>
    </div>

    <!-- Product Rows -->
    @foreach($order->items as $item)
    <div class="grid grid-cols-12 gap-4 items-center px-6 py-6 border-b">

        <!-- Product Info -->
        <div class="col-span-6 flex items-center gap-4">
            @if($item->product && $item->product->main_image)
                <img src="{{ asset('storage/' . $item->product->main_image) }}"
                     class="w-16 h-16 rounded-lg object-cover">
            @else
                <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center text-xs text-gray-400">No Image</div>
            @endif

            <div>
                <p class="font-semibold text-gray-700">
                    {{ $item->product_name }}
                </p>
                @if($item->size)
                    <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Size: {{ $item->size }}</p>
                @endif
            </div>
        </div>

        <!-- Price -->
        <div class="col-span-2 text-right text-gray-600">
            ₹{{ number_format($item->price, 2) }}
        </div>

        <!-- Qty -->
        <div class="col-span-2 text-center text-gray-600">
            {{ $item->quantity }}
        </div>

        <!-- Total -->
        <div class="col-span-2 text-right text-gray-700 font-medium">
            ₹{{ number_format($item->total, 2) }}
        </div>

    </div>
    @endforeach

    <!-- Summary -->
    <div class="px-6 py-6 text-right space-y-2">
        <p class="text-gray-600">Subtotal: ₹{{ number_format($order->subtotal, 2) }}</p>
        <p class="text-gray-600">Shipping: {{ $order->shipping > 0 ? '₹' . number_format($order->shipping, 2) : 'Free' }}</p>
        <p class="text-lg font-bold text-indigo-600">
            Total: ₹{{ number_format($order->total, 2) }}
        </p>
    </div>

</div>

        <!-- Right Section -->
        <div class="space-y-6">

            <!-- Customer Details -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="font-semibold mb-4">Customer Details</h2>

                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center">
                        {{ substr($order->first_name, 0, 1) }}{{ substr($order->last_name, 0, 1) }}
                    </div>
                    <div>
                        <p class="font-medium">{{ $order->first_name }} {{ $order->last_name }}</p>
                        <p class="text-sm text-gray-500">User ID: #{{ $order->user_id }}</p>
                    </div>
                </div>

                <p class="text-sm text-gray-600">Email: {{ $order->email }}</p>
                <p class="text-sm text-gray-600">Phone: {{ $order->phone }}</p>
            </div>


            <!-- Shipping Address -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="font-semibold mb-4">Shipping Address</h2>
                <p class="text-gray-600 text-sm">
                    {{ $order->address }} @if($order->apartment), {{ $order->apartment }} @endif <br>
                    {{ $order->city }}, {{ $order->state }} <br>
                    {{ $order->pincode }}
                </p>
            </div>


            <!-- Payment Info -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="font-semibold mb-4">Payment Info</h2>
                <p class="text-sm text-gray-600">Method: {{ strtoupper($order->payment_method) }}</p>
                <p class="text-{{ $order->status == 'completed' ? 'green' : 'orange' }}-600 font-medium text-sm">
                    Status: {{ ucfirst($order->status) }}
                </p>
            </div>

        </div>

    </div>

</div>

@endsection