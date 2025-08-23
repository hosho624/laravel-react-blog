<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\CommentStoreRequest;
use App\Models\Post;
use App\Services\CommentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * @var CommentService
     */
    protected CommentService $commentService;

    /**
     * CommentController constructor.
     *
     * @param CommentService $commentService
     */
    public function __construct(CommentService $commentService)
    {
        $this->commentService = $commentService;
    }

    /**
     * 新しいコメントを保存します。
     *
     * @param CommentStoreRequest $request
     * @param Post $post
     * @return RedirectResponse
     */
    public function store(CommentStoreRequest $request, Post $post): RedirectResponse
    {
        $this->commentService->createComment($post, $request->validated(), Auth::user());

        return redirect()->route('posts.show', $post->id);
    }
}