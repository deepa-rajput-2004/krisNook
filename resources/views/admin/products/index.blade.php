@extends('admin.layout')

@section('content')

<div class="max-w-7xl mx-auto">

    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
         class="fixed top-5 right-5 bg-green-500 text-white px-4 py-2 rounded shadow-lg">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
         class="fixed top-5 right-5 bg-red-500 text-white px-4 py-2 rounded shadow-lg">
        {{ session('error') }}
    </div>
    @endif

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div class="w-1/2">
            <div class="relative">
                <input type="text" placeholder="Search Product..."
                    class="w-full pl-10 pr-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 focus:outline-none">
                <svg class="w-5 h-5 absolute left-3 top-2.5 text-gray-400" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>

        <a href="{{ route('admin.products.create') }}"
            class="bg-purple-600 hover:bg-purple-700 text-white px-5 py-2 rounded-lg font-medium flex items-center gap-2">
                <span class="text-lg">+</span> Add Product
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white p-4 rounded-lg shadow mb-6 flex gap-4 items-center">
        <select class="border rounded-lg w-1/4 py-2 text-gray-600 focus:ring-2 focus:ring-purple-500">
            <option>All Status</option>
            <option>Publish</option>
            <option>Draft</option>
        </select>

        <select class="border rounded-lg w-1/4 py-2 text-gray-600 focus:ring-2 focus:ring-purple-500" name="category_filter">
            <option value="">All Categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>

         <select class="border rounded-lg w-1/4 py-2 text-gray-600 focus:ring-2 focus:ring-purple-500" name="category_filter">
            <option value="">All Collections</option>
            @foreach($collections as $collection)
                <option value="{{ $collection->id }}">{{ $collection->name }}</option>
            @endforeach
        </select>

        <select class="border rounded-lg w-1/4 py-2 text-gray-600 focus:ring-2 focus:ring-purple-500">
            <option>All Stock Status</option>
            <option>In Stock</option>
            <option>Out Stock</option>
        </select>

        <button
            class="ml-9 border border-red-300 text-red-500 text-center  w-1/5 py-2 rounded-lg hover:bg-red-50 flex items-center gap-2">
            ✕ Clear Filters
        </button>
    </div>

    <!-- Product Table Responsive -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <!-- Horizontal Scroll for small screens -->
        <div class="overflow-x-auto">
            <table class="min-w-full table-auto">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-4 py-3"><input type="checkbox"></th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Product</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Category</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Stock</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">SKU</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Price</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Qty</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($products as $product)
                    <tr class="hover:bg-gray-50">

                        <td class="px-4 py-3"><input type="checkbox"></td>

                        <!-- Product Info -->
                        <td class="px-4 py-3 flex items-center gap-3 min-w-[150px]">
                            <img 
                                src="{{ $product->main_image ? asset('storage/'.$product->main_image) : 'https://via.placeholder.com/50' }}"
                                class="w-12 h-12 rounded-lg object-cover flex-shrink-0">
                            <div class="truncate">
                                <div class="font-semibold text-gray-800 truncate">{{ $product->name }}</div>
                                <div class="text-sm text-gray-500 truncate">{{ $product->brand ?? 'No Brand' }}</div>
                            </div>
                        </td>

                        <!-- Category -->
                        <td class="px-4 py-3 min-w-[120px]">
                            @php $found = false; @endphp
                            @foreach($categories as $category)
                                @if($category->id == $product->category_id)
                                    {{ $category->name }}
                                    @php $found = true; @endphp
                                @endif
                            @endforeach
                            @unless($found)
                                No Category
                            @endunless
                        </td>

                        <!-- Stock Status -->
                        <td class="px-4 py-3">
                            @if($product->quantity > 0)
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">
                                    In Stock
                                </span>
                            @else
                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs">
                                    Out of Stock
                                </span>
                            @endif
                        </td>

                        <!-- SKU -->
                        <td class="px-4 py-3 text-gray-600">{{ $product->sku ?? '-' }}</td>

                        <!-- Price -->
                        <td class="px-4 py-3">
                            @if($product->discount_price)
                                <div class="text-sm text-gray-400 line-through">₹{{ number_format($product->price, 2) }}</div>
                                <div class="text-purple-600 font-semibold">₹{{ number_format($product->discount_price, 2) }}</div>
                            @else
                                <div class="text-purple-600 font-semibold">₹{{ number_format($product->price, 2) }}</div>
                            @endif
                        </td>

                        <!-- Quantity -->
                        <td class="px-4 py-3 text-gray-600">{{ $product->quantity }}</td>

                        <!-- Status -->
                        <td class="px-4 py-3">
                            @if($product->status == 'publish')
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-semibold">PUBLISH</span>
                            @else
                                <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded-full text-xs font-semibold">DRAFT</span>
                            @endif
                        </td>

                        <!-- Actions -->
                        <td class="px-4 py-3 flex gap-2">
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="text-blue-500 hover:text-blue-700">✏️</a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700">🗑️</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-6 text-gray-500">No products found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection