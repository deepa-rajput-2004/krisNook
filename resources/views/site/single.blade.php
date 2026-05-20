@extends('layouts.app')
@section('content')

<div class="max-w-7xl mx-auto px-6 py-6">
    <!-- Breadcrumbs -->
    <nav class="flex mb-8 text-sm font-medium text-gray-500" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-2">
            <li>
                <a href="{{ route('home') }}" class="hover:text-black transition-colors">Home</a>
            </li>
            @if($product->category)
                <li class="flex items-center space-x-2">
                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                    <a href="{{ route('site.collection', ['category' => $product->category_id]) }}" class="hover:text-black transition-colors">{{ $product->category->name }}</a>
                </li>
            @endif
            <li class="flex items-center space-x-2 text-black font-semibold truncate max-w-[200px] md:max-w-full">
                <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                </svg>
                <span>{{ $product->name }}</span>
            </li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-start">

        <!-- LEFT: Product Images -->
        <div class="space-y-6">
            <div class="p-6 flex justify-center relative bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                <img id="mainImage" src="{{ $product->main_image ? asset('storage/'.$product->main_image) : 'https://via.placeholder.com/1100x650' }}" class="w-full max-w-5xl h-[550px] object-contain transition duration-500 hover:scale-105" />
                
                <button type="button" class="wishlist-btn absolute top-6 right-6 bg-white/80 backdrop-blur-sm p-3 rounded-full shadow-sm hover:bg-red-50 hover:text-red-500 transition-all duration-300" data-id="{{ $product->id }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                </button>
            </div>

            <!-- Thumbnail Gallery -->
            @php
                $gallery = $product->gallery_images;
                if(!is_array($gallery)) $gallery = json_decode($gallery, true) ?? [];
                
                // Prepend main image to gallery if not already there or just for display
                $allImages = array_filter(array_unique(array_merge([$product->main_image, $product->hover_image], $gallery)));
            @endphp

            @if(count($allImages) > 1)
                <div class="flex gap-4 overflow-x-auto py-2 scrollbar-hide">
                    @foreach($allImages as $img)
                        <div class="flex-shrink-0 w-24 h-24 rounded-2xl border-2 border-transparent hover:border-black transition-all duration-200 cursor-pointer overflow-hidden bg-white shadow-sm" onclick="changeImage(this)">
                            <img src="{{ asset('storage/'.$img) }}" class="w-full h-full object-cover" alt="Gallery thumbnail">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- RIGHT: Product Details -->
        <div class="space-y-8">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs tracking-widest uppercase text-gray-500 font-bold">OM POSHAK</p>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        In Stock
                    </span>
                </div>
                <h1 class="text-4xl md:text-5xl font-black tracking-tight text-gray-900 mb-4" style="font-family: 'Playfair Display', serif;">{{ $product->name }}</h1>

                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-3">
                        @if($product->discount_price)
                            <span id="productPriceOld" class="text-gray-400 line-through text-xl">Rs. {{ number_format($product->price, 2) }}</span>
                            <span id="productPriceNew" class="text-3xl font-black text-pink-600">Rs. {{ number_format($product->discount_price, 2) }}</span>
                        @else
                            <span id="productPriceNew" class="text-3xl font-black text-gray-900">Rs. {{ number_format($product->price, 2) }}</span>
                        @endif
                    </div>
                    
                    @if($avgRating > 0)
                    <div class="flex items-center gap-2 pl-6 border-l border-gray-200">
                        <div class="flex text-yellow-400">
                            @for($i=1; $i<=5; $i++)
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <span class="text-sm font-bold text-gray-500">({{ count($reviews) }} Reviews)</span>
                    </div>
                    @endif
                </div>
            </div>

            @if($product->short_description)
            <div class="text-gray-600 font-archivo text-lg leading-relaxed border-l-4 border-pink-100 pl-6 py-2">
                {{ $product->short_description }}
            </div>
            @endif


            <!-- Quantity -->
            <form action="{{ route('cart.add', $product->id) }}" method="GET" id="addToCartForm" class="space-y-8">

            @if($sizes->isNotEmpty())
            <div>
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-sm font-black uppercase tracking-widest text-gray-900">Select Size</h3>
                    <button type="button" class="text-xs font-bold text-pink-600 hover:underline">Size Guide</button>
                </div>

                <div class="flex flex-wrap gap-3">
                    @foreach($sizes as $index => $size)
                        <label class="cursor-pointer">
                            <input type="radio" name="size" value="{{ $size->name }}" 
                                   data-price="{{ $size->pivot->price }}"
                                   class="hidden peer size-radio" 
                                   {{ $index === 0 ? 'checked' : '' }}>

                            <div class="px-6 py-3 rounded-2xl border-2 border-gray-100 
                                        text-sm font-bold text-gray-600 
                                        peer-checked:bg-black 
                                        peer-checked:text-white 
                                        peer-checked:border-black 
                                        hover:border-gray-300
                                        transition-all duration-300">
                                {{ $size->name }} @if($size->pivot->price) <span class="ml-1 opacity-60">₹{{ number_format($size->pivot->price, 0) }}</span> @endif
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>
            @endif

                <div>
                    <p class="text-sm font-black uppercase tracking-widest text-gray-900 mb-4">Quantity</p>
                    <div class="flex items-center bg-gray-50 rounded-2xl p-1 w-fit border border-gray-100">
                        <button type="button" onclick="changeQty(-1)" class="w-12 h-12 flex items-center justify-center text-xl font-bold hover:bg-white rounded-xl transition-colors">−</button>
                        <input id="quantity" name="quantity" type="text" value="1" class="w-16 text-center bg-transparent border-none font-black text-lg focus:ring-0" readonly />
                        <button type="button" onclick="changeQty(1)" class="w-12 h-12 flex items-center justify-center text-xl font-bold hover:bg-white rounded-xl transition-colors">+</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <button type="submit" name="action" value="add_to_cart" class="group flex items-center justify-center gap-3 bg-black text-white py-5 rounded-2xl hover:bg-gray-900 transition-all duration-300 shadow-xl shadow-gray-200">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h18a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        <span class="font-black tracking-widest text-sm uppercase">Add To Bag</span>
                    </button>
                    <button type="submit" name="buy_now" value="1" class="flex items-center justify-center bg-pink-600 text-white py-5 rounded-2xl hover:bg-pink-700 transition-all duration-300 shadow-xl shadow-pink-100 font-black tracking-widest text-sm uppercase">
                        Buy it now
                    </button>
                </div>
            </form>

            <!-- Social Share & Trust -->
            <div class="pt-8 space-y-8">
                <div class="flex items-center gap-6">
                    <span class="text-xs font-black text-gray-400 uppercase tracking-widest">Share:</span>
                    <div class="flex gap-4">
                        @php
                            $shareUrl = urlencode(url()->current());
                            $shareTitle = urlencode($product->name);
                        @endphp
                        {{-- Facebook Share --}}
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" class="text-gray-400 hover:text-blue-600 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 3.87 10.99 9.375 12.658v-8.95h-3.254v-3.708h3.254V11.35c0-3.211 1.912-4.987 4.841-4.987 1.403 0 2.87.25 2.87.25v3.156h-1.617c-1.592 0-2.089.989-2.089 2.002v2.405h3.558l-.569 3.708h-2.989v8.95c5.505-1.667 9.375-6.668 9.375-12.658Z"/></svg>
                        </a>
                        {{-- Instagram (Usually just a link to profile as web sharing is limited) --}}
                        <a href="https://www.instagram.com/" target="_blank" class="text-gray-400 hover:text-pink-600 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.015 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.984 8.74 24 12 24s3.667-.015 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.015-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.405.562.218.96.478 1.381.897.422.419.682.817.899 1.381.156.422.351 1.056.406 2.227.059 1.265.07 1.647.07 4.85s-.011 3.585-.07 4.85c-.055 1.17-.25 1.805-.406 2.227-.218.562-.478.96-.899 1.381-.419.422-.817.682-1.381.899-.422.156-1.056.351-2.227.406-1.265.059-1.647.07-4.85.07s-3.585-.011-4.85-.07c-1.17-.055-1.805-.25-2.227-.406-.562-.218-.96-.478-1.381-.899-.422-.419-.682-.817-.899-1.381-.156-.422-.351-1.056-.406-2.227-.059-1.265-.07-1.647-.07-4.85s.011-3.585.07-4.85c.055-1.17.25-1.805.406-2.227.218-.562.478-.96.899-1.381.419-.422.817-.682 1.381-.899.422-.156 1.056-.351 2.227-.406 1.265-.059 1.647-.07 4.85-.07zM12 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/></svg>
                        </a>
                        {{-- WhatsApp Share --}}
                        <a href="https://api.whatsapp.com/send?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" class="text-gray-400 hover:text-green-500 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.328-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.131.57-.074 1.758-.706 2.006-1.388.248-.683.248-1.265.173-1.388-.075-.124-.272-.198-.57-.347m-4.821 8.39c-1.784 0-3.53-.48-5.056-1.388l-.362-.214-3.756.985.998-3.662-.235-.375a10.29 10.29 0 0 1-1.576-5.422c0-5.683 4.623-10.306 10.311-10.306 2.756 0 5.347 1.073 7.295 3.022a10.23 10.23 0 0 1 3.02 7.29c0 5.684-4.625 10.306-10.31 10.306m8.815-19.126A12.15 12.15 0 0 0 12.651 0C5.674 0 0 5.674 0 12.65c0 2.229.58 4.405 1.684 6.326L0 24l6.505-1.706a12.6 12.6 0 0 0 6.146 1.603h.005c6.977 0 12.654-5.674 12.654-12.65a12.15 12.15 0 0 0-3.536-8.813Z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Trust Badges -->
                <div class="grid grid-cols-3 gap-4 border-t border-b border-gray-100 py-8 bg-gray-50/50 rounded-3xl px-4">
                    <div class="text-center space-y-3">
                        <div class="w-12 h-12 bg-white rounded-2xl shadow-sm flex items-center justify-center mx-auto text-pink-600">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                        </div>
                        <p class="text-[11px] font-black uppercase tracking-widest text-gray-900 leading-tight">COD Available</p>
                    </div>

                    <div class="text-center space-y-3">
                        <div class="w-12 h-12 bg-white rounded-2xl shadow-sm flex items-center justify-center mx-auto text-pink-600">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m7 15 5 5 5-5"></path><path d="m7 9 5-5 5 5"></path></svg>
                        </div>
                        <p class="text-[11px] font-black uppercase tracking-widest text-gray-900 leading-tight">Easy Returns</p>
                    </div>

                    <div class="text-center space-y-3">
                        <div class="w-12 h-12 bg-white rounded-2xl shadow-sm flex items-center justify-center mx-auto text-pink-600">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                        </div>
                        <p class="text-[11px] font-black uppercase tracking-widest text-gray-900 leading-tight">Mathura Made</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PRODUCT DESCRIPTION & SHIPPING -->
    <div class="mt-24">
        <div class="flex items-center justify-center gap-12 mb-12">
            <button onclick="switchTab('description')" id="descTab" class="text-2xl font-black uppercase tracking-[0.2em] text-gray-900 border-b-4 border-pink-600 pb-4 transition-all duration-300">Description</button>
            <button onclick="switchTab('shipping')" id="shipTab" class="text-2xl font-black uppercase tracking-[0.2em] text-gray-300 border-b-4 border-transparent pb-4 transition-all duration-300">Shipping Info</button>
        </div>
        
        <div class="max-w-4xl mx-auto">
            <!-- Description Content -->
            <div id="descriptionContent" class="bg-white p-12 rounded-[3rem] border border-gray-100 shadow-sm transition-all duration-500">
                <div class="text-gray-700 text-xl leading-relaxed font-archivo">
                    {!! nl2br(e($product->description)) !!}
                </div>
            </div>

            <!-- Shipping Content (Hidden by default) -->
            <div id="shippingContent" class="hidden bg-white p-12 rounded-[3rem] border border-gray-100 shadow-sm transition-all duration-500">
                <div class="space-y-6 text-gray-700 font-archivo">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-pink-50 rounded-full flex items-center justify-center flex-shrink-0 text-pink-600">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </div>
                        <div>
                            <h4 class="font-black text-lg text-gray-900">Standard Delivery</h4>
                            <p class="text-gray-500">3-5 business days within India.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-pink-50 rounded-full flex items-center justify-center flex-shrink-0 text-pink-600">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-black text-lg text-gray-900">Secure Packaging</h4>
                            <p class="text-gray-500">All items are double-checked and safely packed.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- ================= REVIEW SECTION ================= --}}
<div class="max-w-7xl mx-auto px-6 py-12 border-t mt-16">

    <h2 class="text-2xl font-bold mb-8">Customer Reviews</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">

        {{-- LEFT: Rating Summary --}}
        <div>
            <h3 class="text-xl font-semibold mb-4">
                {{ number_format($avgRating,1) }} out of 5
            </h3>

            @for($i = 5; $i >= 1; $i--)
                <div class="flex items-center gap-3 mb-2">
                    <span class="w-12 text-sm">{{ $i }}★</span>

                    <div class="w-full bg-gray-200 h-2 rounded">
                        <div class="bg-yellow-500 h-2 rounded"
                             style="width: {{ $ratingPercent[$i] ?? 0 }}%">
                        </div>
                    </div>

                    <span class="text-xs text-gray-500">
                        {{ round($ratingPercent[$i] ?? 0) }}%
                    </span>
                </div>
            @endfor
        </div>

        {{-- RIGHT: Write Review --}}
        <div class="border rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4">Write a Review</h3>

            @auth
                @if($canReview)
                    @if($hasReviewed)
                        <div class="p-4 bg-blue-50 text-blue-700 rounded-xl text-sm font-medium">
                            You have already reviewed this product for all your orders.
                        </div>
                    @else
                        <form action="{{ route('reviews.store') }}" method="POST" class="mt-4">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            {{-- STAR RATING --}}
                            <div class="flex gap-2 mb-4" id="starRating">
                                @for($i=1;$i<=5;$i++)
                                    <span class="star text-2xl cursor-pointer text-gray-300" data-value="{{ $i }}">★</span>
                                @endfor
                            </div>

                            <input type="hidden" name="rating" id="ratingInput">

                            {{-- COMMENT --}}
                            <textarea name="comment"
                                class="w-full border p-2 mb-4 rounded"
                                rows="3"
                                placeholder="Write your review..."></textarea>

                            <button type="submit"
                                class="bg-black text-white px-5 py-2 rounded hover:opacity-90">
                                Submit Review
                            </button>
                        </form>
                    @endif
                @else
                    <div class="p-4 bg-red-50 text-red-700 rounded-xl text-sm font-medium border border-red-100">
                        Please purchase this product before writing a review.
                    </div>
                @endif
            @else
                <div class="p-4 bg-gray-50 text-gray-600 rounded-xl text-sm font-medium border border-gray-100">
                    Please <a href="{{ route('login') }}" class="text-pink-600 font-bold hover:underline">login</a> to write a review.
                </div>
            @endauth
        </div>
    </div>

    {{-- REVIEWS LIST --}}
    <div class="mt-12 space-y-6">
        @forelse($reviews as $review)
            <div class="border-b pb-4">
                <div class="flex items-center gap-2">
                    <span class="font-semibold">{{ $review->user->name }}</span>

                    <span class="text-yellow-500">
                        {{ str_repeat('★', $review->rating) }}
                    </span>
                </div>

                <p class="text-xs text-gray-500">
                    {{ $review->created_at->format('d M Y') }}
                </p>

                <p class="mt-2 text-gray-700">
                    {{ $review->comment }}
                </p>
            </div>
        @empty
            <p class="text-gray-500">No reviews yet.</p>
        @endforelse
    </div>

</div>
{{-- ================= END REVIEW SECTION ================= --}}

    {{-- summer Section --}}
@include('site.components.summer')

</div>


<script>
function changeImage(el){
    const mainImg = document.getElementById('mainImage');
    const newSrc = el.querySelector('img').src;
    
    // Fade out
    mainImg.style.opacity = '0';
    
    setTimeout(() => {
        mainImg.src = newSrc;
        mainImg.style.opacity = '1';
    }, 200);

    // Update active thumbnail border
    document.querySelectorAll('.scrollbar-hide div').forEach(div => {
        div.classList.remove('border-black');
        div.classList.add('border-transparent');
    });
    el.classList.add('border-black');
    el.classList.remove('border-transparent');
}

function switchTab(tab) {
    const descTab = document.getElementById('descTab');
    const shipTab = document.getElementById('shipTab');
    const descContent = document.getElementById('descriptionContent');
    const shipContent = document.getElementById('shippingContent');

    if (tab === 'description') {
        descTab.classList.add('text-gray-900', 'border-pink-600');
        descTab.classList.remove('text-gray-300', 'border-transparent');
        shipTab.classList.add('text-gray-300', 'border-transparent');
        shipTab.classList.remove('text-gray-900', 'border-pink-600');
        
        descContent.classList.remove('hidden');
        shipContent.classList.add('hidden');
    } else {
        shipTab.classList.add('text-gray-900', 'border-pink-600');
        shipTab.classList.remove('text-gray-300', 'border-transparent');
        descTab.classList.add('text-gray-300', 'border-transparent');
        descTab.classList.remove('text-gray-900', 'border-pink-600');
        
        shipContent.classList.remove('hidden');
        descContent.classList.add('hidden');
    }
}

function changeQty(amount){
    let input = document.getElementById('quantity');
    let value = parseInt(input.value) + amount;
    if(value < 1) value = 1;
    input.value = value;
}

$(document).ready(function() {
    // Initial price check for pre-selected size
    const initialPrice = $('.size-radio:checked').data('price');
    if (initialPrice) {
        $('#productPriceNew').text('Rs. ' + parseFloat(initialPrice).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
        $('#productPriceOld').addClass('hidden');
    }

    // Size-based price update
    $('.size-radio').on('change', function() {
        const price = $(this).data('price');
        if (price) {
            $('#productPriceNew').text('Rs. ' + parseFloat(price).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
            $('#productPriceOld').addClass('hidden'); // Hide old price if size price is selected
        } else {
            // Restore default product price if size has no specific price
            @if($product->discount_price)
                $('#productPriceOld').text('Rs. {{ number_format($product->price, 2) }}').removeClass('hidden');
                $('#productPriceNew').text('Rs. {{ number_format($product->discount_price, 2) }}');
            @else
                $('#productPriceNew').text('Rs. {{ number_format($product->price, 2) }}');
            @endif
        }
    });

    $(document).on("click", ".wishlist-btn", function(e) {
        e.preventDefault();
        let productId = $(this).data("id");

        @auth
            $.ajax({
                url: "/account/wishlist/add/" + productId,
                type: "POST",
                data: { _token: "{{ csrf_token() }}" },
                success: function(res) {
                    if (res.count) {
                        $("#wishlist-count").text(res.count).removeClass('hidden');
                    }
                    alert('Product added to wishlist!');
                },
                error: function(err) {
                    alert('Error adding product to wishlist.');
                }
            });
        @else
            window.location.href = "{{ route('login') }}";
        @endauth
    });
});

document.querySelectorAll('.star').forEach(star => {
    star.addEventListener('click', function () {

        let value = this.getAttribute('data-value');
        document.getElementById('ratingInput').value = value;

        let stars = document.querySelectorAll('.star');

        stars.forEach(s => {
            s.classList.remove('text-yellow-500');
            s.classList.add('text-gray-300');
        });

        for (let i = 0; i < value; i++) {
            stars[i].classList.remove('text-gray-300');
            stars[i].classList.add('text-yellow-500');
        }
    });
});
</script>

@endsection