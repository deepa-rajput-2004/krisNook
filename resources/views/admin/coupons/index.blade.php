@extends('admin.layout')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">Coupon Management</h1>
        <button onclick="document.getElementById('addCouponModal').classList.remove('hidden')" class="bg-black text-white px-4 py-2 rounded-lg">Add New Coupon</button>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Value</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Min Order</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expiry</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($coupons as $coupon)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap font-bold">{{ $coupon->code }}</td>
                    <td class="px-6 py-4 whitespace-nowrap uppercase">{{ $coupon->type }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $coupon->type == 'percent' ? $coupon->value.'%' : '₹'.$coupon->value }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">₹{{ $coupon->min_order_amount }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $coupon->expiry_date ?? 'N/A' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <form action="{{ route('admin.coupons.toggle', $coupon->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-2 py-1 text-xs rounded-full {{ $coupon->status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $coupon->status ? 'Active' : 'Inactive' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap flex gap-2">
                        <button onclick="editCoupon({{ json_encode($coupon) }})" class="text-blue-600 hover:text-blue-900">Edit</button>
                        <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" onsubmit="return confirm('Delete this coupon?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-6 py-4">
            {{ $coupons->links() }}
        </div>
    </div>
</div>

<!-- Add Modal -->
<div id="addCouponModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg w-full max-w-md">
        <h2 class="text-xl font-bold mb-4">Add New Coupon</h2>
        <form action="{{ route('admin.coupons.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700">Code</label>
                <input type="text" name="code" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Type</label>
                    <select name="type" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                        <option value="fixed">Fixed</option>
                        <option value="percent">Percent</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Value</label>
                    <input type="number" name="value" step="0.01" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Min Order Amount</label>
                <input type="number" name="min_order_amount" step="0.01" value="0" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Expiry Date</label>
                <input type="date" name="expiry_date" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('addCouponModal').classList.add('hidden')" class="px-4 py-2 text-gray-600">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-black text-white rounded-lg">Save</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editCouponModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg w-full max-w-md">
        <h2 class="text-xl font-bold mb-4">Edit Coupon</h2>
        <form id="editForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700">Code</label>
                <input type="text" name="code" id="edit_code" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Type</label>
                    <select name="type" id="edit_type" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                        <option value="fixed">Fixed</option>
                        <option value="percent">Percent</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Value</label>
                    <input type="number" name="value" id="edit_value" step="0.01" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Min Order Amount</label>
                <input type="number" name="min_order_amount" id="edit_min_order" step="0.01" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Expiry Date</label>
                <input type="date" name="expiry_date" id="edit_expiry" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('editCouponModal').classList.add('hidden')" class="px-4 py-2 text-gray-600">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-black text-white rounded-lg">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
function editCoupon(coupon) {
    document.getElementById('editForm').action = `/admin/coupons/${coupon.id}`;
    document.getElementById('edit_code').value = coupon.code;
    document.getElementById('edit_type').value = coupon.type;
    document.getElementById('edit_value').value = coupon.value;
    document.getElementById('edit_min_order').value = coupon.min_order_amount;
    document.getElementById('edit_expiry').value = coupon.expiry_date;
    document.getElementById('editCouponModal').classList.remove('hidden');
}
</script>
@endsection
