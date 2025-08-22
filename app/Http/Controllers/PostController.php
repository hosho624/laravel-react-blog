<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\PostStoreRequest;
use App\Http\Requests\PostUpdateRequest;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    /**
     * @var PostService
     */
    protected PostService $postService;

    /**
     * PostController constructor.
     *
     * @param PostService $postService
     */
    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    /**
     * 投稿一覧を表示します。
     *
     * @param Request $request
     * @return Response
     */
    public function index(Request $request): Response
    {
        $posts = $this->postService->getPublicPosts($request);

        return Inertia::render('Welcome', [
            'posts' => $posts,
            'search' => $request->input('search', ''),
            'canLogin' => app('router')->has('login'),
            'canRegister' => app('router')->has('register'),
        ]);
    }

    /**
     * 投稿詳細を表示します。
     *
     * @param Post $post
     * @return Response
     */
    public function show(Post $post): Response
    {
        $post = $this->postService->getPostDetail($post);

        return Inertia::render('Posts/Show', [
            'post' => $post,
        ]);
    }

    /**
     * 新規投稿作成フォームを表示します。
     *
     * @return Response
     */
    public function create(): Response
    {
        return Inertia::render('Posts/Create');
    }

    /**
     * 新しい投稿を保存します。
     *
     * @param PostStoreRequest $request
     * @return RedirectResponse
     */
    public function store(PostStoreRequest $request): RedirectResponse
    {
        $post = $this->postService->createPost($request->validated(), Auth::user());

        return redirect()->route('posts.show', $post->id)
            ->with('success', 'Post created successfully.');
    }

    /**
     * 投稿編集フォームを表示します。
     *
     * @param Post $post
     * @return Response
     */
    public function edit(Post $post): Response
    {
        if (Auth::id() !== $post->user_id) {
            abort(403);
        }
        $post->load(['tags', 'images']); // 編集フォーム表示に必要なリレーションをロード

        return Inertia::render('Posts/Edit', [
            'post' => $post,
        ]);
    }

    /**
     * 既存の投稿を更新します。
     *
     * @param PostUpdateRequest $request
     * @param Post $post
     * @return RedirectResponse
     */
    public function update(PostUpdateRequest $request, Post $post): RedirectResponse
    {
        if (Auth::id() !== $post->user_id) {
            abort(403);
        }

        $this->postService->updatePost($post, $request->validated());

        return redirect()->route('posts.show', $post->id)
            ->with('success', 'Post updated successfully.');
    }

    /**
     * 投稿を削除します。
     *
     * @param Post $post
     * @return RedirectResponse
     */
    public function destroy(Post $post): RedirectResponse
    {
        if (Auth::id() !== $post->user_id) {
            abort(403);
        }

        $this->postService->deletePost($post);

        return redirect()->route('posts.index')
            ->with('success', 'Post deleted successfully.');
    }

    /**
     * 認証済みユーザーの投稿一覧を表示します。
     *
     * @param Request $request
     * @return Response
     */
    public function myPosts(Request $request): Response
    {
        $posts = $this->postService->getMyPosts($request, Auth::user());

        return Inertia::render('Posts/MyPosts', [
            'posts' => $posts,
            'filterStatus' => $request->input('status', null),
        ]);
    }
}
