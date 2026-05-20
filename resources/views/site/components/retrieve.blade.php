<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />

<section id="kurta-sets-section" class="py-10">

    <h2 class="text-3xl md:text-5xl font-bold text-center tracking-wide"
        style="font-family: 'Playfair Display', serif;">
        Our Most Loved Items
    </h2

    <p class="font-archivo text-center text-gray-600 mt-2 text-[19px]">
        Beautifully crafted essentials to adorn your beloved Ladoo Gopal Ji with love and devotion.
    </p>

    <div class="max-w-7xl mx-auto relative">

        <div id="kurta-carousel" class="owl-carousel owl-theme py-9 mb-12">

            @foreach($products ?? [] as $product)

            <a href="{{ route('site.single', $product->id) }}">

                <div class="kurta-item bg-white shadow rounded-lg relative overflow-hidden group ">

                    <div class="image-wrapper relative overflow-hidden">

                        <img src="{{ $product->main_image ? asset('storage/'.$product->main_image) : 'https://via.placeholder.com/360x450' }}"
                            class="main-img w-full h-[360px] object-cover rounded-t-lg transition-all duration-400" />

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
                        <img src="{{ asset('storage/'.$hoverImg) }}"
                            class="hover-img w-full h-[360px] object-cover rounded-t-lg absolute top-0 left-0 opacity-0 transition-all duration-400" />
                        @endif

                        <button
                            class="absolute top-3 right-3 bg-white p-2 rounded-full shadow hover:bg-yellow-500 hover:text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">
                            ❤
                        </button>

                        <button
                            class="absolute left-1/2 bottom-4 transform -translate-x-1/2 translate-y-20 bg-white text-black font-semibold py-2 px-6 rounded-full w-48 flex items-center justify-center gap-2 transition-all duration-500 ease-in-out group-hover:translate-y-0 hover:bg-yellow-500 hover:text-white">
                            Add to Cart
                        </button>

                    </div>

                    <div class="text-center py-4 bg-gray-100 ">

                        <h3 class="font-archivo text-[18px]">
                            {{ $product->name }}
                        </h3>

                        <p class="font-archivo mt-2 text-[18px]">

                            @if($product->discount_price)

                            <span class="line-through text-gray-500">
                                Rs. {{ number_format($product->price,2) }}
                            </span>

                            <span>
                                Rs. {{ number_format($product->discount_price,2) }}
                            </span>

                            @else

                            <span>
                                Rs. {{ number_format($product->price,2) }}
                            </span>

                            @endif

                        </p>

                    </div>

                </div>

            </a>

            @endforeach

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

        $("#kurta-carousel").owlCarousel({

            loop: true,
            margin: 20,
            nav: true,
            autoplay: true,
            autoplayTimeout: 2500,
            smartSpeed: 700,

            responsive: {
                0: { items: 1 },
                640: { items: 2 },
                1024: { items: 3 },
                1280: { items: 4 }
            }

        });

    });

</script>