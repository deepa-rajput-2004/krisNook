<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"
/>


<section id="kurta-sets-section" class="py-10">
    <h2
        class="text-3xl md:text-5xl font-bold text-center tracking-wide"
        style="font-family: 'Playfair Display', serif"
    >
        Our Most Loved 
    </h2>

    <p class="font-archivo text-center text-gray-600 mt-2 text-[19px]">
        Beautifully crafted essentials to adorn your beloved Ladoo Gopal Ji with love and devotion.
    </p>

    <div class="max-w-8xl mx-auto relative px-4 md:px-12">
        <div id="kurta-carousel" class="owl-carousel owl-theme py-9">
            @foreach($products ?? [] as $product)
            
                <div class="kurta-item bg-white shadow rounded-2xl relative overflow-hidden group mb-4">
                    <a href="{{ route('site.single', $product->id) }}">
                    <div class="image-wrapper relative overflow-hidden">
                        <!-- Main Image -->
                        <img
                            src="{{ $product->main_image ? asset('storage/'.$product->main_image) : 'https://via.placeholder.com/360x450' }}"
                            class="main-img w-full h-[360px] object-cover rounded-t-lg transition-all duration-400"
                        />

                        <!-- Hover Image -->
                        @php
                            $hoverImg = $product->hover_image;
                            if(!$hoverImg && !empty($product->gallery_images)){
                                $gallery = is_array($product->gallery_images) ? $product->gallery_images : json_decode($product->gallery_images,true);
                                $hoverImg = $gallery[0] ?? null;
                            }
                        @endphp
                        @if($hoverImg)
                            <img
                                src="{{ asset('storage/'.$hoverImg) }}"
                                class="hover-img w-full h-[360px] object-cover rounded-t-lg absolute top-0 left-0 opacity-0 transition-all duration-400"
                            />
                        @endif

                        <!-- Wishlist Button -->
                        <button type="button" 
                            class="wishlist-btn absolute top-3 right-3 bg-white p-2 rounded-full shadow hover:bg-yellow-500 hover:text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20 flex items-center justify-center"
                            data-id="{{ $product->id }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                            </svg>
                        </button>

                        <!-- Add to Cart Button -->
                        <a href="{{ route('cart.add', $product->id) }}"
                            class="absolute left-1/2 bottom-4 transform -translate-x-1/2 translate-y-20 bg-white text-black font-semibold py-2 px-6 rounded-full w-48 flex items-center justify-center gap-2 transition-all duration-500 ease-in-out group-hover:translate-y-0 hover:bg-yellow-500 hover:text-white z-20"
                        >
                            Add to Cart
                        </a>
                    </div>

                    <!-- Product Info -->
                    <div class="text-center py-4 bg-gray-100">
                        <h3 class="font-archivo text-[18px]">{{ $product->name }}</h3>
                        <p class="font-archivo mt-2 text-[18px]">
                            @if($product->discount_price)
                                <span class="line-through text-gray-500">
                                    Rs. {{ number_format($product->price,2) }}
                                </span>
                                <span> Rs. {{ number_format($product->discount_price,2) }}</span>
                            @else
                                <span> Rs. {{ number_format($product->price,2) }}</span>
                            @endif
                        </p>
                    </div>
                </a>
                </div>
            
            @endforeach
        </div>

        <!-- Navigation Buttons -->
        <div class="flex justify-center gap-6 mt-8 md:block md:mt-0">
            <button id="summerPrev"
                class="bg-white w-12 h-12 rounded-full shadow-xl flex items-center justify-center hover:bg-yellow-500 hover:text-white transition-all border border-gray-100 group md:absolute md:left-0 md:top-1/2 md:-translate-y-1/2 md:z-10">
                <i data-feather="chevron-left" class="w-6 h-6 text-gray-800 group-hover:text-white"></i>
            </button>

            <button id="summerNext"
                class="bg-white w-12 h-12 rounded-full shadow-xl flex items-center justify-center hover:bg-yellow-500 hover:text-white transition-all border border-gray-100 group md:absolute md:right-0 md:top-1/2 md:-translate-y-1/2 md:z-10">
                <i data-feather="chevron-right" class="w-6 h-6 text-gray-800 group-hover:text-white"></i>
            </button>
        </div>
    </div>
</section>

<style>
.kurta-item img {
    transition: all 0.4s ease;
}
.kurta-item .hover-img {
    opacity: 0;
}
.kurta-item:hover .main-img {
    opacity: 0;
}
.kurta-item:hover .hover-img {
    opacity: 1;
    transform: scale(1.05);
}
.kurta-item:hover img {
    transform: scale(1.05);
}
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<script>
$(document).ready(function () {
    var kurtaOwl = $("#kurta-carousel").owlCarousel({
        loop: true,
        margin: 20,
        nav: false,
        autoplay: true,
        autoplayTimeout: 2500,
        smartSpeed: 700,
        responsive: {
            0: { items: 1 },
            640: { items: 2 },
            1024: { items: 3 },
            1280: { items: 4 },
        },
    });

    $("#summerNext").click(function(){
        kurtaOwl.trigger("next.owl.carousel");
    });

    $("#summerPrev").click(function(){
        kurtaOwl.trigger("prev.owl.carousel");
    });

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