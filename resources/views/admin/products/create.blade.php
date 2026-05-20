@extends('admin.layout')

@section('content')

<div class="max-w-7xl mx-auto py-6">

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<!-- Header -->
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-semibold">Add New Product</h1>
        <p class="text-gray-500 text-sm">Expand your fragrance collection with a new scent.</p>
    </div>

    <div class="flex gap-3">
        <a href="{{ route('admin.products.index') }}"
           class="px-4 py-2 border rounded-lg text-gray-600 hover:bg-gray-50">
           Discard
        </a>

        <button type="submit"
            class="bg-black text-white px-5 py-2 rounded-lg hover:bg-gray-800 transition">
            Publish Product
        </button>
    </div>
</div>

<div class="grid grid-cols-3 gap-6">

    <!-- LEFT SIDE -->
    <div class="col-span-2 space-y-6">

        <!-- Basic Info -->
        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="font-semibold mb-4">Basic Information</h2>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Perfume Name</label>
                <input type="text" name="name"
                    class="w-full border rounded-lg px-3 py-2">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Brand</label>
                    <input type="text" name="brand" class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">SKU</label>
                    <input type="text" name="sku" class="w-full border rounded-lg px-3 py-2">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Short Description</label>
                <textarea name="short_description" class="w-full border rounded-lg px-3 py-2 h-24"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Description</label>
                <textarea name="description" class="w-full border rounded-lg px-3 py-2 h-40"></textarea>
            </div>
        </div>

        <!-- Product Images Section -->
        <div class="bg-white p-6 rounded-2xl shadow">

            <h2 class="font-semibold mb-6">Product Images</h2>

            <!-- Main Image -->
            <label class="block text-sm font-medium mb-2">Main Image</label>
            <div class="grid grid-cols-2 gap-6 mb-6">
                <div class="border rounded-xl h-48 flex items-center justify-center bg-gray-50">
                    <img id="mainImagePreview" class="h-full object-cover rounded-xl hidden">
                    <span id="mainImagePlaceholder" class="text-gray-400 text-sm">No image uploaded</span>
                </div>

                <label class="border-2 border-dashed rounded-xl h-48 flex flex-col items-center justify-center text-gray-500 cursor-pointer hover:border-purple-400 transition">
                    <input type="file" name="main_image" id="mainImageInput" class="hidden" accept="image/*">
                    <div class="text-center">
                        <div class="text-3xl mb-2">☁️</div>
                        <p class="font-medium">Upload Main Image</p>
                        <p class="text-xs text-gray-400 mt-1">SVG, PNG, JPG or GIF (max. 2MB)</p>
                    </div>
                </label>
            </div>

            <!-- Hover Image -->
            <label class="block text-sm font-medium mb-2">Hover Image</label>
            <div class="grid grid-cols-2 gap-6 mb-6">
                <div class="border rounded-xl h-48 flex items-center justify-center bg-gray-50">
                    <img id="hoverImagePreview" class="h-full object-cover rounded-xl hidden">
                    <span id="hoverImagePlaceholder" class="text-gray-400 text-sm">No image uploaded</span>
                </div>

                <label class="border-2 border-dashed rounded-xl h-48 flex flex-col items-center justify-center text-gray-500 cursor-pointer hover:border-purple-400 transition">
                    <input type="file" name="hover_image" id="hoverImageInput" class="hidden" accept="image/*">
                    <div class="text-center">
                        <div class="text-3xl mb-2">🖼️</div>
                        <p class="font-medium">Upload Hover Image</p>
                        <p class="text-xs text-gray-400 mt-1">SVG, PNG, JPG or GIF (max. 2MB)</p>
                    </div>
                </label>
            </div>

            <!-- Gallery Images -->
            <label class="block text-sm font-medium mb-2">Gallery Images</label>

                <div class="grid grid-cols-2 gap-6">

                    <!-- Preview -->
                    <div id="galleryPreview"
                        class="border rounded-xl h-48 p-3 flex flex-wrap gap-2 overflow-y-auto bg-gray-50">
                        <span class="text-gray-400 text-sm">No images selected</span>
                    </div>

                    <!-- Upload -->
                    <label for="galleryInput"
                        class="border-2 border-dashed rounded-xl h-48 flex flex-col items-center justify-center text-gray-500 cursor-pointer hover:border-purple-400 transition">

                        <input type="file"
                            name="gallery_images[]"
                            id="galleryInput"
                            class="hidden"
                            multiple
                            accept="image/*">

                        <div class="text-center">
                            <div class="text-3xl mb-2">☁️</div>
                            <p class="font-medium">Upload Gallery</p>
                            <p class="text-xs text-gray-400 mt-1">Select Multiple Images</p>
                        </div>

                    </label>

                </div>
        </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="space-y-6">
        <!-- Pricing -->
        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="font-semibold mb-4">Pricing</h2>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Base Price (₹)</label>
                <input type="number" name="price" class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Discounted Price (₹)</label>
                <input type="number" name="discount_price" class="w-full border rounded-lg px-3 py-2">
            </div>
        </div>

        <!-- Organization -->
        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="font-semibold mb-4">Organization</h2>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Status</label>
                <select name="status" class="w-full border rounded-lg px-3 py-2">
                    <option value="publish">Published</option>
                    <option value="draft">Draft</option>
                </select>
            </div>

            <!-- Category -->
            <div class="mb-4">
                <label>Category</label>
                <select name="category_id" class="border p-2 w-full">
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Collection Dropdown -->
            <div class="mb-4">
                <label>Collections</label>
                <select name="collection_id" class="w-full border rounded p-2" id="collection-dropdown">
                    <option value="">Select Collection</option>
                    @foreach($collections as $collection)
                        <option value="{{ $collection->id }}">{{ $collection->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Tags</label>
                <input type="text" name="tags" class="w-full border rounded-lg px-3 py-2">
            </div>
        </div>

        <!-- Sizes Selection -->
        <div class="bg-white p-6 rounded-xl shadow mt-6">
            <h2 class="font-semibold mb-4">Sizes & Prices</h2>
            <div class="space-y-4">
                @foreach($sizes as $size)
                    <div class="flex items-center gap-4 p-2 border rounded hover:bg-gray-50">
                        <label class="flex items-center space-x-2 cursor-pointer min-w-[120px]">
                            <input type="checkbox" name="sizes[]" value="{{ $size->id }}" class="rounded text-black focus:ring-black">
                            <span class="text-sm font-medium text-gray-700">{{ $size->name }}</span>
                        </label>
                        <div class="flex-1">
                            <input type="number" step="0.01" name="size_prices[{{ $size->id }}]" 
                                   placeholder="Price for {{ $size->name }} (₹)" 
                                   class="w-full border rounded-lg px-3 py-1 text-sm">
                        </div>
                    </div>
                @endforeach
            </div>
            @if($sizes->isEmpty())
                <p class="text-gray-400 text-sm">No sizes available. <a href="{{ route('admin.sizes.index') }}" class="text-blue-500 underline">Create sizes first.</a></p>
            @endif
        </div>
    </div>
</div>

</form>
</div>

<!-- Image Preview Script -->
<script>

// ==============================
// MAIN & HOVER IMAGE PREVIEW
// ==============================
function setupPreview(inputId, previewId, placeholderId){

    const input = document.getElementById(inputId);

    input.addEventListener('change', function(e){

        const file = e.target.files[0];
        if(!file) return;

        const reader = new FileReader();

        reader.onload = function(event){

            const preview = document.getElementById(previewId);

            preview.src = event.target.result;
            preview.classList.remove('hidden');

            const placeholder = document.getElementById(placeholderId);
            if(placeholder) placeholder.remove();

        }

        reader.readAsDataURL(file);

    });

}

setupPreview('mainImageInput', 'mainImagePreview', 'mainImagePlaceholder');
setupPreview('hoverImageInput', 'hoverImagePreview', 'hoverImagePlaceholder');


// ==============================
// GALLERY PREVIEW + DELETE
// ==============================

const galleryInput = document.getElementById("galleryInput");
const previewContainer = document.getElementById("galleryPreview");

let filesArray = [];

galleryInput.addEventListener("change", function(e){

    const files = Array.from(e.target.files);

    files.forEach(file => {

        filesArray.push(file);

        const reader = new FileReader();

        reader.onload = function(event){

            previewContainer.querySelectorAll("span").forEach(el => el.remove());

            const imgBox = document.createElement("div");
            imgBox.className = "relative w-20 h-20";

            imgBox.innerHTML = `
                <img src="${event.target.result}" class="w-20 h-20 object-cover rounded border">

                <button type="button"
                    class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs">
                    ✕
                </button>
            `;

            const deleteBtn = imgBox.querySelector("button");

            deleteBtn.addEventListener("click", function(){

                const index = Array.from(previewContainer.children).indexOf(imgBox);

                filesArray.splice(index,1);

                imgBox.remove();

                updateFiles();

                if(filesArray.length === 0){
                    previewContainer.innerHTML =
                    '<span class="text-gray-400 text-sm">No images selected</span>';
                }

            });

            previewContainer.appendChild(imgBox);

        }

        reader.readAsDataURL(file);

    });

    updateFiles();

});


function updateFiles(){

    const dataTransfer = new DataTransfer();

    filesArray.forEach(file => {
        dataTransfer.items.add(file);
    });

    galleryInput.files = dataTransfer.files;

}

</script>

@endsection