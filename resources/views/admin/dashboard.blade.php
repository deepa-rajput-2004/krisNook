@extends('admin.layout')

@section('content')

<div class="bg-gray-100 min-h-screen p-8">

    {{-- ================= HEADER SECTION ================= --}}
    <div class="flex justify-between items-start mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
            <p class="text-gray-500 mt-1">
                Welcome back, Admin! Here's what's happening today.
            </p>
        </div>

        <a href="{{ route('admin.products.create') }}" class="bg-black text-white px-5 py-2 rounded-xl shadow hover:bg-gray-800 transition">
            + Add Product
        </a>
    </div>


    {{-- ================= STAT CARDS ================= --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

        {{-- Revenue --}}
        <div class="bg-white p-6 rounded-2xl shadow-sm">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm">Total Revenue</p>
                    <h2 class="text-2xl font-bold mt-2">₹{{ number_format($totalRevenue, 2) }}</h2>
                    <p class="text-green-500 text-sm mt-2">
                        <span class="text-gray-400">from completed orders</span>
                    </p>
                </div>
                <div class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                    ₹
                </div>
            </div>
        </div>

        {{-- Orders --}}
        <div class="bg-white p-6 rounded-2xl shadow-sm">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm">Total Orders</p>
                    <h2 class="text-2xl font-bold mt-2">{{ $totalOrders }}</h2>
                    <p class="text-blue-500 text-sm mt-2">
                        <span class="text-gray-400">all time</span>
                    </p>
                </div>
                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center">
                    👜
                </div>
            </div>
        </div>

        {{-- Products --}}
        <div class="bg-white p-6 rounded-2xl shadow-sm">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm">Active Products</p>
                    <h2 class="text-2xl font-bold mt-2">{{ $activeProducts }}</h2>
                    <p class="text-purple-400 text-sm mt-2">Published</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center">
                    🎁
                </div>
            </div>
        </div>

        {{-- Users --}}
        <div class="bg-white p-6 rounded-2xl shadow-sm">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm">Total Users</p>
                    <h2 class="text-2xl font-bold mt-2">{{ $totalUsers }}</h2>
                    <p class="text-orange-500 text-sm mt-2">
                        <span class="text-gray-400">registered</span>
                    </p>
                </div>
                <div class="w-12 h-12 bg-orange-100 text-orange-500 rounded-full flex items-center justify-center">
                    👥
                </div>
            </div>
        </div>

    </div>


    {{-- ================= MAIN GRID ================= --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- LEFT SIDE --}}
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm">

            <div class="flex justify-between items-center px-6 py-4 border-b">
                <h3 class="font-semibold text-gray-800">Recent Orders</h3>
                <a href="#" class="text-sm text-gray-500 hover:text-black">View All</a>
            </div>

            <div class="p-6">
                <table class="w-full text-sm">
                    <thead class="text-gray-500 border-b">
                        <tr>
                            <th class="text-left py-3">ORDER ID</th>
                            <th class="text-left py-3">CUSTOMER</th>
                            <th class="text-left py-3">STATUS</th>
                            <th class="text-left py-3">AMOUNT</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($recentOrders as $order)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-4 font-medium">{{ $order->order_number }}</td>
                            <td>{{ $order->first_name }} {{ $order->last_name }}</td>
                            <td>
                                <span class="px-3 py-1 rounded-full text-xs font-medium {{ $order->status == 'completed' ? 'bg-green-100 text-green-600' : 'bg-orange-100 text-orange-600' }}">
                                    ● {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="font-semibold">₹{{ number_format($order->total, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-4 text-center text-gray-500">No recent orders.</td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>


        {{-- RIGHT SIDE --}}
        <div class="space-y-6">

            {{-- Top Selling --}}
            <div class="bg-white p-6 rounded-2xl shadow-sm">
                <h3 class="font-semibold mb-4">Top Selling</h3>

                @forelse($topSellingProducts as $product)
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 bg-gray-100 rounded-xl flex items-center justify-center text-xs text-gray-400">
                        📦
                    </div>

                    <div class="flex-1">
                        <p class="font-medium text-sm">{{ $product->product_name }}</p>
                        <p class="text-gray-400 text-xs">{{ $product->total_sales }} sales</p>
                    </div>

                    <span class="font-semibold">₹{{ number_format($product->total_revenue, 0) }}</span>
                </div>
                @empty
                <p class="text-gray-500 text-sm">No sales data available.</p>
                @endforelse
            </div>

            {{-- Refill Requests --}}
            <div class="bg-black text-white p-6 rounded-2xl relative overflow-hidden">
                <h3 class="font-semibold mb-3">Refill Requests</h3>

                <p class="text-gray-300 text-sm mb-5">
                    You have 1 pending refill requests to review.
                </p>

                <button class="bg-white text-black px-4 py-2 rounded-lg text-sm font-medium">
                    Review Requests
                </button>

                <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-gray-800 rounded-full opacity-40"></div>
            </div>

        </div>

    </div>

</div>

@endsection