<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('author')->latest()->paginate(20);
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:200',
            'content'        => 'required|string',
            'excerpt'        => 'nullable|string|max:500',
            'featured_image' => 'nullable|image|max:2048',
            'published_at'   => 'nullable|date',
            'is_published'   => 'nullable|boolean',
        ]);

        $imagePath = null;
        if ($request->hasFile('featured_image')) {
            $imagePath = $request->file('featured_image')->store('posts', 'public');
        }

        Post::create([
            ...$validated,
            'slug'           => Str::slug($validated['title']) . '-' . uniqid(),
            'featured_image' => $imagePath,
            'author_id'      => Auth::id(),
            'is_published'   => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.posts.index')->with('success', 'Post created.');
    }

    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:200',
            'content'        => 'required|string',
            'excerpt'        => 'nullable|string|max:500',
            'featured_image' => 'nullable|image|max:2048',
            'published_at'   => 'nullable|date',
            'is_published'   => 'nullable|boolean',
        ]);

        if ($request->hasFile('featured_image')) {
            if ($post->featured_image) Storage::disk('public')->delete($post->featured_image);
            $validated['featured_image'] = $request->file('featured_image')->store('posts', 'public');
        }

        $post->update([
            ...$validated,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.posts.index')->with('success', 'Post updated.');
    }

    public function destroy(Post $post)
    {
        if ($post->featured_image) Storage::disk('public')->delete($post->featured_image);
        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Post deleted.');
    }
}
