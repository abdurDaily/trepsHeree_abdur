<?php

namespace App\Http\Controllers\Backend\Blog;

use App\Models\Blog\Blog;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Category\Category;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    // INDEX
    public function index()
    {
        $blogs = Blog::with('category')->latest()->get();
        $categories = Category::all();
        // dd($categories);
        return view('backend.blogs.index', compact('blogs', 'categories'));
    }

    // SHOW
    public function show()
    {
        $blogs = Blog::with('category')->latest()->paginate(9);
        $categories = Category::all();
        return view('backend.blogs.show', compact('blogs', 'categories'));
    }

    // STORE (AJAX)
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255|unique:blogs,title',
            'category_id' => 'required|exists:categories,id',
            'content'     => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'meta_title' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
        ]);

        $blog = new Blog();
        $blog->title = $request->title;
        $blog->slug = Str::slug($request->title);
        $blog->category_id = $request->category_id;
        $blog->author_name = Auth::user()->name;
        $blog->content = $request->content;
        $blog->status = true;
        $blog->meta_title = $request->meta_title;
        $blog->meta_keywords = $request->meta_keywords;
        $blog->meta_description = $request->meta_description;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/blogs'), $imageName);
            $blog->image = $imageName;
        }

        $blog->save();

        return response()->json([
            'success' => true,
            'redirect_url' => route('dashboard.blogs.show')
        ]);
    }

    // UPDATE (AJAX)
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:blogs,title,' . $id,
            'category_id' => 'required|exists:categories,id',
            'content' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'remove_image' => 'nullable|boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
        ]);

        $blog = Blog::findOrFail($id);
        $blog->title = $request->title;
        $blog->slug = Str::slug($request->title);
        $blog->category_id = $request->category_id;
        $blog->author_name = Auth::user()->name;
        $blog->content = $request->content;
        $blog->meta_title = $request->meta_title;
        $blog->meta_keywords = $request->meta_keywords;
        $blog->meta_description = $request->meta_description;

        if ($request->remove_image && $blog->image && file_exists(public_path('uploads/blogs/' . $blog->image))) {
            unlink(public_path('uploads/blogs/' . $blog->image));
            $blog->image = null;
        }

        if ($request->hasFile('image')) {
            if ($blog->image && file_exists(public_path('uploads/blogs/' . $blog->image))) {
                unlink(public_path('uploads/blogs/' . $blog->image));
            }
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/blogs'), $imageName);
            $blog->image = $imageName;
        }

        $blog->save();

        return response()->json([
            'success' => true,
            'data' => $blog,
            'redirect_url' => route('dashboard.blogs.show') // add this
        ]);
    }

    // DELETE
    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        if ($blog->image && file_exists(public_path('uploads/blogs/' . $blog->image))) {
            unlink(public_path('uploads/blogs/' . $blog->image));
        }
        $blog->delete();

        return response()->json(['success' => true]);
    }

    // EDIT
    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        $categories = Category::all();
        return view('backend.blogs.edit', compact('blog', 'categories'));
    }
}
