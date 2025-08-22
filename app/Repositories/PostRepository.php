<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PostRepository
{
    /**
     * 公開されている投稿を検索し、ページネートして取得します。
     *
     * @param string|null $search
     * @return LengthAwarePaginator
     */
    public function getPublicPostsWithSearch(?string $search): LengthAwarePaginator
    {
        $query = Post::with(['user', 'tags', 'images'])->where('status', 1);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhereHas('tags', function ($q) use ($search) {
                      $q->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        return $query->latest()->paginate(10);
    }

    /**
     * 投稿詳細と関連データを取得します。
     *
     * @param Post $post
     * @return Post
     */
    public function getPostWithRelations(Post $post): Post
    {
        return $post->load(['user', 'tags', 'images', 'comments.user']);
    }

    /**
     * 新しい投稿を作成します。
     *
     * @param User $user
     * @param array $data
     * @return Post
     */
    public function create(User $user, array $data): Post
    {
        return $user->posts()->create([
            'title' => $data['title'],
            'body' => $data['body'],
            'status' => $data['status'],
        ]);
    }

    /**
     * 既存の投稿を更新します。
     *
     * @param Post $post
     * @param array $data
     * @return bool
     */
    public function update(Post $post, array $data): bool
    {
        return $post->update([
            'title' => $data['title'],
            'body' => $data['body'],
            'status' => $data['status'],
        ]);
    }

    /**
     * 投稿をソフトデリートします。
     *
     * @param Post $post
     * @return bool|null
     */
    public function delete(Post $post): ?bool
    {
        return $post->delete();
    }

    /**
     * 投稿にタグを同期します。
     *
     * @param Post $post
     * @param array $tagIds
     * @return array
     */
    public function syncTags(Post $post, array $tagIds): array
    {
        return $post->tags()->sync($tagIds);
    }

    /**
     * ユーザーの投稿をステータスでフィルタリングして取得します。
     *
     * @param User $user
     * @param string|null $status
     * @return LengthAwarePaginator
     */
    public function getPostsByUserAndStatus(User $user, ?string $status): LengthAwarePaginator
    {
        $query = $user->posts()->with(['tags', 'images']);

        if ($status !== null && in_array((int)$status, [0, 1, 2])) {
            $query->where('status', (int)$status);
        }

        return $query->latest()->paginate(10);
    }
}
