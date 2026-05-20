@extends('layouts.app')

@section('content')

<div class="flex items-center justify-center min-h-screen bg-gray-100">


<div class="bg-white p-8 rounded-xl shadow-lg w-96">

    <h2 class="text-3xl font-serif font-bold text-center text-gray-800">
        Welcome Back
    </h2>

    <p class="text-center text-sm text-orange-500 mb-6">
        Don't have an account? 
        <a href="/register" class="text-orange-500 font-bold">
            Or create a new account
        </a>
    </p>

    @if ($errors->any())
    <div class="bg-red-100 text-red-600 p-2 mb-4 rounded text-sm">
        {{ $errors->first() }}
    </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
    @csrf

    <!-- Email -->
    <div class="mb-4">
        <label class="block text-sm text-gray-700 mb-1 font-semibold">
            Email address
        </label>

        <div class="flex items-center border rounded-lg px-3 py-2 bg-gray-50">
            <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                 d="M16 12H8m8 0l-8 0m8 0l-8 0m8 0l-8 0M3 8l9 6 9-6"/>
            </svg>

            <input 
                type="email" 
                name="email" 
                placeholder="you@example.com"
                class="w-full bg-transparent focus:outline-none"
            >
        </div>
    </div>

    <!-- Password -->
    <div class="mb-4">
        <label class="block text-sm text-gray-700 mb-1 font-semibold">
            Password
        </label>

        <div class="flex items-center border rounded-lg px-3 py-2 bg-gray-50">

            <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor"
                 stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                 d="M12 15v2m-6 4h12a2 2 0 002-2v-5a2 2 0 
                 00-2-2h-1V9a5 5 0 00-10 0v3H6a2 
                 2 0 00-2 2v5a2 2 0 002 2z"/>
            </svg>

            <input 
                type="password" 
                name="password"
                placeholder="••••••••"
                class="w-full bg-transparent focus:outline-none"
            >

            <svg class="w-5 h-5 text-gray-400 cursor-pointer"
                 fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                 d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round"
                 d="M2.458 12C3.732 7.943 7.523 5 
                 12 5c4.478 0 8.268 2.943 
                 9.542 7-1.274 4.057-5.064 
                 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>

        </div>
    </div>

    <!-- Remember -->
    <div class="flex items-center mb-4">
        <input type="checkbox" class="mr-2">
        <label class="text-sm text-gray-600">
            Remember me
        </label>
    </div>

    <!-- Button -->
    <button 
        class="w-full bg-yellow-600 hover:bg-yellow-700 text-white py-2 rounded-lg flex items-center justify-center gap-2">

        <svg class="w-5 h-5" fill="none" stroke="currentColor"
             stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
             d="M14 5l7 7m0 0l-7 7m7-7H3"/>
        </svg>

        Sign in
    </button>

    </form>

</div>


</div>

@endsection
