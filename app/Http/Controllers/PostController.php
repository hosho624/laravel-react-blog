<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use App\Http\Requests\PostStoreRequest;
use App\Http\Requests\PostUpdateRequest;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Post::with(['user', 'tags', 'images'])->where('status', 1); // Only public posts

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhereHas('tags', function ($q) use ($search) {
                      $q->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        $posts = $query->latest()->paginate(10);

        return Inertia::render('Welcome', [
            'posts' => $posts,
            'search' => $request->input('search', ''),
            'canLogin' => app('router')->has('login'),
            'canRegister' => app('router')->has('register'),
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        $post->load(['user', 'tags', 'images', 'comments.user']);
        return Inertia::render('Posts/Show', [
            'post' => $post,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Posts/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostStoreRequest $request)
    {

        $post = Auth::user()->posts()->create([
            'title' => $request->title,
            'body' => $request->body,
            'status' => $request->status,
        ]);

        // Handle tags
        if ($request->tags) {
            $tagNames = array_map('trim', explode(',', $request->tags));
            $tagIds = [];
            foreach ($tagNames as $tagName) {
                if (!empty($tagName)) {
                    $tag = Tag::firstOrCreate(['name' => $tagName]);
                    $tagIds[] = $tag->id;
                }
            }
            $post->tags()->sync($tagIds);
        }

        // Handle images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('post_images', 'public');
                $post->images()->create(['path' => $path]);
            }
        }

        return redirect()->route('posts.show', $post->id)
            ->with('success', 'Post created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        if (Auth::id() !== $post->user_id) {
            abort(403);
        }
        $post->load(['tags', 'images']);
        return Inertia::render('Posts/Edit', [
            'post' => $post,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostUpdateRequest $request, Post $post)
    {
        if (Auth::id() !== $post->user_id) {
            abort(403);
        }

        $post->update([
            'title' => $request->title,
            'body' => $request->body,
            'status' => $request->status,
        ]);

        // Handle tags
        $tagIds = [];
        if ($request->tags) {
            $tagNames = array_map('trim', explode(',', $request->tags));
            foreach ($tagNames as $tagName) {
                if (!empty($tagName)) {
                    $tag = Tag::firstOrCreate(['name' => $tagName]);
                    $tagIds[] = $tag->id;
                }
            }
        }
        $post->tags()->sync($tagIds);

        // Handle images
        // Delete removed images
        $currentImageIds = $post->images->pluck('id')->toArray();
        $imagesToDelete = array_diff($currentImageIds, $request->existing_image_ids ?? []);
        foreach ($imagesToDelete as $imageId) {
            $image = $post->images()->find($imageId);
            if ($image) {
                // Optionally delete file from storage
                // Storage::disk('public')->delete($image->path);
                $image->delete(); // Soft delete
            }
        }

        // Add new images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('post_images', 'public');
                $post->images()->create(['path' => $path]);
            }
        }

        return redirect()->route('posts.show', $post->id)
            ->with('success', 'Post updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        if (Auth::id() !== $post->user_id) {
            abort(403);
        }

        $post->delete(); // Soft delete

        return redirect()->route('posts.index')
            ->with('success', 'Post deleted successfully.');
    }

    /**
     * Display a listing of the authenticated user's posts.
     */
    public function myPosts(Request $request)
    {
        $query = Auth::user()->posts()->with(['tags', 'images']);

        if ($request->has('status') && in_array($request->status, [0, 1, 2])) {
            $query->where('status', $request->status);
        }

        $posts = $query->latest()->paginate(10);

        return Inertia::render('Posts/MyPosts', [
            'posts' => $posts,
            'filterStatus' => $request->input('status', null),
        ]);
    }
}
