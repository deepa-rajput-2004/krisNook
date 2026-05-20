<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Collection;
use App\Models\Product;

class CollectionController extends Controller
{
    // ===============================
    // COLLECTION LIST (INDEX)
    // ===============================
    public function index()
    {
        $collections = Collection::all();
         $products = Product::all();
        return view('admin.collections.index', compact('collections', 'products'));
    }

    // ===============================
    // FRONTEND COLLECTION PAGE
    // ===============================
    public function frontendIndex(Request $request)
    {
        $query = Product::where('status', 'publish');

        // Filter by Category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by Collection
        if ($request->filled('collection')) {
            $query->where('collection_id', $request->collection);
        }

        // Filter by Price Range
        if ($request->filled('price')) {
            $priceRange = explode('-', $request->price);
            if (count($priceRange) == 2) {
                $query->whereBetween('price', [$priceRange[0], $priceRange[1]]);
            }
        }

        // Filter by Tags/Occasion (using tags column for now)
        if ($request->filled('occasion')) {
            $query->where('tags', 'LIKE', '%' . $request->occasion . '%');
        }

        $products = $query->latest()->paginate(12);
        
        // These are already shared via AppServiceProvider, but we can pass them explicitly if needed
        // $categories = Category::where('status', 1)->get();
        // $collections = Collection::where('status', 1)->get();

        return view('site.collection', compact('products'));
    }

    // ===============================
    // CREATE (OPTIONAL - IF USING MODAL)
    // ===============================
    public function create()
    {
        return view('admin.collections.create'); // optional if separate create page
    }

    // ===============================
    // STORE (ADD NEW COLLECTION)
    // ===============================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $collection = Collection::create([
            'name' => $request->name,
        ]);

        // AJAX request handling
        if ($request->ajax()) {
            return response()->json($collection);
        }

        return redirect()->back()->with('success', 'Collection added successfully!');
    }

    // ===============================
    // EDIT (OPTIONAL - IF USING MODAL)
    // ===============================
    public function edit($id)
    {
        $collection = Collection::findOrFail($id);
        return view('admin.collections.edit', compact('collection'));
    }

    // ===============================
    // UPDATE COLLECTION
    // ===============================
    // public function update(Request $request, $id)
    // {
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //     ]);

    //     $collection = Collection::findOrFail($id);
    //     $collection->update([
    //         'name' => $request->name,
    //     ]);

    //      $collection->update($data);

    //     return redirect()->back()->with('success', 'Collection updated successfully!');
    // }


    // Update category
    public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required',
        
    ]);

    $collection = Collection::findOrFail($id);

    $data = [
        'name' => $request->name,
        'status' => $request->status
    ];

   

    $collection->update($data);

    return redirect()->route('admin.collections.index')->with('success','Category Updated Successfully');
}


    // ===============================
    // DELETE COLLECTION
    // ===============================
    public function destroy($id)
{
    $collection = Collection::findOrFail($id);

    $collection->products()->update([
        'collection_id' => null
    ]);

    $collection->delete();

    return redirect()->back()->with('success','Collection deleted successfully');
}
}