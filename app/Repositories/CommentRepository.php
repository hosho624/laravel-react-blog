<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;

class CommentRepository
{
    /**
     * 新しいコメントを作成します。
     *
     * @param Post $post
     * @param array $data
     * @param User $user
     * @return Comment
     */
    public function create(Post $post, array $data, User $user): Comment
    {
        return $post->comments()->create([
            'body' => $data['body'],
            'user_id' => $user->id,
        ]);
    }
}
