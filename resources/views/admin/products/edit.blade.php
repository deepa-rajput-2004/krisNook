@extends('admin.layout')
 @section('content')

<div class="max-w-7xl mx-auto py-6">
    <form
        action="{{ route('admin.products.update', $product->id) }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf @method('PUT')
        <!-- Important for update -->

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-semibold">Edit Product</h1>
                <p class="text-gray-500 text-sm">
                    Update your fragrance collection details.
                </p>
            </div>

            <div class="flex gap-3">
                <a
                    href="{{ route('admin.products.index') }}"
                    class="px-4 py-2 border rounded-lg text-gray-600 hover:bg-gray-50"
                >
                    Discard
                </a>

                <button
                    type="submit"
                    class="bg-black text-white px-5 py-2 rounded-lg hover:bg-gray-800 transition"
                >
                    Update Product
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
                        <label class="block text-sm font-medium mb-1"
                            >Perfume Name</label
                        >
                        <input
                            type="text"
                            name="name"
                            value="{{ $product->name }}"
                            class="w-full border rounded-lg px-3 py-2"
                        />
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium mb-1"
                                >Brand</label
                            >
                            <input
                                type="text"
                                name="brand"
                                value="{{ $product->brand }}"
                                class="w-full border rounded-lg px-3 py-2"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1"
                                >SKU</label
                            >
                            <input
                                type="text"
                                name="sku"
                                value="{{ $product->sku }}"
                                class="w-full border rounded-lg px-3 py-2"
                            />
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1"
                            >Short Description</label
                        >
                        <textarea
                            name="short_description"
                            class="w-full border rounded-lg px-3 py-2 h-24"
                        >
{{ $product->short_description }}</textarea
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1"
                            >Description</label
                        >
                        <textarea
                            name="description"
                            class="w-full border rounded-lg px-3 py-2 h-40"
                        >
{{ $product->description }}</textarea
                        >
                    </div>
                </div>

                <!-- Product Images Section -->
                <div class="bg-white p-6 rounded-2xl shadow">
                    <h2 class="font-semibold mb-6">Product Images</h2>

                    <!-- Main Image -->
                    <label class="block text-sm font-medium mb-2"
                        >Main Image</label
                    >
                    <div class="grid grid-cols-2 gap-6 mb-6">
                        <div
                            class="border rounded-xl h-48 flex items-center justify-center bg-gray-50"
                        >
                            @if($product->main_image)
                            <img
                                id="mainImagePreview"
                                src="{{ asset('storage/'.$product->main_image) }}"
                                class="h-full object-cover rounded-xl"
                            />
                            @else
                            <span
                                id="mainImagePlaceholder"
                                class="text-gray-400 text-sm"
                                >No image uploaded</span
                            >
                            @endif
                        </div>

                        <label
                            class="border-2 border-dashed rounded-xl h-48 flex flex-col items-center justify-center text-gray-500 cursor-pointer hover:border-purple-400 transition"
                        >
                            <input
                                type="file"
                                name="main_image"
                                id="mainImageInput"
                                class="hidden"
                                accept="image/*"
                            />
                            <div class="text-center">
                                <div class="text-3xl mb-2">☁️</div>
                                <p class="font-medium">Upload Main Image</p>
                                <p class="text-xs text-gray-400 mt-1">
                                    SVG, PNG, JPG or GIF (max. 2MB)
                                </p>
                            </div>
                        </label>
                    </div>

                    <!-- Hover Image -->
                    <label class="block text-sm font-medium mb-2"
                        >Hover Image</label
                    >
                    <div class="grid grid-cols-2 gap-6 mb-6">
                        <div
                            class="border rounded-xl h-48 flex items-center justify-center bg-gray-50"
                        >
                            @if($product->hover_image)
                            <img
                                id="hoverImagePreview"
                                src="{{ asset('storage/'.$product->hover_image) }}"
                                class="h-full object-cover rounded-xl"
                            />
                            @else
                            <span
                                id="hoverImagePlaceholder"
                                class="text-gray-400 text-sm"
                                >No image uploaded</span
                            >
                            @endif
                        </div>

                        <label
                            class="border-2 border-dashed rounded-xl h-48 flex flex-col items-center justify-center text-gray-500 cursor-pointer hover:border-purple-400 transition"
                        >
                            <input
                                type="file"
                                name="hover_image"
                                id="hoverImageInput"
                                class="hidden"
                                accept="image/*"
                            />
                            <div class="text-center">
                                <div class="text-3xl mb-2">🖼️</div>
                                <p class="font-medium">Upload Hover Image</p>
                                <p class="text-xs text-gray-400 mt-1">
                                    SVG, PNG, JPG or GIF (max. 2MB)
                                </p>
                            </div>
                        </label>
                    </div>

                    <!-- Gallery Images -->
                    <label class="block text-sm font-medium mb-2"
                        >Gallery Images</label
                    >
                    <div class="grid grid-cols-2 gap-6">
                        <!-- Gallery Preview -->
    <div id="galleryPreview" class="border rounded-xl h-48 p-3 flex flex-wrap gap-2 overflow-y-auto bg-gray-50">
        @if(!empty($product->gallery_images))
            @foreach($product->gallery_images as $image)
                <div class="relative w-20 h-20">
                    <img src="{{ asset('storage/'.$image) }}" class="h-20 w-20 object-cover rounded border">
                    <button type="button" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs delete-existing-image" data-image="{{ $image }}">✕</button>
                </div>
            @endforeach
        @else
            <span class="text-gray-400 text-sm">No images selected</span>
        @endif
    </div>

                       <input type="hidden" name="gallery_delete" id="deleteGalleryImages">
                        <label
                            for="galleryInput"
                            class="border-2 border-dashed rounded-xl h-48 flex flex-col items-center justify-center text-gray-500 cursor-pointer hover:border-purple-400 transition"
                        >
                            <input
                                type="file"
                                name="gallery_images[]"
                                id="galleryInput"
                                class="hidden"
                                multiple
                                accept="image/*"
                            />
                            <div class="text-center">
                                <div class="text-3xl mb-2">☁️</div>
                                <p class="font-medium">Upload Gallery</p>
                                <p class="text-xs text-gray-400 mt-1">
                                    Select Multiple Images
                                </p>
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
                        <label class="block text-sm font-medium mb-1"
                            >Base Price (₹)</label
                        >
                        <input
                            type="number"
                            name="price"
                            value="{{ $product->price }}"
                            class="w-full border rounded-lg px-3 py-2"
                        />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1"
                            >Discounted Price (₹)</label
                        >
                        <input
                            type="number"
                            name="discount_price"
                            value="{{ $product->discount_price }}"
                            class="w-full border rounded-lg px-3 py-2"
                        />
                    </div>
                </div>

                <!-- Organization -->
                <div class="bg-white p-6 rounded-xl shadow">
                    <h2 class="font-semibold mb-4">Organization</h2>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1"
                            >Status</label
                        >
                        <select
                            name="status"
                            class="w-full border rounded-lg px-3 py-2"
                        >
                            <option value="publish" {{ $product->
                                status=='publish'?'selected':'' }}>Published
                            </option>
                            <option value="draft" {{ $product->
                                status=='draft'?'selected':'' }}>Draft
                            </option>
                        </select>
                    </div>

                    <!-- Category -->
                    <div class="mb-4">
                        <label>Category</label>
                        <select name="category_id" class="border p-2 w-full">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $product->
                                category_id==$category->id?'selected':'' }}> {{
                                $category->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Collection Dropdown -->
                    <div class="mb-4">
                        <label>Collections</label>
                        <select name="collection_id" class="w-full border rounded p-2" id="collection-dropdown">
                            <option value="">Select Collection</option>
                            @foreach($collections as $collection)
                            <option value="{{ $collection->id }}" {{ $product->
                                collection_id==$collection->id ? 'selected' : '' }}> {{ $collection->name }}
                            </option>
                            @endforeach
                        </select>

                       
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Tags</label                        >
                        <input
                            type="text"
                            name="tags"
                            value="{{ $product->tags }}"
                            class="w-full border rounded-lg px-3 py-2"
                        />
                    </div>
                </div>

                <!-- Sizes Selection -->
                <div class="bg-white p-6 rounded-xl shadow mt-6">
                    <h2 class="font-semibold mb-4">Sizes & Prices</h2>
                    <div class="space-y-4">
                        @php
                            $selectedSizes = $product->sizes->pluck('id')->toArray();
                            $sizePrices = $product->sizes->pluck('pivot.price', 'id')->toArray();
                        @endphp
                        @foreach($sizes as $size)
                            <div class="flex items-center gap-4 p-2 border rounded hover:bg-gray-50">
                                <label class="flex items-center space-x-2 cursor-pointer min-w-[120px]">
                                    <input type="checkbox" name="sizes[]" value="{{ $size->id }}" 
                                        {{ in_array($size->id, $selectedSizes) ? 'checked' : '' }}
                                        class="rounded text-black focus:ring-black">
                                    <span class="text-sm font-medium text-gray-700">{{ $size->name }}</span>
                                </label>
                                <div class="flex-1">
                                    <input type="number" step="0.01" name="size_prices[{{ $size->id }}]" 
                                           value="{{ $sizePrices[$size->id] ?? '' }}"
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

<!-- ADD COLLECTION MODAL -->
<div
    id="addCollectionModal"
    class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50"
>
    <div class="bg-white w-full max-w-md rounded-xl shadow-lg p-6">
        <h2 class="text-xl font-semibold mb-4">Add Collection</h2>

        <form
            id="add-collection-form"
            action="{{ route('admin.collections.store') }}"
            method="POST"
        >
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1"
                    >Collection Name</label
                >
                <input
                    type="text"
                    name="name"
                    required
                    class="w-full border rounded-md px-3 py-2"
                />
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Status</label>
                <select
                    name="status"
                    class="w-full border rounded-md px-3 py-2"
                >
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>

            <div class="flex justify-end gap-3">
                <button
                    type="button"
                    onclick="closeAddCollectionModal()"
                    class="px-4 py-2 border rounded-md"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    class="px-4 py-2 bg-black text-white rounded-md"
                >
                    Save Collection
                </button>
            </div>
        </form>
    </div>
</div>

<script>

// ===============================
// MAIN IMAGE PREVIEW
// ===============================
document.getElementById("mainImageInput").addEventListener("change", function (e) {

    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();

    reader.onload = function (event) {

        let preview = document.getElementById("mainImagePreview");

        if (!preview) {

            preview = document.createElement("img");
            preview.id = "mainImagePreview";
            preview.className = "h-full object-cover rounded-xl";

            const placeholder = document.getElementById("mainImagePlaceholder");
            if (placeholder) placeholder.remove();

            document
                .querySelector("#mainImageInput")
                .closest("label")
                .previousElementSibling
                .appendChild(preview);

        }

        preview.src = event.target.result;

    };

    reader.readAsDataURL(file);

});


// ===============================
// HOVER IMAGE PREVIEW
// ===============================
document.getElementById("hoverImageInput").addEventListener("change", function (e) {

    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();

    reader.onload = function (event) {

        let preview = document.getElementById("hoverImagePreview");

        if (!preview) {

            preview = document.createElement("img");
            preview.id = "hoverImagePreview";
            preview.className = "h-full object-cover rounded-xl";

            const placeholder = document.getElementById("hoverImagePlaceholder");
            if (placeholder) placeholder.remove();

            document
                .querySelector("#hoverImageInput")
                .closest("label")
                .previousElementSibling
                .appendChild(preview);

        }

        preview.src = event.target.result;

    };

    reader.readAsDataURL(file);

});


// ===============================
// GALLERY IMAGE PREVIEW
// ===============================
document.getElementById("galleryInput").addEventListener("change", function (e) {

    const previewContainer = document.getElementById("galleryPreview");

    // remove "No images selected"
    previewContainer.querySelectorAll("span").forEach(el => el.remove());

    Array.from(e.target.files).forEach(file => {

        const reader = new FileReader();

        reader.onload = function (event) {

            const imgBox = document.createElement("div");
            imgBox.className = "relative w-20 h-20";

            imgBox.innerHTML = `
                <img src="${event.target.result}" class="h-20 w-20 object-cover rounded border">
            `;

            previewContainer.appendChild(imgBox);

        };

        reader.readAsDataURL(file);

    });

});


// ===============================
// DELETE OLD GALLERY IMAGE
// ===============================
const deletedImagesInput = document.getElementById("deleteGalleryImages");

document.querySelectorAll(".delete-existing-image").forEach(btn => {

    btn.addEventListener("click", function () {

        const img = this.dataset.image;

        let deleted = deletedImagesInput.value
            ? JSON.parse(deletedImagesInput.value)
            : [];

        deleted.push(img);

        deletedImagesInput.value = JSON.stringify(deleted);

        this.parentElement.remove();

    });

});


// ===============================
// COLLECTION MODAL
// ===============================
function openAddCollectionModal() {

    const modal = document.getElementById("addCollectionModal");

    modal.classList.remove("hidden");
    modal.classList.add("flex");

}

function closeAddCollectionModal() {

    const modal = document.getElementById("addCollectionModal");

    modal.classList.add("hidden");
}


// ===============================
// AJAX ADD COLLECTION
// ===============================
$("#add-collection-form").submit(function (e) {

    e.preventDefault();

    $.ajax({
        url: $(this).attr("action"),
        type: "POST",
        data: $(this).serialize(),

        success: function (collection) {

            const dropdown = document.getElementById("collection-dropdown");

            const option = document.createElement("option");
            option.value = collection.id;
            option.text = collection.name;
            option.selected = true;

            dropdown.appendChild(option);

            $("#add-collection-form")[0].reset();

            closeAddCollectionModal();

        },

        error: function () {

            alert("Error adding collection");

        }

    });

});

</script>



@endsection
