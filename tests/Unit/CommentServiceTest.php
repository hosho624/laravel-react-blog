<?php

namespace Tests\Unit;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Repositories\CommentRepository;
use App\Services\CommentService;
use Mockery;
use Tests\TestCase;

class CommentServiceTest extends TestCase
{
    protected $commentRepository;
    protected $commentService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->commentRepository = Mockery::mock(CommentRepository::class);
        $this->commentService = new CommentService($this->commentRepository);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * コメント作成のテスト
     *
     * @return void
     */
    public function test_create_comment(): void
    {
        $user = User::factory()->make(['id' => 1]);
        $post = Post::factory()->make(['id' => 1]);
        $data = [
            'body' => 'Test Comment Body',
        ];
        $comment = new Comment();

        $this->commentRepository->shouldReceive('create')->once()->andReturn($comment);

        $result = $this->commentService->createComment($post, $data, $user);

        $this->assertInstanceOf(Comment::class, $result);
    }
}
