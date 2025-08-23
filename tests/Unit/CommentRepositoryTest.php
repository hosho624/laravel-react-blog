<?php

namespace Tests\Unit;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Repositories\CommentRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentRepositoryTest extends TestCase
{
    use RefreshDatabase;

    protected $commentRepository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->commentRepository = new CommentRepository();
    }

    /**
     * コメントを作成するテスト
     *
     * @return void
     */
    public function test_create_comment(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();
        $data = [
            'post_id' => $post->id,
            'user_id' => $user->id,
            'body' => 'This is a test comment.',
        ];

        $comment = $this->commentRepository->create($post, $data, $user);

        $this->assertInstanceOf(Comment::class, $comment);
        $this->assertDatabaseHas('comments', $data);
    }
}
