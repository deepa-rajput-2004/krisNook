<footer class="bg-white text-gray-700 pt-20 pb-10 border-t border-gray-100">

    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">

            <!-- BRAND & LOGO -->
            <div class="space-y-6">
                <a href="{{ route('home') }}" class="inline-block">
                    <img src="{{ asset('assets/logo1.png') }}" alt="Krisnook Logo" class="h-17 w-auto">
                </a>
                <!-- <h2 class="text-2xl font-black text-gray-900 tracking-tight">Krisnook</h2> -->
                <p class="text-sm text-gray-500 leading-relaxed max-w-xs">
                    Your divine destination for handcrafted Laddu Gopal poshaks, jewelry, and spiritual home decor. Bringing traditions to your doorstep with love and devotion.
                </p>
                <div class="flex gap-4 pt-2">
                    <a href="#" class="w-10 h-10 rounded-full bg-white shadow-sm flex items-center justify-center text-gray-400 hover:text-pink-600 hover:shadow-md transition duration-300">
                        <i data-feather="facebook" class="w-5 h-5"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-white shadow-sm flex items-center justify-center text-gray-400 hover:text-pink-600 hover:shadow-md transition duration-300">
                        <i data-feather="instagram" class="w-5 h-5"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-white shadow-sm flex items-center justify-center text-gray-400 hover:text-pink-600 hover:shadow-md transition duration-300">
                        <i data-feather="twitter" class="w-5 h-5"></i>
                    </a>
                </div>
            </div>

            <!-- QUICK LINKS -->
            <div>
                <h3 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-6">Quick Links</h3>
                <ul class="space-y-4 text-sm font-medium">
                    <li><a href="{{ route('home') }}" class="text-gray-600 hover:text-pink-600 transition">Home</a></li>
                    <li><a href="{{ route('site.collection') }}" class="text-gray-600 hover:text-pink-600 transition">Our Collections</a></li>
                    <li><a href="{{ route('account') }}" class="text-gray-600 hover:text-pink-600 transition">My Account</a></li>
                    <li><a href="{{ route('wishlist.index') }}" class="text-gray-600 hover:text-pink-600 transition">My Wishlist</a></li>
                </ul>
            </div>

            <!-- SUPPORT -->
            <div>
                <h3 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-6">Support</h3>
                <ul class="space-y-4 text-sm font-medium">
                    <li><a href="{{ route('shipping') }}" class="text-gray-600 hover:text-pink-600 transition">Shipping & Delivery</a></li>
                    <li><a href="{{ route('returns') }}" class="text-gray-600 hover:text-pink-600 transition">Refund & Returns</a></li>
                    <li><a href="{{ route('privacy') }}" class="text-gray-600 hover:text-pink-600 transition">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}" class="text-gray-600 hover:text-pink-600 transition">Terms & Conditions</a></li>
                </ul>
            </div>

            <!-- CONTACT -->
            <div>
                <h3 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-6">Get In Touch</h3>
                <div class="space-y-4 text-sm">
                    <div class="flex gap-3">
                        <i data-feather="map-pin" class="w-5 h-5 text-pink-600 flex-shrink-0"></i>
                        <p class="text-gray-600">314-315, Sector-48, Gurugram, Haryana - 122018</p>
                    </div>
                    <div class="flex gap-3">
                        <i data-feather="phone" class="w-5 h-5 text-pink-600 flex-shrink-0"></i>
                        <a href="tel:+917290023092" class="text-gray-600 hover:text-pink-600 transition">+91 72900 23092</a>
                    </div>
                    <div class="flex gap-3">
                        <i data-feather="mail" class="w-5 h-5 text-pink-600 flex-shrink-0"></i>
                        <a href="mailto:support@krisnook.com" class="text-gray-600 hover:text-pink-600 transition">support@krisnook.com</a>
                    </div>
                </div>
            </div>

        </div>

        <!-- BOTTOM BAR -->
        <div class="mt-20 pt-8 border-t border-gray-100 flex flex-col md:flex-row justify-between items-center gap-6">
            <p class="text-xs text-gray-400 font-medium uppercase tracking-wider">
                &copy; <span id="year"></span> Krisnook. All rights reserved.
            </p>
            
            <div class="flex items-center gap-6 opacity-50 grayscale hover:grayscale-0 transition duration-500">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/98/Visa_Inc._logo_%282005%E2%80%932014%29.svg/1280px-Visa_Inc._logo_%282005%E2%80%932014%29.svg.png?_=20170118154621" class="h-4" alt="Visa">
                <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" class="h-6" alt="Mastercard">
                <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" class="h-4" alt="PayPal">
            </div>
        </div>
    </div>

</footer>

<script>
    document.getElementById("year").innerText = new Date().getFullYear();
</script>