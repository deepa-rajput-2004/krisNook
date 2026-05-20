@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-col lg:flex-row gap-8">
            
            <!-- Sidebar -->
            <div class="w-full lg:w-1/4">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 sticky top-24">
                    <!-- User Profile Header -->
                    <div class="p-8 text-center bg-gray-50/50 border-b border-gray-100">
                        <div class="w-20 h-20 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center font-black text-2xl mx-auto mb-4 border-4 border-white shadow-sm">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <h2 class="text-xl font-black text-gray-900 tracking-tight">{{ Auth::user()->name }}</h2>
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mt-1">{{ Auth::user()->email }}</p>
                    </div>

                    <!-- Navigation Links -->
                    <nav class="p-4">
                        <ul class="space-y-1">
                            <li>
                                <a href="{{ route('account') }}" 
                                   class="flex items-center gap-3 px-6 py-4 rounded-2xl text-sm font-bold transition-all duration-300 {{ request()->routeIs('account') ? 'bg-black text-white shadow-lg shadow-black/20' : 'text-gray-500 hover:bg-gray-50 hover:text-pink-600' }}">
                                    <i data-feather="user" class="w-4 h-4"></i>
                                    My Account
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('orders') }}" 
                                   class="flex items-center gap-3 px-6 py-4 rounded-2xl text-sm font-bold transition-all duration-300 {{ request()->routeIs('orders') ? 'bg-black text-white shadow-lg shadow-black/20' : 'text-gray-500 hover:bg-gray-50 hover:text-pink-600' }}">
                                    <i data-feather="shopping-bag" class="w-4 h-4"></i>
                                    Order History
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('wishlist.index') }}" 
                                   class="flex items-center gap-3 px-6 py-4 rounded-2xl text-sm font-bold transition-all duration-300 {{ request()->routeIs('wishlist.index') ? 'bg-black text-white shadow-lg shadow-black/20' : 'text-gray-500 hover:bg-gray-50 hover:text-pink-600' }}">
                                    <i data-feather="heart" class="w-4 h-4"></i>
                                    My Wishlist
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('address.index') }}" 
                                   class="flex items-center gap-3 px-6 py-4 rounded-2xl text-sm font-bold transition-all duration-300 {{ request()->routeIs('address.index') ? 'bg-black text-white shadow-lg shadow-black/20' : 'text-gray-500 hover:bg-gray-50 hover:text-pink-600' }}">
                                    <i data-feather="map-pin" class="w-4 h-4"></i>
                                    Manage Addresses
                                </a>
                            </li>
                        </ul>

                        <div class="mt-4 pt-4 border-t border-gray-100 px-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-3 px-6 py-4 rounded-2xl text-sm font-bold text-red-400 hover:bg-red-50 hover:text-red-600 transition-all duration-300">
                                    <i data-feather="log-out" class="w-4 h-4"></i>
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </nav>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="w-full lg:w-3/4">
                <div class="space-y-8">
                    @yield('user_content')
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
