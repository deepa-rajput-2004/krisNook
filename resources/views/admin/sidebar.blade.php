<div class="w-64 min-h-screen bg-gradient-to-b from-gray-900 to-gray-800 text-white p-5">

    <h2 class="text-3xl font-bold text-yellow-400 mb-6">
        Admin 
        <span class="text-3xl font-bold text-white">Panel</span>
    </h2>
    <p class="text-gray-500 pb-6">E-Commerce Dashboard</p>

    <ul id="sidebar-menu" class="space-y-3">

        <li>
    <a href="{{ route('admin.dashboard') }}"
       class="flex items-center gap-3 px-4 py-2 rounded-lg transition-all duration-200
       {{ request()->routeIs('admin.dashboard') ? 'bg-yellow-300 text-black font-semibold shadow-md' : 'hover:bg-gray-700' }}">
        <svg class="menu-icon"
                xmlns="http://www.w3.org/2000/svg"
                width="22"
                height="22"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round">

            <!-- bottom & left axis -->
            <path d="M3 3v18h18" />

            <!-- chart line -->
            <polyline points="7 14 11 10 14 13 20 7" />

            </svg>
            Dashboard
                </a>
            </li>

        <li>
    <a href="{{ route('admin.products.index') }}"
       class="flex items-center gap-3 px-4 py-2 rounded-lg transition-all duration-200
       {{ request()->routeIs('admin.products.*') ? 'bg-yellow-300 text-black font-semibold shadow-md' : 'hover:bg-gray-700' }}">
        <svg xmlns="http://www.w3.org/2000/svg"
     class="w-5 h-5 flex-shrink-0 menu-icon"
     viewBox="0 0 24 24"
     fill="currentColor">
    <path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/>
</svg>
         Products
    </a>
</li>

        <li>
    <a href="{{ route('admin.orders') }}"
       class="flex items-center gap-3 px-4 py-2 rounded-lg transition-all duration-200
       {{ request()->routeIs('admin.orders') ? 'bg-yellow-300 text-black font-semibold shadow-md' : 'hover:bg-gray-700' }}">
        
       <svg class="menu-icon"
     xmlns="http://www.w3.org/2000/svg"
     width="24"
     height="24"
     viewBox="0 0 24 24"
     fill="currentColor">

  <path d="M7 4H3v2h2l3.6 7.59-1.35 2.45A2 2 0 0 0 9 19h9v-2H9.42a.25.25 0 0 1-.22-.37L10.1 15h6.45a2 2 0 0 0 1.9-1.37L21 7H6.21l-.94-2z"/>
  <circle cx="10" cy="20" r="1.5"/>
  <circle cx="17" cy="20" r="1.5"/>

</svg>
       Orders
    </a>
</li>

       <li>
    <a href="{{ route('admin.categories.index') }}"
       class="flex items-center gap-3 px-4 py-2 rounded-lg transition-all duration-200
       {{ request()->routeIs('admin.categories*') ? 'bg-yellow-300 text-black font-semibold shadow-md' : 'hover:bg-gray-700' }}">

        <svg class="menu-icon"
     xmlns="http://www.w3.org/2000/svg"
     width="24"
     height="24"
     viewBox="0 0 24 24"
     fill="currentColor">

  <path d="M20.59 13.41L11 3.83A2 2 0 0 0 9.59 3H4a1 1 0 0 0-1 1v5.59c0 .53.21 1.04.59 1.41l9.58 9.59a2 2 0 0 0 2.83 0l4.59-4.59a2 2 0 0 0 0-2.83z"/>
  <circle cx="6.5" cy="6.5" r="1.5" fill="white"/>

</svg>

        <span>Categories</span>
    </a>
</li>





  <li>
    <a href="{{ route('admin.collections.index') }}"
       class="flex items-center gap-3 px-4 py-2 rounded-lg transition-all duration-200
       {{ request()->routeIs('admin.collections*') ? 'bg-yellow-300 text-black font-semibold shadow-md' : 'hover:bg-gray-700' }}">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="menu-icon">
            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
        </svg>
        <span>Collections</span>
    </a>
  </li>

  <li>
    <a href="{{ route('admin.sizes.index') }}"
       class="flex items-center gap-3 px-4 py-2 rounded-lg transition-all duration-200
       {{ request()->routeIs('admin.sizes*') ? 'bg-yellow-300 text-black font-semibold shadow-md' : 'hover:bg-gray-700' }}">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="menu-icon">
            <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
        </svg>
        <span>Sizes</span>
    </a>
  </li>

<li>
    <a href="{{ route('admin.coupons.index') }}"
       class="flex items-center gap-3 px-4 py-2 rounded-lg transition-all duration-200
       {{ request()->routeIs('admin.coupons.*') ? 'bg-yellow-300 text-black font-semibold shadow-md' : 'hover:bg-gray-700' }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12.76 3.76a6 6 0 0 1 8.48 8.48l-8.48 8.48a6 6 0 0 1-8.48-8.48l8.48-8.48zm1.41 1.41L5.7 13.66a4 4 0 0 0 5.66 5.66l8.48-8.48a4 4 0 0 0-5.66-5.66zM7.5 7.5a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3z"/>
        </svg>
        <span>Coupons</span>
    </a>
</li>



        <li>
    <a href="{{ route('admin.users') }}"
       class="flex items-center gap-3 px-4 py-2 rounded-lg transition-all duration-200
       {{ request()->routeIs('admin.users') ? 'bg-yellow-300 text-black font-semibold shadow-md' : 'hover:bg-gray-700' }}">
        <svg xmlns="http://www.w3.org/2000/svg"
     class="w-5 h-5 flex-shrink-0"
     viewBox="0 0 24 24"
     fill="currentColor">
    <path d="M16 11c1.66 0 3-1.79 3-4s-1.34-4-3-4-3 1.79-3 4 1.34 4 3 4zM8 11c1.66 0 3-1.79 3-4S9.66 3 8 3 5 4.79 5 7s1.34 4 3 4zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5C15 14.17 10.33 13 8 13zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.98 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
</svg>
       Users
    </a>
</li>


        <hr class="my-4 border-gray-700">

        <li>
            <a href="{{ route('admin.logout') }}"
               class="flex items-center gap-3 px-4 py-2 rounded-lg text-red-400 hover:bg-gray-700">
               <svg xmlns="http://www.w3.org/2000/svg"
     width="24"
     height="24"
     viewBox="0 0 24 24"
     fill="none"
     stroke="currentColor"
     stroke-width="2"
     stroke-linecap="round"
     stroke-linejoin="round">

  <!-- Door -->
  <path d="M10 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h5" />

  <!-- Arrow -->
  <polyline points="15 16 20 12 15 8" />
  <line x1="20" y1="12" x2="9" y2="12" />

</svg> 
               Logout
            </a>
        </li>

    </ul>

</div>

