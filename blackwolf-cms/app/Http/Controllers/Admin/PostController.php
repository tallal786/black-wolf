<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        return view('admin.posts.index', ['posts' => Post::latest()->paginate(15)]);
    }

    public function create()
    {
        return view('admin.posts.form', ['post' => new Post(['is_published' => true, 'published_at' => now()])]);
    }

    public function store(Request $request)
    {
        $post = new Post();
        $this->save($request, $post);
        return redirect()->route('admin.posts.index')->with('ok', 'Post created.');
    }

    public function edit(Post $post)
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $this->save($request, $post);
        return redirect()->route('admin.posts.index')->with('ok', 'Post updated.');
    }

    public function destroy(Post $post)
    {
        if ($post->cover_image) {
            Storage::disk('public')->delete($post->cover_image);
        }
        $post->delete();
        return back()->with('ok', 'Post deleted.');
    }

    private function save(Request $request, Post $post): void
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'slug' => ['nullable', 'string', 'max:190', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'published_at' => ['nullable', 'date'],
            'cover' => ['nullable', 'image', 'max:4096'],
        ]);

        $post->title = $data['title'];
        $post->slug = Post::uniqueSlug($data['slug'] ?: $data['title'], $post->id);
        $post->excerpt = $data['excerpt'] ?? null;
        $post->body = $data['body'];
        $post->meta_description = $data['meta_description'] ?? null;
        $post->is_published = $request->boolean('is_published');
        $post->published_at = $post->is_published ? ($data['published_at'] ?? now()) : ($data['published_at'] ?? null);

        if ($request->boolean('remove_cover') && $post->cover_image) {
            Storage::disk('public')->delete($post->cover_image);
            $post->cover_image = null;
        }
        if ($request->hasFile('cover')) {
            if ($post->cover_image) {
                Storage::disk('public')->delete($post->cover_image);
            }
            $post->cover_image = $request->file('cover')->store('posts', 'public');
        }

        $post->save();
    }
}
