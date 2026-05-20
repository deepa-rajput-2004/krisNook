<!-- Owl Carousel CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"/>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<div class="bg-[#f6f1ed] py-20 relative">
    <div class="max-w-8xl mx-auto px-3 relative">

        <!-- Heading -->
        <h2 class="text-3xl md:text-5xl font-bold text-center tracking-wide"
            style="font-family: 'Playfair Display', serif;">
            Divine Collection for Your Beloved Deities
        </h2>

        <p class="text-center text-gray-600 text-lg mt-4 mb-12 max-w-4xl mx-auto leading-relaxed"
           style="font-family: 'Poppins', sans-serif;">
            Every category offers charming clothes and sacred items for your beloved deities, designed to celebrate faith and tradition.
        </p>

        <!-- Owl Carousel Slider -->
        <div class="relative px-4 md:px-12">
            <div id="unique-category-carousel" class="owl-carousel owl-theme">
                @foreach($categories as $category)
                <div class="category-item text-center group">
                    <div class="w-64 h-64 rounded-full border-4 border-yellow-500 
                                overflow-hidden mx-auto shadow-md 
                                group-hover:shadow-2xl transition duration-300">
                        <img src="{{$category->image ? asset('/'.$category->image) : 'https://via.placeholder.com/300'}}" 
                             alt="{{ $category->name }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    </div>
                    <p class="mt-6 text-lg font-medium">{{ $category->name }}</p>
                </div>
                @endforeach
            </div>

            <!-- Navigation Buttons -->
            <div class="flex justify-center gap-6 mt-8 md:block md:mt-0">
                <button id="catPrev"
                    class="bg-white w-12 h-12 rounded-full shadow-xl flex items-center justify-center hover:bg-yellow-500 hover:text-white transition-all border border-gray-100 group md:absolute md:left-0 md:top-1/2 md:-translate-y-1/2 md:z-10">
                    <i data-feather="chevron-left" class="w-6 h-6 text-gray-800 group-hover:text-white"></i>
                </button>

                <button id="catNext"
                    class="bg-white w-12 h-12 rounded-full shadow-xl flex items-center justify-center hover:bg-yellow-500 hover:text-white transition-all border border-gray-100 group md:absolute md:right-0 md:top-1/2 md:-translate-y-1/2 md:z-10">
                    <i data-feather="chevron-right" class="w-6 h-6 text-gray-800 group-hover:text-white"></i>
                </button>
            </div>
        </div>

    </div>
</div>

<!-- Owl Carousel JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<script>
$(document).ready(function(){
    var catOwl = $('#unique-category-carousel').owlCarousel({
        loop: true,                
        margin: 30,                
        nav: false,                 
        dots: false,               
        responsive:{
            0:{ items:1 },
            640:{ items:2 },
            1024:{ items:3 },
            1280:{ items:4 }
        }
    });

    $('#catNext').click(function(){
        catOwl.trigger('next.owl.carousel');
    });

    $('#catPrev').click(function(){
        catOwl.trigger('prev.owl.carousel');
    });
});
</script>

<style>
/* Custom hover for items */
#unique-category-carousel .category-item img {
    transition: transform 0.5s;
}
</style>