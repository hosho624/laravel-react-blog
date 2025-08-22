<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Post;
use App\Models\User;
use App\Repositories\CommentRepository;

class CommentService
{
    /**
     * @var CommentRepository
     */
    protected CommentRepository $commentRepository;

    /**
     * CommentService constructor.
     *
     * @param CommentRepository $commentRepository
     */
    public function __construct(CommentRepository $commentRepository)
    {
        $this->commentRepository = $commentRepository;
    }

    /**
     * 新しいコメントを作成します。
     *
     * @param Post $post
     * @param array $data
     * @param User $user
     * @return \App\Models\Comment
     */
    public function createComment(Post $post, array $data, User $user)
    {
        return $this->commentRepository->create($post, $data, $user);
    }
}
