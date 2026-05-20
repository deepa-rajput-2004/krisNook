@extends('layouts.app')

@section('title', 'Create Account')

@section('content')
<div class="flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <h2 class="text-2xl font-bold mb-2 text-center">Create Account</h2>
        <p class="text-center text-gray-500 mb-6">
            Already have an account? 
            <a href="{{ route('login') }}" class="text-blue-500 underline">Sign in here</a>
        </p>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-2 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.perform') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" 
                       class="w-full border p-2 rounded" placeholder="John Doe">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" 
                       class="w-full border p-2 rounded" placeholder="you@example.com">
            </div>

            <div class="mb-4 relative">
                <label class="block text-gray-700 mb-1">Password</label>
                <input type="password" name="password" 
                       class="w-full border p-2 rounded" placeholder="••••••">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" 
                       class="w-full border p-2 rounded" placeholder="••••••">
            </div>

            <div class="mb-4 flex items-center">
                <input type="checkbox" name="terms" class="mr-2">
                <span class="text-gray-700 text-sm">
                    I agree to the 
                    <a href="#" class="text-blue-500 underline">Terms of Service</a> 
                    and 
                    <a href="#" class="text-blue-500 underline">Privacy Policy</a>
                </span>
            </div>

            <button type="submit" 
                    class="w-full bg-yellow-600 text-white py-2 rounded hover:bg-yellow-700 flex items-center justify-center gap-2">
                <span>Create Account</span>
            </button>
        </form>
    </div>
</div>
@endsection