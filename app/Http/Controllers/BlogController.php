<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{

    
    // Blog list (searching, filtr and pagination)
    public function index(Request $request)
    {
        $query = Blog::query();

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->has('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $blogs = $query->latest()->paginate(5);

        return view('blogs.index', compact('blogs'));
    }

    // Form - creating new blog
    public function create()
    {
        return view('blogs.create');
    }

    // Blog add to DB
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'required',
            'main_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('main_image')) {
            $path = $request->file('main_image')->store('images', 'public');
        }

        Blog::create([
            'title' => $request->title,
            'content' => $request->content,
            'main_image' => $path,
        ]);

        return redirect()->route('blogs.index');
    }

    // Blog edit form
    public function edit(Blog $blog)
    {
        return view('blogs.edit', compact('blog'));
    }

    // save db 
    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'required',
            'main_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('main_image')) {
            // delete the old img
            if ($blog->main_image) {
                Storage::disk('public')->delete($blog->main_image);
            }

            $blog->main_image = $request->file('main_image')->store('images', 'public');
        }

        $blog->update([
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return redirect()->route('blogs.index');
    }

    // delete blog
    public function destroy(Blog $blog)
    {
        if ($blog->main_image) {
            Storage::disk('public')->delete($blog->main_image);
        }

        $blog->delete();

        return redirect()->route('blogs.index');
    }

    // Blog detail view
    public function show(Blog $blog)
    {
        return view('blogs.show', compact('blog'));
    }
}
