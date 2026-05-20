<?php

namespace App\Http\Controllers;   // ROOT controllers

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    // Show all categories
    public function index()
    {
        $categories = Category::latest()->get();
        return view('admin.categories.index', compact('categories'));
    }


    // Show create form (optional if using modal)
    public function create()
    {
        return view('admin.categories.create');
    }


    // Store category
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:3499',
        'status' => 'required'
    ]);

    $data = [
        'name' => $request->name,
        'status' => $request->status
    ];

    // ✅ Handle image upload
    if($request->hasFile('image')){
        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('uploads/categories'), $imageName);
        $data['image'] = 'uploads/categories/'.$imageName;
    }

    Category::create($data);

    return back()->with('success', 'Category Created Successfully');
}


    // Show edit form
    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('admin.categories.edit', compact('category'));
    }


    // Update category
    public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
    ]);

    $category = Category::findOrFail($id);

    $data = [
        'name' => $request->name,
        'status' => $request->status
    ];

    // Image Update
    if($request->hasFile('image')){
        $image = $request->file('image');
        $imageName = time().'_'.$image->getClientOriginalName();
        $image->move(public_path('uploads/categories'), $imageName);

        $data['image'] = 'uploads/categories/'.$imageName;
    }

    $category->update($data);

    return redirect()->route('admin.categories.index')
    ->with('success','Category Updated Successfully');
}


    // Delete category
    public function destroy($id)
    {

        $category = Category::findOrFail($id);

        $category->delete();

        return redirect()->back()
        ->with('success','Category Deleted Successfully');

    }

}