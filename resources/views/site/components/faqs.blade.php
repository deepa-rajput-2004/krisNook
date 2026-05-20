<section class="py-20 bg-gray-50 overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            
            {{-- FAQ Header & Image --}}
            <div class="relative">
                <div class="relative z-10">
                    <h2 class="text-4xl font-black text-gray-900 tracking-tight mb-6">Commonly Asked Questions</h2>
                    <p class="text-gray-500 text-lg mb-10 max-w-md">Everything you need to know about our products, delivery, and services. If you can't find your answer here, feel free to reach out.</p>
                    
                    <div class="inline-flex items-center gap-4 bg-white p-6 rounded-3xl shadow-xl border border-gray-100">
                        <div class="w-12 h-12 bg-pink-100 text-pink-600 rounded-full flex items-center justify-center">
                            <i data-feather="phone-call" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-400 font-bold uppercase tracking-wider">Need Help?</p>
                            <p class="text-xl font-black text-gray-900">+91 98765 43210</p>
                        </div>
                    </div>
                </div>
                
                {{-- Decorative circles --}}
                <div class="absolute -top-20 -left-20 w-64 h-64 bg-pink-100 rounded-full blur-3xl opacity-50"></div>
                <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-blue-100 rounded-full blur-3xl opacity-50"></div>
            </div>

            {{-- Accordion --}}
            <div class="space-y-4">
                @php
                    $faqs = [
                        [
                            'q' => 'How can I choose the right size for Laddu Gopal dress?',
                            'a' => 'Our sizes range from 0 to 9. We provide a detailed measurement guide on each product page. You can measure your deity from the shoulder to the base to find the perfect fit.'
                        ],
                        [
                            'q' => 'Do you offer customized poshaks?',
                            'a' => 'Yes, we specialize in custom-made poshaks. You can contact us via WhatsApp with your requirements, and our master craftsmen will create a unique design for you.'
                        ],
                        [
                            'q' => 'What is your shipping policy?',
                            'a' => 'We offer free shipping on orders above ₹1000. For most cities, delivery takes 3-5 business days. International shipping is also available with extra charges.'
                        ],
                        [
                            'q' => 'Are the fabrics deity-friendly?',
                            'a' => 'Absolutely. We use only high-quality, non-toxic fabrics like pure cotton, silk, and velvet that are safe and comfortable for your deity.'
                        ],
                        [
                            'q' => 'What should I do if the size doesn\'t fit?',
                            'a' => 'We have a hassle-free 7-day return and exchange policy. Just ensure the product is unused and in its original packaging.'
                        ]
                    ];
                @endphp

                @foreach($faqs as $index => $faq)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden group">
                    <button onclick="toggleFaq({{ $index }})" 
                            class="w-full flex items-center justify-between p-6 text-left hover:bg-gray-50 transition duration-300">
                        <span class="text-lg font-bold text-gray-800 group-hover:text-pink-600 transition">{{ $faq['q'] }}</span>
                        <div id="faq-icon-{{ $index }}" class="w-6 h-6 rounded-full bg-gray-100 flex items-center justify-center transition-transform duration-300">
                            <i data-feather="chevron-down" class="w-4 h-4"></i>
                        </div>
                    </button>
                    <div id="faq-content-{{ $index }}" class="hidden px-6 pb-6 text-gray-500 leading-relaxed">
                        {{ $faq['a'] }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<script>
function toggleFaq(index) {
    const content = document.getElementById(`faq-content-${index}`);
    const icon = document.getElementById(`faq-icon-${index}`);
    
    // Close all other FAQs (optional, but cleaner)
    document.querySelectorAll('[id^="faq-content-"]').forEach((el, i) => {
        if (i !== index) {
            el.classList.add('hidden');
            document.getElementById(`faq-icon-${i}`).classList.remove('rotate-180');
        }
    });

    content.classList.toggle('hidden');
    icon.classList.toggle('rotate-180');
}
</script>