{{-- Hero Section --}}
<div id="hero" class="relative w-full h-[300px] sm:h-[450px] md:h-[620px] overflow-hidden">

    <div id="hero-slider" class="relative w-full h-full">

        <!-- Slide 1 -->
        <div class="hero-slide absolute inset-0 opacity-100 transition-opacity duration-1000">
            <img src="{{ asset('assets/holi.png') }}"
                 class="w-full h-full object-cover">
        </div>

        <!-- Slide 2 -->
        <div class="hero-slide absolute inset-0 opacity-0 transition-opacity duration-1000">
            <img src="{{ asset('assets/offeer.jpg') }}"
                 class="w-full h-full object-cover">
        </div>

    </div>

</div>


<script>
document.addEventListener("DOMContentLoaded", function () {

    const slides = document.querySelectorAll(".hero-slide");
    let current = 0;

    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.remove("opacity-100");
            slide.classList.add("opacity-0");

            if (i === index) {
                slide.classList.remove("opacity-0");
                slide.classList.add("opacity-100");
            }
        });
    }

    // Auto slide every 3 seconds
    setInterval(function () {
        current = (current + 1) % slides.length;
        showSlide(current);
    }, 3000);

});
</script>