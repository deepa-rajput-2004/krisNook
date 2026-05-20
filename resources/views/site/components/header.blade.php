<!-- Top Offer Bar -->
<div class="bg-[#D77B60] text-white text-center text-xs md:text-sm py-2 px-2">
  ENJOY 5% OFF ON YOUR FIRST ORDER ABOVE ₹1000
</div>

<!-- Header -->
<header class="bg-white shadow-sm sticky top-0 z-50">

  <div class="max-w-7xl mx-auto px-4 md:px-6 py-3 flex items-center justify-between">

    <!-- Logo -->
    <a href="{{ route('home') }}">
      <img src="{{ asset('assets/logo1.png') }}" class="h-9 md:h-16">
    </a>

    <!-- Search (Desktop) -->
    <div class="hidden md:block flex-1 mx-6">
      <div class="relative max-w-lg mx-auto">
        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
          <i data-feather="search"></i>
        </span>

        <input 
          type="text"
          id="search"
          placeholder="Search products..."
          class="w-full border rounded-full py-2 px-4 pl-10 text-sm focus:ring-1 focus:ring-pink-500"
        >

        <div id="searchResults" 
          class="absolute bg-white w-full mt-2 rounded-lg shadow-lg hidden z-50 border max-h-96 overflow-y-auto">
        </div>
      </div>
    </div>

    <!-- Icons -->
    <div class="flex items-center space-x-4 md:space-x-6">

      <!-- Mobile Search Btn -->
      <button id="mobileSearchBtn" class="md:hidden">
        <i data-feather="search"></i>
      </button>

      <!-- User -->
      @auth
      <a href="{{ route('account') }}">
        <i data-feather="user"></i>
      </a>
      @else
      <a href="{{ route('login') }}">
        <i data-feather="user"></i>
      </a>
      @endauth

      <!-- Wishlist -->
      <a href="{{ route('wishlist.index') }}" class="relative">
        <svg class="w-6 h-6" fill="none" stroke="currentColor">
          <path stroke-width="2"
            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
        </svg>

        <span class="absolute -top-2 -right-2 text-[10px] bg-red-500 text-white w-5 h-5 flex items-center justify-center rounded-full">
          {{ session('wishlist_count') ?? 0 }}
        </span>
      </a>

      <!-- Cart -->
      <a href="{{ route('cart.index') }}" class="relative">
        <svg class="w-6 h-6" fill="none" stroke="currentColor">
          <path stroke-width="2"
            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
        </svg>

        <span class="absolute -top-2 -right-2 text-[10px] bg-red-500 text-white w-5 h-5 flex items-center justify-center rounded-full">
          {{ session('cart') ? count(session('cart')) : 0 }}
        </span>
      </a>

      <!-- Hamburger -->
      <button id="menuBtn" class="md:hidden text-gray-800 hover:text-pink-600 transition-colors">
        <i data-feather="menu" class="w-6 h-6"></i>
      </button>

    </div>
  </div>

  <!-- Mobile Search -->
  <div id="mobileSearch" class="hidden px-4 pb-3 md:hidden border-t border-gray-100 pt-3">
    <div class="relative">
        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
          <i data-feather="search" class="w-4 h-4"></i>
        </span>
        <input 
          type="text"
          id="searchMobile"
          placeholder="Search products..."
          class="w-full border rounded-full py-2 px-4 pl-10 text-sm focus:ring-1 focus:ring-pink-500 bg-gray-50 border-transparent focus:bg-white"
        >
        <div id="searchResultsMobile" 
          class="absolute bg-white w-full mt-2 rounded-lg shadow-lg hidden z-50 border max-h-96 overflow-y-auto">
        </div>
    </div>
  </div>

</header>

<!-- Mobile Menu Drawer -->
<div id="mobileMenuDrawer" class="fixed inset-0 z-[60] hidden">
    <!-- Backdrop -->
    <div id="menuBackdrop" class="absolute inset-0 bg-black/50 backdrop-blur-sm opacity-0 transition-opacity duration-300"></div>
    
    <!-- Drawer -->
    <div id="menuContent" class="absolute left-0 top-0 bottom-0 w-[80%] max-w-sm bg-white shadow-2xl -translate-x-full transition-transform duration-300 flex flex-col">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
            <img src="{{ asset('assets/logo1.png') }}" class="h-10">
            <button id="closeMenuBtn" class="p-2 rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-900 transition-all">
                <i data-feather="x" class="w-6 h-6"></i>
            </button>
        </div>
        
        <div class="flex-1 overflow-y-auto p-6">
            <nav class="space-y-8">
                <!-- Main Links -->
                <div class="space-y-4">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Navigation</p>
                    <div class="grid gap-2">
                        <a href="{{ route('home') }}" class="flex items-center gap-3 p-3 rounded-2xl hover:bg-pink-50 text-gray-900 font-bold transition-all group">
                            <span class="w-1.5 h-1.5 rounded-full bg-pink-600 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                            Home
                        </a>
                        <a href="{{ route('site.collection') }}" class="flex items-center gap-3 p-3 rounded-2xl hover:bg-pink-50 text-gray-900 font-bold transition-all group">
                            <span class="w-1.5 h-1.5 rounded-full bg-pink-600 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                            Shop All
                        </a>
                    </div>
                </div>

                <!-- Categories -->
                <div class="space-y-4">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Categories</p>
                    <div class="grid gap-2">
                        @foreach($categories as $category)
                        <a href="{{ route('site.collection', ['category' => $category->id]) }}" class="flex items-center gap-3 p-3 rounded-2xl hover:bg-pink-50 text-gray-600 hover:text-gray-900 font-medium transition-all group">
                            <span class="w-1 h-1 rounded-full bg-pink-200 group-hover:bg-pink-600 transition-colors"></span>
                            {{ $category->name }}
                        </a>
                        @endforeach
                    </div>
                </div>

                <!-- Collections -->
                <div class="space-y-4">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Collections</p>
                    <div class="grid gap-2">
                        @foreach($collections as $collection)
                        <a href="{{ route('site.collection', ['collection' => $collection->id]) }}" class="flex items-center gap-3 p-3 rounded-2xl hover:bg-pink-50 text-gray-600 hover:text-gray-900 font-medium transition-all group">
                            <span class="w-1 h-1 rounded-full bg-pink-200 group-hover:bg-pink-600 transition-colors"></span>
                            {{ $collection->name }}
                        </a>
                        @endforeach
                    </div>
                </div>

                <!-- Footer Links -->
                <div class="pt-8 border-t border-gray-100 space-y-4">
                    <a href="{{ route('support') }}" class="flex items-center gap-3 p-3 text-gray-500 hover:text-gray-900 text-sm font-bold transition-all">
                        <i data-feather="help-circle" class="w-4 h-4"></i>
                        Support & FAQ
                    </a>
                </div>
            </nav>
        </div>

        <div class="p-6 border-t border-gray-100 bg-gray-50/50">
            @auth
            <a href="{{ route('account') }}" class="flex items-center gap-4 p-4 bg-white rounded-2xl shadow-sm border border-gray-100 group">
                <div class="w-10 h-10 rounded-full bg-pink-100 flex items-center justify-center text-pink-600 font-bold group-hover:bg-pink-600 group-hover:text-white transition-all">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div>
                    <p class="text-sm font-black text-gray-900">My Account</p>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Manage Profile</p>
                </div>
            </a>
            @else
            <a href="{{ route('login') }}" class="flex items-center justify-center gap-3 w-full bg-black text-white py-4 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-pink-600 transition-all shadow-xl shadow-gray-200">
                <i data-feather="log-in" class="w-4 h-4"></i>
                Sign In
            </a>
            @endauth
        </div>
    </div>
</div>

<!-- Navbar (Desktop Only) -->
<nav id="navMenu" class="bg-pink-700 text-white hidden md:block">
  <div class="max-w-7xl mx-auto px-6">
    <ul class="flex space-x-8 py-3 text-sm font-medium">

      <li><a href="{{ route('home') }}" class="hover:text-yellow-300 transition-colors">Home</a></li>

      @foreach($categories as $category)
      <li>
        <a href="{{ route('site.collection', ['category' => $category->id]) }}" class="hover:text-yellow-300 transition-colors">
          {{ $category->name }}
        </a>
      </li>
      @endforeach

      <!-- Collections -->
      <li class="relative group">
        <a href="{{ route('site.collection') }}" class="flex items-center gap-1 hover:text-yellow-300 transition-colors">
          Collections
          <i data-feather="chevron-down" class="w-4 h-4"></i>
        </a>

        <div class="hidden group-hover:block absolute top-full left-0 bg-white text-black rounded-xl shadow-2xl w-56 p-2 z-[60] border border-gray-100">
          @foreach($collections as $collection)
          <a href="{{ route('site.collection', ['collection' => $collection->id]) }}"
             class="block px-4 py-2 rounded-lg hover:bg-pink-50 hover:text-pink-600 font-medium transition-all">
            {{ $collection->name }}
          </a>
          @endforeach
        </div>
      </li>

      <li><a href="{{ route('support') }}" class="hover:text-yellow-300 transition-colors">Support</a></li>

    </ul>
  </div>
</nav>

<!-- Feather Icons -->
<script src="https://unpkg.com/feather-icons"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

  feather.replace();

  const menuBtn = document.getElementById("menuBtn");
  const closeMenuBtn = document.getElementById("closeMenuBtn");
  const mobileMenuDrawer = document.getElementById("mobileMenuDrawer");
  const menuBackdrop = document.getElementById("menuBackdrop");
  const menuContent = document.getElementById("menuContent");

  function openMenu() {
      mobileMenuDrawer.classList.remove("hidden");
      setTimeout(() => {
          menuBackdrop.classList.add("opacity-100");
          menuContent.classList.remove("-translate-x-full");
      }, 10);
      document.body.classList.add("overflow-hidden");
  }

  function closeMenu() {
      menuBackdrop.classList.remove("opacity-100");
      menuContent.classList.add("-translate-x-full");
      setTimeout(() => {
          mobileMenuDrawer.classList.add("hidden");
      }, 300);
      document.body.classList.remove("overflow-hidden");
  }

  menuBtn.addEventListener("click", openMenu);
  closeMenuBtn.addEventListener("click", closeMenu);
  menuBackdrop.addEventListener("click", closeMenu);

  // Toggle Mobile Search
  document.getElementById("mobileSearchBtn")
    .addEventListener("click", function () {
      document.getElementById("mobileSearch")
        .classList.toggle("hidden");
    });

  // Live Search (Debounced)
  let timeout = null;

  function handleSearch(input, resultsId) {
    const query = input.value;
    const resultsBox = document.getElementById(resultsId);

    if (query.length < 2) {
      resultsBox.classList.add("hidden");
      return;
    }

    clearTimeout(timeout);

    timeout = setTimeout(() => {
      fetch(`{{ route('live.search') }}?search=${query}`)
        .then(res => res.json())
        .then(data => {

          let html = "";

          if (data.length === 0) {
            html = '<div class="p-4 text-center text-gray-500 text-sm">No products found</div>';
          } else {
            data.forEach(product => {
              html += `
                <a href="/product/${product.id}">
                  <div class="flex items-center gap-4 p-4 hover:bg-gray-50 border-b last:border-0 transition-colors">
                    <img src="/storage/${product.main_image}" class="w-12 h-12 rounded-xl object-cover shadow-sm">
                    <div>
                      <p class="font-bold text-gray-900 text-sm">${product.name}</p>
                      <p class="text-xs font-black text-pink-600">₹${product.price}</p>
                    </div>
                  </div>
                </a>
              `;
            });
          }

          resultsBox.innerHTML = html;
          resultsBox.classList.remove("hidden");

        });
    }, 300);
  }

  document.getElementById("search").addEventListener("input", (e) => handleSearch(e.target, "searchResults"));
  document.getElementById("searchMobile").addEventListener("input", (e) => handleSearch(e.target, "searchResultsMobile"));
  
  // Close search on click outside
  document.addEventListener("click", (e) => {
    if (!e.target.closest('#search') && !e.target.closest('#searchResults')) {
      document.getElementById("searchResults").classList.add("hidden");
    }
    if (!e.target.closest('#searchMobile') && !e.target.closest('#searchResultsMobile')) {
      document.getElementById("searchResultsMobile").classList.add("hidden");
    }
  });

});
</script>