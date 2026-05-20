@extends('site.user.layout')

@section('user_content')
<div class="space-y-8">
    
    <!-- Personal Information -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-8 border-b border-gray-100 flex justify-between items-center">
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Personal Information</h2>
                <p class="text-sm text-gray-400 font-medium">Manage your profile details</p>
            </div>
            <button onclick="openProfileModal()" class="bg-gray-50 hover:bg-gray-100 text-gray-600 px-6 py-2 rounded-xl text-sm font-bold transition-all duration-300">
                Edit Profile
            </button>
        </div>
        <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-1">
                <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Full Name</p>
                <p class="text-sm font-bold text-gray-900">{{ Auth::user()->name }}</p>
            </div>
            <div class="space-y-1">
                <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Email Address</p>
                <p class="text-sm font-bold text-gray-900">{{ Auth::user()->email }}</p>
            </div>
            <div class="space-y-1">
                <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Member Since</p>
                <p class="text-sm font-bold text-gray-900">{{ Auth::user()->created_at->format('M d, Y') }}</p>
            </div>
            <div class="space-y-1">
                <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Phone Number</p>
                <p class="text-sm font-bold text-gray-900">{{ Auth::user()->phone ?? 'Not provided' }}</p>
            </div>
        </div>
    </div>

    <!-- Address Management -->
    <div id="addresses" class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-8 border-b border-gray-100 flex justify-between items-center">
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Saved Addresses</h2>
                <p class="text-sm text-gray-400 font-medium">Manage your shipping destinations</p>
            </div>
            <button onclick="openAddressModal()" class="bg-black hover:bg-pink-600 text-white px-6 py-2 rounded-xl text-sm font-bold transition-all duration-300">
                + Add New
            </button>
        </div>
        <div class="p-8">
            @if($addresses->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($addresses as $address)
                        <div class="relative border-2 {{ $address->is_default ? 'border-pink-600 bg-pink-50/10' : 'border-gray-100' }} rounded-2xl p-6 transition-all duration-300">
                            @if($address->is_default)
                                <span class="absolute top-4 right-4 bg-pink-600 text-white text-[10px] font-black px-2 py-1 rounded-lg uppercase tracking-widest">Default</span>
                            @endif
                            
                            <div class="space-y-4">
                                <div>
                                    <span class="text-[10px] font-black uppercase tracking-widest text-gray-400 bg-gray-100 px-2 py-1 rounded-md">{{ $address->type }}</span>
                                    <h4 class="text-lg font-black text-gray-900 mt-2">{{ $address->full_name }}</h4>
                                    <p class="text-sm text-gray-500 font-bold">{{ $address->phone }}</p>
                                </div>
                                
                                <div class="text-sm text-gray-600 leading-relaxed font-medium">
                                    {{ $address->address_line1 }}<br>
                                    @if($address->address_line2) {{ $address->address_line2 }}<br> @endif
                                    {{ $address->city }}, {{ $address->state }} - {{ $address->pincode }}
                                </div>

                                <div class="flex items-center gap-4 pt-2">
                                    @if(!$address->is_default)
                                        <form action="{{ route('address.default', $address->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-xs font-black text-pink-600 hover:underline uppercase tracking-widest">Set as Default</button>
                                        </form>
                                    @endif
                                    <form action="{{ route('address.destroy', $address->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-black text-red-400 hover:text-red-600 uppercase tracking-widest">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="border-2 border-dashed border-gray-100 rounded-2xl p-12 text-center">
                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-feather="map-pin" class="w-6 h-6 text-gray-300"></i>
                    </div>
                    <p class="text-sm text-gray-400 font-medium">You haven't saved any addresses yet.</p>
                </div>
            @endif
        </div>
    </div>

</div>

<!-- Profile Modal -->
<div id="profileModal" class="fixed inset-0 z-[100] hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeProfileModal()"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-xl px-6">
        <div class="bg-white rounded-[2.5rem] shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-300">
            <div class="p-8 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <div>
                    <h3 class="text-2xl font-black text-gray-900 tracking-tight">Edit Profile</h3>
                    <p class="text-sm text-gray-400 font-medium">Update your personal information</p>
                </div>
                <button onclick="closeProfileModal()" class="w-10 h-10 rounded-full hover:bg-white flex items-center justify-center transition-colors">
                    <i data-feather="x" class="w-5 h-5"></i>
                </button>
            </div>
            
            <form action="{{ route('profile.update') }}" method="POST" class="p-8 space-y-6">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Full Name</label>
                        <input type="text" name="name" value="{{ Auth::user()->name }}" required class="w-full px-5 py-3.5 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-pink-600 font-bold text-sm">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Phone Number</label>
                        <input type="text" name="phone" value="{{ Auth::user()->phone }}" class="w-full px-5 py-3.5 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-pink-600 font-bold text-sm" placeholder="e.g. 9876543210">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Email Address</label>
                    <input type="email" name="email" value="{{ Auth::user()->email }}" required class="w-full px-5 py-3.5 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-pink-600 font-bold text-sm">
                </div>

                <div class="pt-4 border-t border-gray-100 space-y-6">
                    <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Change Password (Leave blank to keep current)</p>
                    
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Current Password</label>
                        <input type="password" name="current_password" class="w-full px-5 py-3.5 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-pink-600 font-bold text-sm">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">New Password</label>
                            <input type="password" name="new_password" class="w-full px-5 py-3.5 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-pink-600 font-bold text-sm">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 ml-1">Confirm New Password</label>
                            <input type="password" name="new_password_confirmation" class="w-full px-5 py-3.5 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-pink-600 font-bold text-sm">
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-black hover:bg-pink-600 text-white py-5 rounded-[1.5rem] font-black text-sm uppercase tracking-[0.2em] shadow-xl shadow-black/10 transition-all duration-300 mt-4">
                    Update Profile
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Address Modal -->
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
function openProfileModal() {
    document.getElementById('profileModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeProfileModal() {
    document.getElementById('profileModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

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
