@extends('admin.layout')

@section('content')

<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Collection Management</h1>
            <p class="text-gray-500 mt-1">Create, update, and manage your product collections.</p>
        </div>

        <button onclick="openModal()" 
            class="bg-black hover:bg-gray-900 text-white px-5 py-2 rounded-lg font-medium flex items-center gap-2">
            <span class="text-lg">+</span> Add Collection
        </button>
    </div>

    <!-- Collection Table -->
    <div class="bg-white shadow rounded-xl overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($collections as $collection)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-5">#{{$collection->id}}</td>
                        <td class="px-6 py-5 font-semibold">{{$collection->name}}</td>
                        <td class="px-6 py-5">
                            @if($collection->status == 1)
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">Active</span>
                            @else
                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">Inactive</span>
                            @endif
                        </td>
                        <td class="px-6 py-5 text-right flex justify-end gap-3">
                            <!-- Edit Button -->
                            <button onclick="openEditModal({{ $collection->id }}, '{{ $collection->name }}', {{ $collection->status }})"
                                    class="text-blue-600 hover:text-blue-800">✏️
                            </button>

                            <!-- Delete Form -->
                            <form action="{{ route('admin.collections.destroy', $collection->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Delete this collection?')" class="text-red-600 hover:text-red-800">
                                    🗑️
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-6 text-gray-500">
                            No collections found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Collection Modal -->
<div id="categoryModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded-xl shadow-lg p-6">
        <h2 class="text-xl font-semibold mb-4">Create Collection</h2>

        <form action="{{ route('admin.collections.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Collection Name</label>
                <input type="text" name="name" required
                    class="w-full border rounded-md px-3 py-2 focus:ring-2 focus:ring-black">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Status</label>
                <select name="status" class="w-full border rounded-md px-3 py-2 focus:ring-2 focus:ring-black">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal()" class="px-4 py-2 border rounded-md">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-black text-white rounded-md">Save Collection</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Collection Modal -->
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded-xl shadow-lg p-6">
        <h2 class="text-xl font-semibold mb-4">Edit Collection</h2>

        <form id="editForm" method="POST">
            @csrf
             @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Collection Name</label>
                <input type="text" name="name" id="editName" required
                       class="w-full border rounded-md px-3 py-2 focus:ring-2 focus:ring-black">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Status</label>
                <select name="status" id="editStatus" class="w-full border rounded-md px-3 py-2 focus:ring-2 focus:ring-black">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 border rounded-md">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-black text-white rounded-md">Update Collection</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Add Modal
    function openModal() {
        const modal = document.getElementById('categoryModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        const modal = document.getElementById('categoryModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('categoryModal').addEventListener('click', function(e) {
        if(e.target === this) closeModal();
    });

    // Edit Modal
    function openEditModal(id, name, status) {
    const modal = document.getElementById('editModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');

    // Correct resource route
    const form = document.getElementById('editForm');
    form.action = `/admin/collections/${id}`;

    // Fill values
    document.getElementById('editName').value = name;
    document.getElementById('editStatus').value = status;
}

    function closeEditModal() {
        const modal = document.getElementById('editModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('editModal').addEventListener('click', function(e) {
        if(e.target === this) closeEditModal();
    });
</script>

@endsection