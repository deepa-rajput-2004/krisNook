@extends('site.user.layout')

@section('user_content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">Saved Addresses</h1>
            <p class="text-gray-500 font-medium">Manage your shipping and delivery destinations</p>
        </div>
        <button onclick="openAddressModal()" class="bg-black hover:bg-pink-600 text-white px-8 py-4 rounded-2xl shadow-xl hover:shadow-pink-500/20 transition-all duration-300 font-black text-xs uppercase tracking-widest">
            + Add New Address
        </button>
    </div>

    @if($addresses->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($addresses as $address)
                <div class="group relative bg-white border-2 {{ $address->is_default ? 'border-pink-600 bg-pink-50/10' : 'border-gray-100' }} rounded-[2.5rem] p-8 transition-all duration-500 hover:shadow-2xl hover:shadow-gray-200/50">
                    @if($address->is_default)
                        <div class="absolute -top-3 left-8 bg-pink-600 text-white text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest shadow-lg shadow-pink-500/30">
                            Default Address
                        </div>
                    @endif
                    
                    <div class="flex justify-between items-start mb-6">
                        <span class="inline-flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-pink-600 bg-pink-50 px-3 py-1.5 rounded-xl">
                            <i data-feather="{{ $address->type == 'home' ? 'home' : ($address->type == 'office' ? 'briefcase' : 'map-pin') }}" class="w-3 h-3"></i>
                            {{ $address->type }}
                        </span>
                        
                        <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <form action="{{ route('address.destroy', $address->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this address?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-10 h-10 rounded-2xl bg-red-50 text-red-400 hover:bg-red-500 hover:text-white flex items-center justify-center transition-all duration-300">
                                    <i data-feather="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <h4 class="text-xl font-black text-gray-900 leading-tight">{{ $address->full_name }}</h4>
                            <p class="text-sm text-gray-500 font-bold mt-1 flex items-center gap-2">
                                <i data-feather="phone" class="w-3.5 h-3.5 text-gray-400"></i>
                                {{ $address->phone }}
                            </p>
                        </div>
                        
                        <div class="text-gray-600 leading-relaxed font-medium text-sm">
                            <p class="flex items-start gap-2">
                                <i data-feather="map-pin" class="w-4 h-4 text-gray-400 mt-0.5 flex-shrink-0"></i>
                                <span>
                                    {{ $address->address_line1 }}<br>
                                    @if($address->address_line2) {{ $address->address_line2 }}<br> @endif
                                    {{ $address->city }}, {{ $address->state }} - {{ $address->pincode }}
                                </span>
                            </p>
                        </div>

                        @if(!$address->is_default)
                            <div class="pt-4 mt-6 border-t border-gray-100">
                                <form action="{{ route('address.default', $address->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="group/btn flex items-center gap-2 text-[10px] font-black text-gray-400 hover:text-pink-600 uppercase tracking-widest transition-colors duration-300">
                                        <div class="w-5 h-5 rounded-full border-2 border-gray-200 group-hover/btn:border-pink-600 flex items-center justify-center transition-colors">
                                            <div class="w-2 h-2 rounded-full bg-pink-600 opacity-0 group-hover/btn:opacity-100 transition-opacity"></div>
                                        </div>
                                        Set as default
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-[3rem] shadow-sm border border-gray-100 py-24 text-center">
            <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-8 border border-gray-100 shadow-inner">
                <i data-feather="map-pin" class="w-10 h-10 text-gray-300"></i>
            </div>
            <h2 class="text-3xl font-black text-gray-900 tracking-tight mb-4">No addresses found</h2>
            <p class="text-gray-500 max-w-sm mx-auto mb-10 font-medium leading-relaxed">You haven't saved any delivery addresses yet. Add one to speed up your checkout process!</p>
            <button onclick="openAddressModal()" class="inline-flex items-center gap-3 bg-black text-white font-black px-10 py-5 rounded-2xl shadow-xl hover:bg-pink-600 hover:shadow-pink-500/20 transition-all duration-300 tracking-widest text-xs uppercase">
                + ADD NEW ADDRESS
            </button>
        </div>
    @endif
</div>

<!-- Address Modal (Same as account page for consistency) -->
<div id="addressModal" class="fixed inset-0 z-[100] hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeAddressModal()"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-xl px-6">
        <div class="bg-white rounded-[2.5rem] shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-300">
            <div class="p-8 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <div>
                    <h3 class="text-2xl font-black text-gray-900 tracking-tight">Add New Address</h3>
                    <p class="text-sm text-gray-400 font-medium">Where should we deliver your blessings?</p>
                </div>
                <button onclick="closeAddressModal()" class="w-10 h-10 rounded-full hover:bg-white flex items-center justify-center transition-colors">
                    <i data-feather="x" class="w-5 h-5"></i>
                </button>
            </div>
            
            <form action="{{ route('address.store') }}" method="POST" class="p-8 space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Full Name</label>
                        <input type="text" name="full_name" required class="w-full px-5 py-3.5 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-pink-600 font-bold text-sm" placeholder="e.g. Rohit Kumar">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Phone Number</label>
                        <input type="text" name="phone" required class="w-full px-5 py-3.5 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-pink-600 font-bold text-sm" placeholder="e.g. 9876543210">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Address Line 1</label>
                    <input type="text" name="address_line1" required class="w-full px-5 py-3.5 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-pink-600 font-bold text-sm" placeholder="House No, Building Name, Street">
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Address Line 2 (Optional)</label>
                    <input type="text" name="address_line2" class="w-full px-5 py-3.5 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-pink-600 font-bold text-sm" placeholder="Area, Landmark">
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">City</label>
                        <input type="text" name="city" required class="w-full px-5 py-3.5 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-pink-600 font-bold text-sm" placeholder="e.g. Gurugram">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">State</label>
                        <input type="text" name="state" required class="w-full px-5 py-3.5 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-pink-600 font-bold text-sm" placeholder="e.g. Haryana">
                    </div>
                    <div class="space-y-1.5 col-span-2 md:col-span-1">
                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Pincode</label>
                        <input type="text" name="pincode" required class="w-full px-5 py-3.5 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-pink-600 font-bold text-sm" placeholder="e.g. 122018">
                    </div>
                </div>

                <div class="flex flex-wrap gap-4">
                    <label class="flex-1">
                        <input type="radio" name="type" value="home" checked class="hidden peer">
                        <div class="text-center py-3 rounded-2xl bg-gray-50 peer-checked:bg-black peer-checked:text-white transition-all cursor-pointer font-black text-[10px] uppercase tracking-widest border-2 border-transparent peer-checked:border-black">Home</div>
                    </label>
                    <label class="flex-1">
                        <input type="radio" name="type" value="office" class="hidden peer">
                        <div class="text-center py-3 rounded-2xl bg-gray-50 peer-checked:bg-black peer-checked:text-white transition-all cursor-pointer font-black text-[10px] uppercase tracking-widest border-2 border-transparent peer-checked:border-black">Office</div>
                    </label>
                    <label class="flex-1">
                        <input type="radio" name="type" value="other" class="hidden peer">
                        <div class="text-center py-3 rounded-2xl bg-gray-50 peer-checked:bg-black peer-checked:text-white transition-all cursor-pointer font-black text-[10px] uppercase tracking-widest border-2 border-transparent peer-checked:border-black">Other</div>
                    </label>
                </div>

                <div class="flex items-center gap-3 ml-1">
                    <input type="checkbox" name="is_default" id="is_default" class="w-5 h-5 rounded-lg border-gray-200 text-pink-600 focus:ring-pink-600">
                    <label for="is_default" class="text-xs font-bold text-gray-500">Set as default delivery address</label>
                </div>

                <button type="submit" class="w-full bg-black hover:bg-pink-600 text-white py-5 rounded-[1.5rem] font-black text-sm uppercase tracking-[0.2em] shadow-xl shadow-black/10 transition-all duration-300 mt-4">
                    Save Address
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function openAddressModal() {
    document.getElementById('addressModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeAddressModal() {
    document.getElementById('addressModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}
</script>
@endsection
