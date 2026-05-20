@extends('site.user.layout')

@section('user_content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-black text-gray-900 tracking-tight">My Wishlist</h1>
        <p class="text-gray-500 font-medium">
            {{ $wishlists->count() }} items saved
        </p>
    </div>

    @if($wishlists->count() > 0)
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="hidden md:grid grid-cols-12 bg-gray-50/50 px-8 py-4 text-xs font-black uppercase tracking-widest text-gray-400 border-b border-gray-100">
            <div class="col-span-6">Product Details</div>
            <div class="col-span-3 text-center">Price</div>
            <div class="col-span-3 text-right">Actions</div>
        </div>

        <div class="divide-y divide-gray-100">
            @foreach($wishlists as $item)
            @if($item->product)
            <div class="grid grid-cols-1 md:grid-cols-12 items-center gap-6 px-8 py-8 group transition-all duration-300 hover:bg-gray-50/30" id="wishlist-item-{{ $item->id }}">
                
                <!-- Product Info -->
                <div class="col-span-1 md:col-span-6 flex items-center gap-6">
                    <div class="relative w-20 h-20 flex-shrink-0 rounded-2xl overflow-hidden bg-gray-100 group-hover:shadow-lg transition-shadow duration-500">
                        <img src="{{ asset('storage/'.($item->product->main_image ?? 'placeholder.png')) }}" 
                             class="w-full h-full object-cover transition duration-700 group-hover:scale-110" 
                             alt="{{ $item->product->name }}">
                    </div>
                    <div class="space-y-1">
                        <h3 class="font-bold text-gray-900 group-hover:text-pink-600 transition-colors">{{ $item->product->name }}</h3>
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">SKU: #{{ str_pad($item->product->id, 5, '0', STR_PAD_LEFT) }}</p>
                        <button onclick="removeWishlist({{ $item->id }})" class="inline-flex items-center gap-1.5 text-xs font-bold text-red-400 hover:text-red-600 transition-colors pt-2">
                            <i data-feather="trash-2" class="w-3.5 h-3.5"></i>
                            Remove
                        </button>
                    </div>
                </div>

                <!-- Price -->
                <div class="col-span-1 md:col-span-3 text-center">
                    @if($item->product->discount_price)
                        <div class="flex flex-col items-center">
                            <span class="text-sm font-black text-pink-600">₹{{ number_format($item->product->discount_price, 2) }}</span>
                            <span class="text-xs text-gray-400 line-through font-medium">₹{{ number_format($item->product->price, 2) }}</span>
                        </div>
                    @else
                        <span class="text-sm font-black text-gray-900">₹{{ number_format($item->product->price, 2) }}</span>
                    @endif
                </div>

                <!-- Actions -->
                <div class="col-span-1 md:col-span-3 text-right">
                    <a href="{{ route('cart.add', $item->product->id) }}" class="inline-flex items-center gap-2 bg-black text-white text-[10px] font-black px-4 py-2 rounded-xl shadow-lg hover:bg-pink-600 transition-all duration-300 tracking-widest">
                        <i data-feather="shopping-bag" class="w-3 h-3"></i>
                        ADD TO CART
                    </a>
                </div>
            </div>
            @endif
            @endforeach
        </div>
    </div>
    @else
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 py-20 text-center">
        <div class="w-20 h-20 bg-pink-50 rounded-full flex items-center justify-center mx-auto mb-6">
            <i data-feather="heart" class="w-8 h-8 text-pink-600"></i>
        </div>
        <h2 class="text-2xl font-black text-gray-900 tracking-tight mb-2">Your wishlist is empty</h2>
        <p class="text-gray-500 max-w-xs mx-auto mb-8 font-medium text-sm">Explore our collection and save your favorites!</p>
        <a href="{{ route('site.collection') }}" class="inline-flex items-center gap-3 bg-black text-white font-black px-8 py-4 rounded-2xl shadow-xl hover:bg-pink-600 transition-all duration-300 tracking-widest text-xs">
            START SHOPPING
            <i data-feather="arrow-right" class="w-4 h-4"></i>
        </a>
    </div>
    @endif
</div>

<script>
function removeWishlist(id) {
    if (!confirm('Are you sure you want to remove this item?')) return;

    fetch('{{ url("/account/wishlist/remove") }}/' + id, {
        method: 'DELETE',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const item = document.getElementById('wishlist-item-' + id);
            if (item) {
                item.remove();
            }
            if (document.querySelectorAll('[id^="wishlist-item-"]').length === 0) {
                location.reload();
            }
        }
    });
}
</script>
@endsection
