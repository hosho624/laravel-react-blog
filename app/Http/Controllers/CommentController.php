<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentStoreRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Store a newly created comment in storage.
     */
    public function store(CommentStoreRequest $request, Post $post): RedirectResponse
    {
        $post->comments()->create([
            'body' => $request->input('body'),
            'user_id' => Auth::id(),
        ]);

        return back();
    }
}