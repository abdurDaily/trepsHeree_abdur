<?php

namespace App\Http\Controllers\Backend\Category;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Category\Category;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->get();
        return view('backend.category.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:30|unique:categories,name',
            'thumbnail' => 'nullable|image|max:2048',
        ]);

        $thumbnailPath = $request->hasFile('thumbnail') 
            ? $request->file('thumbnail')->store('categories','public') 
            : null;

        $category = Category::create([
            'created_by' => Auth::id() ?? 1,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'thumbnail' => $thumbnailPath,
            'thumbnail_alt_text' => $request->thumbnail_alt_text,
            'status' => $request->status ?? 1,
            'is_featured' => $request->is_featured ?? 0,
            'meta_title' => $request->meta_title,
            'meta_keywords' => $request->meta_keywords,
            'meta_description' => $request->meta_description,
        ]);

        return response()->json(['success'=>true,'data'=>$category]);
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:30|unique:categories,name,' . $id,
            'slug' => 'required|string|max:40|unique:categories,slug,' . $id,
            'thumbnail' => 'nullable|image|max:2048',
        ]);

        $thumbnailPath = $category->thumbnail;
        if($request->hasFile('thumbnail')){
            $thumbnailPath = $request->file('thumbnail')->store('categories','public');
        }

        $category->update([
            'name' => $request->name,
            'slug' => $request->slug ?? Str::slug($request->name),
            'thumbnail' => $thumbnailPath,
            'thumbnail_alt_text' => $request->thumbnail_alt_text,
            'status' => $request->status ?? 1,
            'is_featured' => $request->is_featured ?? 0,
            'meta_title' => $request->meta_title,
            'meta_keywords' => $request->meta_keywords,
            'meta_description' => $request->meta_description,
        ]);

        return response()->json(['success'=>true,'message'=>'Category updated successfully!','data'=>$category]);
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return response()->json(['success'=>true,'message'=>'Category deleted successfully']);
    }
}
