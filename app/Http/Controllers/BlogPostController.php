<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BlogPost;
use Carbon\Carbon;

class BlogPostController extends Controller
{
    public function index()
    {
        $posts = BlogPost::orderBy('published_at', 'desc')->paginate(6);
        return view('pages.blogs.index', compact('posts'));
    }

    public function show($id)
    {
        $post = BlogPost::with('comments.user')->findOrFail($id);
        return view('pages.blogs.show', compact('post'));
    }

    public function create()
    {
        return view('pages.blogs.admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required',
            'author' => 'required|string|max:255',
            'reading' => 'required|string|max:255',
            'published_at' => 'required|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blog_images', 'public');
        }
    
        BlogPost::create([
            'title' => $request->title,
            'body' => $request->body,
            'author' => $request->author,
            'reading' => $request->reading,
            'image' => $imagePath,
            'published_at' =>  Carbon::parse($request->published_at),
        ]);
    
        return redirect()->route('blogs.admin.index')->with('success', 'Post created successfully!');
    }

    public function edit($id)
    {
        $post = BlogPost::findOrFail($id);
        return view('pages.blogs.admin.edit', compact('post'));
    }

    
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required',
            'author' => 'required|string|max:255',
            'reading' => 'required|string|max:255',
            'published_at' => 'required|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        $post = BlogPost::findOrFail($id);
    
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blog_images', 'public');
            $post->image = $imagePath;
        }
    
        $post->update([
            'title' => $request->title,
            'body' => $request->body,
            'author' => $request->author,
            'reading' => $request->reading,
            'published_at' =>  Carbon::parse($request->published_at),
        ]);
    
        return redirect()->route('blogs.admin.index')->with('success', 'Post updated successfully!');
    }

    public function destroy($id)
    {
        $post = BlogPost::findOrFail($id);
        $post->delete();
    
        return response()->json(['success' => 'Post deleted successfully!']);
    }

    public function adminIndex()
    {
        $posts = BlogPost::orderBy('published_at', 'desc')->paginate(10);
        return view('pages.blogs.admin.index', compact('posts'));
    }
}
