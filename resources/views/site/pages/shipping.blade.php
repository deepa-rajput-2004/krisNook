@extends('layouts.app')

@section('content')
<div class="bg-gray-50 py-16">
    <div class="max-w-4xl mx-auto px-6">
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-10 md:p-16">
            <h1 class="text-4xl font-black text-gray-900 mb-8 tracking-tight">Shipping & Delivery</h1>
            
            <div class="prose prose-pink max-w-none text-gray-600 space-y-6">
                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-3">Order Processing</h2>
                    <p>All orders are processed within 1-2 business days. Orders are not shipped or delivered on weekends or holidays.</p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-3">Shipping Rates & Delivery Estimates</h2>
                    <p>Shipping charges for your order will be calculated and displayed at checkout. We offer standard and express shipping options across India.</p>
                    <ul class="list-disc pl-5 space-y-2">
                        <li>Standard Shipping: 5-7 business days</li>
                        <li>Express Shipping: 2-3 business days</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-3">Shipment Confirmation & Order Tracking</h2>
                    <p>You will receive a Shipment Confirmation email once your order has shipped containing your tracking number(s). The tracking number will be active within 24 hours.</p>
                </section>
            </div>
        </div>
    </div>
</div>
@endsection
