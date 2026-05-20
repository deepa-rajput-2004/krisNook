@extends('layouts.app')

@section('content')
<div class="bg-gray-50 py-16">
    <div class="max-w-4xl mx-auto px-6">
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-10 md:p-16">
            <h1 class="text-4xl font-black text-gray-900 mb-8 tracking-tight">Refund & Returns</h1>
            
            <div class="prose prose-pink max-w-none text-gray-600 space-y-6">
                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-3">Return Policy</h2>
                    <p>We want you to be completely satisfied with your purchase. If you are not happy with your order, you can return it within 7 days of delivery.</p>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-3">Eligibility for Returns</h2>
                    <ul class="list-disc pl-5 space-y-2">
                        <li>The item must be in its original packaging.</li>
                        <li>The item must be unused and in the same condition as received.</li>
                        <li>Items like personalized products or items on final sale may not be eligible.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-bold text-gray-900 mb-3">Refund Process</h2>
                    <p>Once we receive and inspect your return, we will notify you of the approval or rejection of your refund. If approved, your refund will be processed to your original method of payment within 5-7 business days.</p>
                </section>
            </div>
        </div>
    </div>
</div>
@endsection
