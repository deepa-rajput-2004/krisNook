@extends('admin.layout')

@section('content')

<div class="max-w-7xl mx-auto">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Category Management</h1>
            <p class="text-gray-500 mt-1">Create, update, and manage your product categories.</p>
        </div>

        <button onclick="openModal()" 
            class="bg-black hover:bg-gray-900 text-white px-5 py-2 rounded-lg font-medium flex items-center gap-2">
            <span class="text-lg">+</span> Add Category
        </button>
    </div>

    <!-- Category Table -->
    <div class="bg-white shadow rounded-xl overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Image</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-16 py-4 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse($categories as $category)
                    <tr>
                        <td class="px-6 py-4">{{ $category->id }}</td>

                        <td class="px-6 py-4">
                            @if($category->image)
                                <img src="{{ asset($category->image) }}" class="w-12 h-12 object-cover rounded">
                            @else
                                <span class="text-gray-400 text-sm">No Image</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 font-medium">{{ $category->name }}</td>

                        <td class="px-6 py-4">
                            @if($category->status)
                                <span class="text-green-600 text-sm font-medium">Active</span>
                            @else
                                <span class="text-red-500 text-sm font-medium">Inactive</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-right flex justify-end gap-2">
                            <!-- EDIT BUTTON -->
                            <button type="button"
                                class="editBtn bg-blue-500 text-white px-3 py-1 rounded"
                                data-id="{{ $category->id }}"
                                data-name="{{ $category->name }}"
                                data-image="{{ asset($category->image) }}"
                                data-status="{{ $category->status }}">
                                Edit
                            </button>

                            <!-- DELETE BUTTON -->
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this category?');">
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
                        <td colspan="5" class="text-center py-6 text-gray-400">No categories found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<!-- ADD CATEGORY MODAL -->
<div id="categoryModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded-xl shadow-lg p-6">
        <h2 class="text-xl font-semibold mb-4">Create Category</h2>

        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Category Name</label>
                <input type="text" name="name" required class="w-full border rounded-md px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Category Image</label>
                <div class="relative w-40">
                    <img id="imagePreview" class="hidden w-40 h-40 object-cover rounded-lg border">
                    <button type="button" id="removeImage" class="hidden absolute top-1 right-1 bg-black text-white rounded-full w-6 h-6 flex items-center justify-center text-xs">✕</button>
                    <label id="uploadLabel" class="w-40 h-40 border-2 border-dashed rounded-lg flex items-center justify-center cursor-pointer text-gray-400">
                        Upload Image
                        <input type="file" name="image" id="imageInput" accept="image/*" class="hidden">
                    </label>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Status</label>
                <select name="status" class="w-full border rounded-md px-3 py-2">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal()" class="px-4 py-2 border rounded-md">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-black text-white rounded-md">Save Category</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT CATEGORY MODAL -->
<div id="editCategoryModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded-xl shadow-lg p-6">
        <h2 class="text-xl font-semibold mb-4">Edit Category</h2>

        <form id="editCategoryForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Category Name</label>
                <input type="text" name="name" id="editCategoryName" required class="w-full border rounded-md px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Category Image</label>
                <input type="file" name="image" id="editCategoryImage" accept="image/*" class="w-full border rounded-md px-3 py-2">
                <div class="mt-2">
                    <img id="currentCategoryImage" class="w-24 h-24 object-cover rounded-lg border">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Status</label>
                <select name="status" id="editCategoryStatus" class="w-full border rounded-md px-3 py-2">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeEditCategoryModal()" class="px-4 py-2 border rounded-md">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-black text-white rounded-md">Update Category</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Modal functions
    function openModal() {
        let modal = document.getElementById('categoryModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        let modal = document.getElementById('categoryModal');
        modal.classList.add('hidden');
    }

    function closeEditCategoryModal() {
        let modal = document.getElementById('editCategoryModal');
        modal.classList.add('hidden');
    }

    // Edit button click
    document.querySelectorAll('.editBtn').forEach(button => {
        button.addEventListener('click', function() {
            let id = this.dataset.id;
            let name = this.dataset.name;
            let image = this.dataset.image;
            let status = this.dataset.status;

            document.getElementById('editCategoryName').value = name;
            document.getElementById('currentCategoryImage').src = image;
            document.getElementById('editCategoryStatus').value = status;

            document.getElementById('editCategoryForm').action = `/admin/categories/${id}`;

            let modal = document.getElementById('editCategoryModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });

    // Image preview for Add Category
    let imageInput = document.getElementById('imageInput');
    let imagePreview = document.getElementById('imagePreview');
    let removeImage = document.getElementById('removeImage');
    let uploadLabel = document.getElementById('uploadLabel');

    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if(file){
            const reader = new FileReader();
            reader.onload = function(e){
                imagePreview.src = e.target.result;
                imagePreview.classList.remove('hidden');
                removeImage.classList.remove('hidden');
                uploadLabel.classList.add('hidden');
            }
            reader.readAsDataURL(file);
        }
    });

    removeImage.addEventListener('click', function(){
        imageInput.value = "";
        imagePreview.src = "";
        imagePreview.classList.add('hidden');
        removeImage.classList.add('hidden');
        uploadLabel.classList.remove('hidden');
    });
</script>

@endsection