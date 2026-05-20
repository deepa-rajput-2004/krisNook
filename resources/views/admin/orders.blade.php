@extends('admin.layout')

@section('content')

<div class="max-w-7xl mx-auto">

    <!-- Header -->
    <div class="flex justify-between items-start mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Order Management</h1>
            <p class="text-gray-500 mt-1">Monitor and manage all your store orders.</p>
        </div>

        <button class="bg-black hover:bg-gray-900 text-white px-5 py-2 rounded-lg font-medium flex items-center gap-2">
            ⬇ Export Report
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

        <!-- Total Orders -->
        <div class="bg-white p-6 rounded-xl shadow flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Total Orders</p>
                <h2 class="text-3xl font-bold mt-1">2</h2>
            </div>
            <div class="w-12 h-12 bg-blue-100 text-blue-600 flex items-center justify-center rounded-full text-xl">
                👜
            </div>
        </div>

        <!-- Pending -->
        <div class="bg-white p-6 rounded-xl shadow flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Pending</p>
                <h2 class="text-3xl font-bold mt-1">0</h2>
            </div>
            <div class="w-12 h-12 bg-orange-100 text-orange-500 flex items-center justify-center rounded-full text-xl">
                🕒
            </div>
        </div>

        <!-- Completed -->
        <div class="bg-white p-6 rounded-xl shadow flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Completed</p>
                <h2 class="text-3xl font-bold mt-1">2</h2>
            </div>
            <div class="w-12 h-12 bg-green-100 text-green-600 flex items-center justify-center rounded-full text-xl">
                ✔
            </div>
        </div>

        <!-- Cancelled -->
        <div class="bg-white p-6 rounded-xl shadow flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Cancelled</p>
                <h2 class="text-3xl font-bold mt-1">0</h2>
            </div>
            <div class="w-12 h-12 bg-red-100 text-red-500 flex items-center justify-center rounded-full text-xl">
                ✖
            </div>
        </div>

    </div>


    <!-- Table Card -->
    <div class="bg-white rounded-xl shadow overflow-hidden">

        <!-- Top Filters -->
        <div class="p-5 flex flex-wrap items-center gap-4 border-b">

            <input type="text"
                placeholder="Search orders by ID, customer..."
                class="flex-1 min-w-[250px] border rounded-lg px-4 py-2 focus:ring-2 focus:ring-black outline-none">

            <select class="border rounded-lg px-4 py-2">
                <option>Bulk Actions</option>
                <option>Mark Pending</option>
                <option>Mark processing</option>
                <option>Mark Shipped</option>
                <option>Mark Out of Delivery</option>
                <option>Mark Delivered</option>
                <option>Mark Cancelled</option>
            </select>

            <button class="bg-gray-900 text-white px-4 py-2 rounded-lg">
                Apply
            </button>

            <select class="border rounded-lg px-4 py-2">
                <option>Last 30 Days</option>
                <option>Last 3 Months</option>
                <option>This Year</option>
            </select>

            <select class="border rounded-lg px-4 py-2">
                <option>Show 10</option>
            </select>

        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">

                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4 text-left"><input type="checkbox"></th>
                        <th class="px-6 py-4 text-left">Order ID</th>
                        <th class="px-6 py-4 text-left">Date</th>
                        <th class="px-6 py-4 text-left">Customer</th>
                        <th class="px-6 py-4 text-left">Payment Status</th>
                        <th class="px-6 py-4 text-left">Status</th>
                        <th class="px-6 py-4 text-left">Amount</th>
                        <th class="px-6 py-4 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($orders as $order)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-5">
                            <input type="checkbox">
                        </td>
                        <td class="px-6 py-5 font-semibold text-gray-800">
                            {{ $order->order_number }}
                        </td>
                        <td class="px-6 py-5 text-gray-600">
                            {{ $order->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-5 flex items-center gap-3">
                            <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-xs font-semibold">
                                {{ substr($order->first_name, 0, 1) }}
                            </div>
                            {{ $order->first_name }} {{ $order->last_name }}
                        </td>
                        <td class="px-6 py-5">
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-medium uppercase">
                                {{ $order->payment_method }}
                            </span>
                        </td>
                        <td class="px-6 py-5">
                            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                                @csrf
                                <select name="status" onchange="this.form.submit()" class="border px-3 py-1 rounded-full text-sm {{ $order->status == 'completed' ? 'border-green-400 text-green-600 bg-green-50' : 'border-orange-400 text-orange-600 bg-orange-50' }}">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </form>
                        </td>
                        <td class="px-6 py-5 font-medium">
                            ₹{{ number_format($order->total, 2) }}
                        </td>
                        <td class="px-6 py-5 text-right">
                            <a href="{{ route('admin.orders.show', $order->id) }}" 
                            class="text-gray-600 hover:text-black text-lg">
                                ➡
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-5 text-center text-gray-500">No orders found.</td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

</div>

@endsection