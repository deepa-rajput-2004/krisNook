@extends('layouts.app')

@section('content')
<div class="bg-gray-50 py-16">
    <div class="max-w-4xl mx-auto px-6">
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-10 md:p-16">
            <h1 class="text-4xl font-black text-gray-900 mb-8 tracking-tight">Support</h1>
            
            <div class="prose prose-pink max-w-none text-gray-600 space-y-6 text-center">
                <p class="text-lg">Need help with your order or have questions about our products? We're here to assist you.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-12">
                    <div class="p-8 bg-gray-50 rounded-2xl border border-gray-100">
                        <h3 class="font-bold text-gray-900 mb-2">Email Us</h3>
                        <p class="text-pink-600 font-bold">support@krishnook.com</p>
                    </div>
                    <div class="p-8 bg-gray-50 rounded-2xl border border-gray-100">
                        <h3 class="font-bold text-gray-900 mb-2">Call Us</h3>
                        <p class="text-pink-600 font-bold">+91 123 456 7890</p>
                    </div>
                </div>

                <div class="mt-12">
                    <p>Our support team is available Monday to Friday, 9:00 AM to 6:00 PM IST.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
