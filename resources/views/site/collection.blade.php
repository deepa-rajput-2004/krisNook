@extends('layouts.app')
@section('content')

<div class="max-w-[1600px] mx-auto">
    <div class="flex flex-col lg:flex-row gap-0">

        <!-- Sidebar (Mobile Toggle) -->
        <div class="lg:hidden p-4 border-b bg-white">
            <button onclick="document.getElementById('sidebar').classList.toggle('hidden')" 
                class="flex items-center gap-2 text-pink-600 font-bold">
                <i data-feather="filter" class="w-5 h-5"></i>
                Show Filters
            </button>
        </div>

        <!-- Sidebar -->
        <div id="sidebar" class="hidden lg:block w-full lg:w-72 bg-white border-r min-h-screen lg:sticky lg:top-20 h-fit overflow-y-auto z-30">
            <div class="p-6 space-y-8">

                <!-- Categories -->
                <div>
                    <h2 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-4">Categories</h2>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ route('site.collection') }}" class="flex items-center justify-between group">
                                <span class="text-sm {{ !request()->filled('category') ? 'text-pink-600 font-bold' : 'text-gray-600 group-hover:text-pink-600 transition' }}">
                                    All Categories
                                </span>
                                @if(!request()->filled('category'))
                                <div class="w-1.5 h-1.5 rounded-full bg-pink-600"></div>
                                @endif
                            </a>
                        </li>
                        @foreach($categories as $cat)
                        <li>
                            <a href="{{ route('site.collection', ['category' => $cat->id] + request()->except('category')) }}" class="flex items-center justify-between group">
                                <span class="text-sm {{ request('category') == $cat->id ? 'text-pink-600 font-bold' : 'text-gray-600 group-hover:text-pink-600 transition' }}">
                                    {{ $cat->name }}
                                </span>
                                @if(request('category') == $cat->id)
                                <div class="w-1.5 h-1.5 rounded-full bg-pink-600"></div>
                                @endif
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Collections -->
                <div>
                    <h2 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-4">Collections</h2>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ route('site.collection', request()->except('collection')) }}" class="flex items-center justify-between group">
                                <span class="text-sm {{ !request()->filled('collection') ? 'text-pink-600 font-bold' : 'text-gray-600 group-hover:text-pink-600 transition' }}">
                                    All Collections
                                </span>
                                @if(!request()->filled('collection'))
                                <div class="w-1.5 h-1.5 rounded-full bg-pink-600"></div>
                                @endif
                            </a>
                        </li>
                        @foreach($collections as $coll)
                        <li>
                            <a href="{{ route('site.collection', ['collection' => $coll->id] + request()->except('collection')) }}" class="flex items-center justify-between group">
                                <span class="text-sm {{ request('collection') == $coll->id ? 'text-pink-600 font-bold' : 'text-gray-600 group-hover:text-pink-600 transition' }}">
                                    {{ $coll->name }}
                                </span>
                                @if(request('collection') == $coll->id)
                                <div class="w-1.5 h-1.5 rounded-full bg-pink-600"></div>
                                @endif
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Occasion Filter -->
                <div class="pt-4 border-t border-gray-100">
                    <button onclick="toggleFilter('occasionFilter', this)" 
                        class="w-full flex justify-between items-center text-xs font-black uppercase tracking-widest text-gray-400 mb-4">
                        Filter by Occasion
                        <i data-feather="chevron-down" class="w-4 h-4 arrow transition-transform duration-300 {{ request()->filled('occasion') ? 'rotate-180' : '' }}"></i>
                    </button>
                    <div id="occasionFilter" class="{{ request()->filled('occasion') ? '' : 'hidden' }} space-y-3">
                        @foreach(['Janmashtami','Diwali','Holi','Raksha Bandhan'] as $occasion)
                        <a href="{{ route('site.collection', ['occasion' => $occasion] + request()->except('occasion')) }}" 
                           class="flex items-center gap-3 group">
                            <div class="w-4 h-4 border rounded flex items-center justify-center {{ request('occasion') == $occasion ? 'bg-pink-600 border-pink-600' : 'border-gray-300 group-hover:border-pink-600 transition' }}">
                                @if(request('occasion') == $occasion)
                                <i data-feather="check" class="w-3 h-3 text-white"></i>
                                @endif
                            </div>
                            <span class="text-sm {{ request('occasion') == $occasion ? 'text-pink-600 font-bold' : 'text-gray-600 group-hover:text-pink-600 transition' }}">{{ $occasion }}</span>
                        </a>
                        @endforeach
                    </div>
                </div>

                <!-- Price Filter -->
                <div class="pt-4 border-t border-gray-100">
                    <button onclick="toggleFilter('priceFilter', this)" 
                        class="w-full flex justify-between items-center text-xs font-black uppercase tracking-widest text-gray-400 mb-4">
                        Price Range
                        <i data-feather="chevron-down" class="w-4 h-4 arrow transition-transform duration-300 {{ request()->filled('price') ? 'rotate-180' : '' }}"></i>
                    </button>
                    <div id="priceFilter" class="{{ request()->filled('price') ? '' : 'hidden' }} space-y-3">
                        @php
                            $priceRanges = [
                                '0-500' => 'Under Rs. 500',
                                '500-1000' => 'Rs. 500 - 1000',
                                '1000-2000' => 'Rs. 1000 - 2000',
                                '2000-5000' => 'Rs. 2000 - 5000',
                                '5000-100000' => 'Above Rs. 5000'
                            ];
                        @endphp
                        @foreach($priceRanges as $value => $label)
                        <a href="{{ route('site.collection', ['price' => $value] + request()->except('price')) }}" 
                           class="flex items-center gap-3 group">
                            <div class="w-4 h-4 border rounded flex items-center justify-center {{ request('price') == $value ? 'bg-pink-600 border-pink-600' : 'border-gray-300 group-hover:border-pink-600 transition' }}">
                                @if(request('price') == $value)
                                <i data-feather="check" class="w-3 h-3 text-white"></i>
                                @endif
                            </div>
                            <span class="text-sm {{ request('price') == $value ? 'text-pink-600 font-bold' : 'text-gray-600 group-hover:text-pink-600 transition' }}">{{ $label }}</span>
                        </a>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>

        <!-- Products -->
        <div class="flex-1 bg-gray-50 min-h-screen">
            
            <!-- Breadcrumbs / Sort (Optional placeholder) -->
            <div class="p-6 pb-0 flex justify-between items-center">
                <p class="text-sm text-gray-500">
                    Showing <span class="font-bold text-gray-800">{{ $products->count() }}</span> of <span class="font-bold text-gray-800">{{ $products->total() }}</span> products
                </p>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-8">
                    @forelse($products as $product)
                    <div class="bg-white shadow-sm rounded-2xl overflow-hidden group border border-gray-100 hover:shadow-xl transition-all duration-500 flex flex-col h-full">
                        <!-- Image Area -->
                        <div class="relative aspect-[4/5] overflow-hidden">
                            <a href="{{ route('site.single', $product->id) }}" class="block w-full h-full">
                                <img src="{{ $product->main_image ? asset('storage/'.$product->main_image) : 'https://via.placeholder.com/400x500' }}"
                                     class="w-full h-full object-cover transition duration-1000 group-hover:scale-110" />
                                
                                @php
                                    $hoverImg = $product->hover_image;
                                    if(!$hoverImg && !empty($product->gallery_images)){
                                        $gallery = is_array($product->gallery_images) ? $product->gallery_images : json_decode($product->gallery_images,true);
                                        $hoverImg = $gallery[0] ?? null;
                                    }
                                @endphp
                                @if($hoverImg)
                                <img src="{{ asset('storage/'.$hoverImg) }}"
                                     class="absolute top-0 left-0 w-full h-full object-cover opacity-0 group-hover:opacity-100 transition-opacity duration-1000" />
                                @endif

                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/5 transition duration-500"></div>
                            </a>

                            <!-- Action Buttons - Wishlist -->
                            <div class="absolute top-4 right-4 flex flex-col gap-2 translate-x-12 group-hover:translate-x-0 transition duration-500 z-10">
                                <button type="button" 
                                    class="wishlist-btn w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-lg text-gray-400 hover:text-red-500 transition-colors"
                                    data-id="{{ $product->id }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Action Buttons - Add to Cart -->
                            <div class="absolute bottom-6 left-1/2 -translate-x-1/2 translate-y-20 group-hover:translate-y-0 transition duration-500 opacity-0 group-hover:opacity-100 w-full px-6 z-10">
                                <a href="{{ route('cart.add', $product->id) }}" class="block w-full bg-black text-white text-center font-black py-3 rounded-xl shadow-2xl hover:bg-pink-600 transition-all duration-300 text-xs tracking-widest">
                                    ADD TO CART
                                </a>
                            </div>
                        </div>

                        <!-- Content Area -->
                        <div class="p-5 flex-1 flex flex-col">
                            <a href="{{ route('site.single', $product->id) }}">
                                <h3 class="text-sm font-bold text-gray-800 line-clamp-1 mb-2 group-hover:text-pink-600 transition-colors">{{ $product->name }}</h3>
                            </a>
                            <div class="mt-auto flex items-center gap-3">
                                @if($product->discount_price)
                                    <span class="text-lg font-black text-pink-600">Rs. {{ number_format($product->discount_price) }}</span>
                                    <span class="text-sm text-gray-400 line-through font-medium">Rs. {{ number_format($product->price) }}</span>
                                @else
                                    <span class="text-lg font-black text-gray-900">Rs. {{ number_format($product->price) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full py-32 text-center">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i data-feather="search" class="w-10 h-10 text-gray-300"></i>
                        </div>
                        <h3 class="text-2xl font-black text-gray-800 mb-2">No products found</h3>
                        <p class="text-gray-500 max-w-xs mx-auto">We couldn't find any products matching your current filters.</p>
                        <a href="{{ route('site.collection') }}" class="inline-block mt-8 bg-pink-600 text-white font-bold px-8 py-3 rounded-full shadow-lg hover:bg-pink-700 transition">
                            Clear all filters
                        </a>
                    </div>
                    @endforelse
                </div>

                <div class="mt-16">
                    {{ $products->links() }}
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function toggleFilter(id, btn) {
    const el = document.getElementById(id);
    const arrow = btn.querySelector('.arrow');
    el.classList.toggle('hidden');
    arrow.classList.toggle('rotate-180');
}

$(document).ready(function() {
    $(document).on("click",".wishlist-btn",function(e){
        e.preventDefault();
        let productId=$(this).data("id");

        @auth
            $.ajax({
                url:"/account/wishlist/add/"+productId,
                type:"POST",
                data:{ _token:"{{ csrf_token() }}" },
                success:function(res){
                    if(res.count){
                        $("#wishlist-count").text(res.count).removeClass('hidden');
                    }
                }
            });
        @else
            window.location.href="{{ route('login') }}";
        @endauth
    });
});
</script>

@endsection