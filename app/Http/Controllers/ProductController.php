<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Review;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();
        $categories = Category::all();
        $collections = Collection::all();

        return view('admin.products.index', compact('products','categories','collections'));
    }

    public function create()
    {
        $categories = Category::all();
        $collections = Collection::all();
        $sizes = Size::where('is_active', 1)->get();

        return view('admin.products.create', compact('categories','collections','sizes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'sku' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'discount_price' => 'nullable|numeric',
            'status' => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
            'collection_id' => 'nullable|exists:collections,id',
            'tags' => 'nullable|string',
            'main_image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'hover_image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'sizes' => 'nullable|array',
            'sizes.*' => 'exists:sizes,id',
        ]);

        // Main Image
        if($request->hasFile('main_image')){
            $validated['main_image'] = $request->file('main_image')->store('products/main','public');
        }

        // Hover Image
        if($request->hasFile('hover_image')){
            $validated['hover_image'] = $request->file('hover_image')->store('products/hover','public');
        }

        // Gallery Images
        if($request->hasFile('gallery_images')){
            $paths = [];
            foreach($request->file('gallery_images') as $img){
                $paths[] = $img->store('products/gallery','public');
            }
            $validated['gallery_images'] = $paths;
        }

        $product = Product::create($validated);

        if($request->has('sizes')){
            $sizes = [];
            foreach($request->sizes as $sizeId){
                $sizes[$sizeId] = ['price' => $request->size_prices[$sizeId] ?? null];
            }
            $product->sizes()->sync($sizes);
        }

        return redirect()->route('admin.products.index')->with('success','Product added successfully');
    }

    public function edit($id)
    {
        $product = Product::with('sizes')->findOrFail($id);
        $categories = Category::all();
        $collections = Collection::all();
        $sizes = Size::where('is_active', 1)->get();

        return view('admin.products.edit', compact('product','categories','collections','sizes'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'sku' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'discount_price' => 'nullable|numeric',
            'status' => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
            'collection_id' => 'nullable|exists:collections,id',
            'tags' => 'nullable|string',
            'main_image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'hover_image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'sizes' => 'nullable|array',
            'sizes.*' => 'exists:sizes,id',
        ]);

        // ------------------------
        // Delete selected old gallery images
        // ------------------------
        $oldGallery = $product->gallery_images ?? [];
        if(!is_array($oldGallery)){
            $oldGallery = json_decode($oldGallery,true) ?? [];
        }

        if($request->filled('gallery_delete')){
    $deleteImages = json_decode($request->gallery_delete,true);

    foreach($deleteImages as $img){
        if(($key = array_search($img,$oldGallery)) !== false){
            unset($oldGallery[$key]);
        }

        Storage::disk('public')->delete($img);
    }
}

        // ------------------------
        // Main Image
        // ------------------------
        if($request->hasFile('main_image')){
            if($product->main_image){
                Storage::disk('public')->delete($product->main_image);
            }
            $validated['main_image'] = $request->file('main_image')->store('products/main','public');
        }

        // ------------------------
        // Hover Image
        // ------------------------
        if($request->hasFile('hover_image')){
            if($product->hover_image){
                Storage::disk('public')->delete($product->hover_image);
            }
            $validated['hover_image'] = $request->file('hover_image')->store('products/hover','public');
        }

        // ------------------------
        // Add new gallery images
        // ------------------------
        if($request->hasFile('gallery_images')){
            foreach($request->file('gallery_images') as $img){
                $oldGallery[] = $img->store('products/gallery','public');
            }
        }

        $validated['gallery_images'] = array_values($oldGallery);

        // Update product
        $product->update($validated);

        if($request->has('sizes')){
            $sizes = [];
            foreach($request->sizes as $sizeId){
                $sizes[$sizeId] = ['price' => $request->size_prices[$sizeId] ?? null];
            }
            $product->sizes()->sync($sizes);
        }else{
            $product->sizes()->detach();
        }

        return redirect()->route('admin.products.index')->with('success','Product updated successfully');
    }

    public function show($id)
{
    $product = Product::findOrFail($id);

    $reviews = Review::with('user')
        ->where('product_id', $id)
        ->latest()
        ->get();

    $avgRating = Review::where('product_id', $id)->avg('rating') ?? 0;

    $ratingCounts = Review::selectRaw('rating, count(*) as count')
        ->where('product_id', $id)
        ->groupBy('rating')
        ->pluck('count','rating');

    $total = $ratingCounts->sum();

    $ratingPercent = [];
    foreach(range(1,5) as $i){
        $ratingPercent[$i] = $total
            ? (($ratingCounts[$i] ?? 0) / $total) * 100
            : 0;
    }
    // ✅ Sizes fetch (add this)
    $sizes = $product->sizes()->where('is_active', 1)->get();

    // Related products for summer section
    $products = Product::where('id', '!=', $id)
                ->where('status', 'publish')
                ->latest()
                ->take(8)
                ->get();

    // Check if user has purchased and reviewed
    $canReview = false;
    $hasReviewed = false;
    if (auth()->check()) {
        $userId = auth()->id();
        
        // Can review if they have a completed order for this product
        $canReview = \App\Models\Order::where('user_id', $userId)
            ->whereHas('items', function ($query) use ($id) {
                $query->where('product_id', $id);
            })
            ->where('status', 'completed')
            ->exists();

        // Has reviewed if they have already reviewed all their orders for this product
        $orderCount = \App\Models\OrderItem::whereHas('order', function ($query) use ($userId) {
                $query->where('user_id', $userId)->where('status', 'completed');
            })
            ->where('product_id', $id)
            ->count();
            
        $reviewCount = Review::where('user_id', $userId)
            ->where('product_id', $id)
            ->count();
            
        $hasReviewed = ($orderCount > 0 && $reviewCount >= $orderCount);
    }

    return view('site.single', compact(
        'product',
        'reviews',
        'avgRating',
        'ratingPercent',
        'products',
        'sizes',
        'canReview',
        'hasReviewed'
    ));
}

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if($product->main_image){
            Storage::disk('public')->delete($product->main_image);
        }

        if($product->hover_image){
            Storage::disk('public')->delete($product->hover_image);
        }

        if($product->gallery_images){
            foreach($product->gallery_images as $img){
                Storage::disk('public')->delete($img);
            }
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success','Product deleted successfully');
    }

    public function search(Request $request)
{
    $query = $request->search;

    $products = Product::where('name','LIKE',"%{$query}%")
                ->orWhere('tags','LIKE',"%{$query}%")
                ->get();

    return view('site.search', compact('products','query'));
}
}