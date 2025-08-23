<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Post;
use App\Models\PostImage;

class PostImageRepository
{
    /**
     * 新しい投稿画像を作成します。
     *
     * @param Post $post
     * @param array $data
     * @return PostImage
     */
    public function create(Post $post, array $data): PostImage
    {
        return $post->images()->create($data);
    }

    /**
     * 投稿画像を削除します。
     *
     * @param Post $post
     * @param int $imageId
     * @return bool|null
     */
    public function delete(Post $post, int $imageId): ?bool
    {
        $image = $post->images()->find($imageId);
        if ($image) {
            // Optionally delete file from storage
            // Storage::disk('public')->delete($image->path);
            return $image->delete(); // Soft delete
        }
        return false;
    }

    /**
     * 投稿IDに基づいて画像を削除します（ソフトデリート）。
     *
     * @param int $postId
     * @return void
     */
    public function deleteByPostId(int $postId): void
    {
        PostImage::where('post_id', $postId)->delete();
    }
}
