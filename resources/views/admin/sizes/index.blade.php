@extends('admin.layout')

@section('content')

<div class="max-w-7xl mx-auto">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Size Management</h1>
            <p class="text-gray-500 mt-1">Create, update, and manage your product sizes.</p>
        </div>

        <button onclick="openModal()" 
            class="bg-black hover:bg-gray-900 text-white px-5 py-2 rounded-lg font-medium flex items-center gap-2">
            <span class="text-lg">+</span> Add Size
        </button>
    </div>

    <!-- Size Table -->
    <div class="bg-white shadow rounded-xl overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-16 py-4 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse($sizes as $size)
                    <tr>
                        <td class="px-6 py-4">{{ $size->id }}</td>

                        <td class="px-6 py-4 font-medium">{{ $size->name }}</td>

                        <td class="px-6 py-4">
                            @if($size->is_active)
                                <span class="text-green-600 text-sm font-medium">Active</span>
                            @else
                                <span class="text-red-500 text-sm font-medium">Inactive</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-right flex justify-end gap-2">
                            <!-- EDIT BUTTON -->
                            <button type="button"
                                class="editBtn bg-blue-500 text-white px-3 py-1 rounded"
                                data-id="{{ $size->id }}"
                                data-name="{{ $size->name }}"
                                data-status="{{ $size->is_active }}">
                                Edit
                            </button>

                            <!-- DELETE BUTTON -->
                            <form action="{{ route('admin.sizes.destroy', $size->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this size?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-6 text-gray-400">No sizes found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<!-- ADD SIZE MODAL -->
<div id="sizeModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded-xl shadow-lg p-6">
        <h2 class="text-xl font-semibold mb-4">Create Size</h2>

        <form action="{{ route('admin.sizes.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Size Name</label>
                <input type="text" name="name" required class="w-full border rounded-md px-3 py-2" placeholder="e.g. S, M, L, XL or 1, 2, 3">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Status</label>
                <select name="is_active" class="w-full border rounded-md px-3 py-2">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal()" class="px-4 py-2 border rounded-md">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-black text-white rounded-md">Save Size</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT SIZE MODAL -->
<div id="editSizeModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded-xl shadow-lg p-6">
        <h2 class="text-xl font-semibold mb-4">Edit Size</h2>

        <form id="editSizeForm" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Size Name</label>
                <input type="text" name="name" id="editSizeName" required class="w-full border rounded-md px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Status</label>
                <select name="is_active" id="editSizeStatus" class="w-full border rounded-md px-3 py-2">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeEditSizeModal()" class="px-4 py-2 border rounded-md">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-black text-white rounded-md">Update Size</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Modal functions
    function openModal() {
        let modal = document.getElementById('sizeModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        let modal = document.getElementById('sizeModal');
        modal.classList.add('hidden');
    }

    function closeEditSizeModal() {
        let modal = document.getElementById('editSizeModal');
        modal.classList.add('hidden');
    }

    // Edit button click
    document.querySelectorAll('.editBtn').forEach(button => {
        button.addEventListener('click', function() {
            let id = this.dataset.id;
            let name = this.dataset.name;
            let status = this.dataset.status;

            document.getElementById('editSizeName').value = name;
            document.getElementById('editSizeStatus').value = status;

            document.getElementById('editSizeForm').action = `/admin/sizes/${id}`;

            let modal = document.getElementById('editSizeModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });
</script>

@endsection
