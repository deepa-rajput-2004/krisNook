@extends('site.user.layout')

@section('user_content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-black text-gray-900 tracking-tight">Order History</h1>
        <p class="text-gray-500 font-medium">
            {{ $orders->total() }} orders placed so far
        </p>
    </div>

    @forelse($orders as $order)
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden group hover:shadow-xl transition-all duration-500">
        <!-- Order Header -->
        <div class="bg-gray-50/50 px-8 py-6 flex flex-wrap justify-between items-center gap-6 border-b border-gray-100">
            <div class="flex gap-12">
                <div class="space-y-1">
                    <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Order Placed</p>
                    <p class="text-sm font-bold text-gray-900">{{ $order->created_at->format('M d, Y') }}</p>
                </div>
                <div class="space-y-1">
                    <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Total Amount</p>
                    <p class="text-sm font-bold text-pink-600">₹{{ number_format($order->total, 2) }}</p>
                </div>
                <div class="space-y-1">
                    <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Order Number</p>
                    <p class="text-sm font-bold text-gray-900">#{{ $order->order_number }}</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest 
                    {{ $order->status == 'completed' ? 'bg-green-100 text-green-600' : 'bg-orange-100 text-orange-600' }}">
                    ● {{ $order->status }}
                </span>
                <a href="#" class="text-xs font-black text-gray-400 hover:text-black transition-colors uppercase tracking-widest">
                    View Details
                </a>
            </div>
        </div>

        <!-- Order Items -->
        <div class="p-8">
            <div class="space-y-6">
                @foreach($order->items as $item)
                <div class="flex items-center gap-6">
                    <div class="w-20 h-20 rounded-2xl overflow-hidden bg-gray-50 flex-shrink-0 border border-gray-100">
                        <img src="{{ $item->product && $item->product->main_image ? asset('storage/'.$item->product->main_image) : 'https://via.placeholder.com/100' }}" 
                             class="w-full h-full object-cover" alt="{{ $item->product_name }}">
                    </div>
                    <div class="flex-1">
                        <h4 class="font-bold text-gray-900">{{ $item->product_name }}</h4>
                        @if($item->size)
                            <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Size: {{ $item->size }}</p>
                        @endif
                        <p class="text-xs text-gray-400 font-medium mt-1">Qty: {{ $item->quantity }} • ₹{{ number_format($item->price, 2) }} each</p>
                    </div>
                    @if($order->status == 'completed')
                    <button class="text-xs font-black text-pink-600 hover:underline uppercase tracking-widest">
                        Write Review
                    </button>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 py-20 text-center">
        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
            <i data-feather="package" class="w-8 h-8 text-gray-300"></i>
        </div>
        <h2 class="text-2xl font-black text-gray-900 tracking-tight mb-2">No orders found</h2>
        <p class="text-gray-500 max-w-xs mx-auto mb-8 font-medium text-sm">You haven't placed any orders yet. Start your spiritual journey today!</p>
        <a href="{{ route('site.collection') }}" class="inline-flex items-center gap-3 bg-black text-white font-black px-8 py-4 rounded-2xl shadow-xl hover:bg-pink-600 transition-all duration-300 tracking-widest text-xs">
            EXPLORE COLLECTION
            <i data-feather="arrow-right" class="w-4 h-4"></i>
        </a>
    </div>
    @endforelse

    <div class="mt-8">
        {{ $orders->links() }}
    </div>
</div>
@endsection
