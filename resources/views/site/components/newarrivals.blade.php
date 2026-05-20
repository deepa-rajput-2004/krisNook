<!-- Owl CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"/>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Owl JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<style>
.kksection{
    background-image:url("{{ asset('assets/background.jpeg') }}");
    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
}
</style>
<div class="text-center mb-12">
        <h2 class="text-4xl md:text-6xl font-bold tracking-tight mb-2" style="font-family: 'Playfair Display', serif; color: #1a202c;">
            KrisNook Special Collections
        </h2>
        <p class="font-archivo text-gray-600 text-lg md:text-xl max-w-2xl mx-auto">
            Discover our latest handcrafted poshaks and divine accessories.
        </p>
    </div>

<div class="kksection">
    
<section class="max-w-7xl mx-auto px-6 py-12 md:py-20">


<div class="grid grid-cols-1 md:grid-cols-[35%_65%] lg:grid-cols-[40%_60%] gap-8 items-center">
    
    <!-- Left space for background deity image on desktop -->
    <div class="hidden md:block">
        
    </div>

    <div class="relative px-4 md:px-12">
        <!-- Carousel -->
        <div id="new-arrivals-carousel" class="owl-carousel py-4">
            @foreach($products ?? [] as $product)
            <div class="item">
                <a href="{{ route('site.single',$product->id) }}" class="block w-full">
                    <div class="bg-white rounded-xl shadow-sm p-4">
                        <div class="relative overflow-hidden group rounded-lg">
                            @if($product->discount_price)
                            <span class="absolute top-3 left-3 bg-yellow-200 text-xs px-2 py-1 rounded z-10">
                                Sale
                            </span>
                            @endif

                            <!-- Wishlist -->
                            <button data-id="{{ $product->id }}"
                                class="wishlist-btn absolute top-3 right-3 bg-white p-2 rounded-full shadow
                                opacity-0 group-hover:opacity-100 transition duration-300 z-20">
                                ❤️
                            </button>

                            <!-- Main Image -->
                            <img
                                src="{{ $product->main_image ? asset('storage/'.$product->main_image) : 'https://via.placeholder.com/360x450' }}"
                                class="w-full aspect-[4/5] object-cover block group-hover:opacity-0 transition duration-300"
                            />

                            @php
                                $hoverImg = $product->hover_image;
                                if(!$hoverImg && !empty($product->gallery_images)){
                                    $gallery = is_array($product->gallery_images)
                                        ? $product->gallery_images
                                        : json_decode($product->gallery_images,true);
                                    $hoverImg = $gallery[0] ?? null;
                                }
                            @endphp

                            @if($hoverImg)
                            <img
                                src="{{ asset('storage/'.$hoverImg) }}"
                                class="absolute top-0 left-0 w-full aspect-[4/5] object-cover opacity-0 group-hover:opacity-100 transition duration-300"
                            />
                            @endif

                            <!-- Add to cart -->
                            <a href="{{ route('cart.add', $product->id) }}"
                                class="absolute left-1/2 bottom-2 -translate-x-1/2 translate-y-20
                                bg-white text-black font-semibold px-6 py-2 rounded-full w-48 flex justify-center shadow
                                transition-all duration-500 group-hover:translate-y-0 hover:bg-yellow-500 hover:text-white">
                                Add to Cart
                            </a>
                        </div>

                        <h3 class="mt-4 text-sm font-medium text-gray-800">
                            {{ $product->name }}
                        </h3>

                        <div class="flex items-center gap-2 mt-2">
                            @if($product->discount_price)
                                <span class="text-green-600 font-semibold">
                                    ₹{{ number_format($product->discount_price,2) }}
                                </span>
                                <span class="text-gray-400 line-through text-sm">
                                    ₹{{ number_format($product->price,2) }}
                                </span>
                            @else
                                <span class="text-green-600 font-semibold">
                                    ₹{{ number_format($product->price,2) }}
                                </span>
                            @endif
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

        <!-- Navigation Buttons -->
        <div class="flex justify-center gap-6 mt-8 md:block md:mt-0">
            <button id="newArrivalsPrev"
                class="bg-white w-12 h-12 rounded-full shadow-xl flex items-center justify-center hover:bg-yellow-500 hover:text-white transition-all border border-gray-100 group md:absolute md:left-0 md:top-1/2 md:-translate-y-1/2 md:z-10">
                <i data-feather="chevron-left" class="w-6 h-6 text-gray-800 group-hover:text-white"></i>
            </button>

            <button id="newArrivalsNext"
                class="bg-white w-12 h-12 rounded-full shadow-xl flex items-center justify-center hover:bg-yellow-500 hover:text-white transition-all border border-gray-100 group md:absolute md:right-0 md:top-1/2 md:-translate-y-1/2 md:z-10">
                <i data-feather="chevron-right" class="w-6 h-6 text-gray-800 group-hover:text-white"></i>
            </button>
        </div>
    </div>
</div>

</section>
</div>

<script>
$(document).ready(function(){

    var newArrivalsOwl = $("#new-arrivals-carousel");

    newArrivalsOwl.owlCarousel({
        loop: true,
        margin: 20,
        nav: false,
        dots: false,
        autoplay: true,
        autoplayTimeout: 4000,
        autoplayHoverPause: true,
        smartSpeed: 800,
        responsive:{
            0:{
                items: 1
            },
            640:{
                items: 2
            },
            1024:{
                items: 2
            },
            1280:{
                items: 2
            }
        }
    });

    // Custom Navigation
    $("#newArrivalsNext").click(function(){
        newArrivalsOwl.trigger("next.owl.carousel");
    });

    $("#newArrivalsPrev").click(function(){
        newArrivalsOwl.trigger("prev.owl.carousel");
    });

    // Wishlist Button
    $(document).on("click",".wishlist-btn",function(e){
        e.preventDefault();
        let productId = $(this).data("id");

        @auth
            $.ajax({
                url: "/account/wishlist/add/" + productId,
                type: "POST",
                data: { _token: "{{ csrf_token() }}" },
                success: function(res){
                    if(res.count){
                        $("#wishlist-count")
                            .text(res.count)
                            .removeClass('hidden');
                    }
                }
            });
        @else
            window.location.href = "{{ route('login') }}";
        @endauth
    });

});
</script>