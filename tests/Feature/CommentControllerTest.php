<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 認証済みユーザーがコメントを投稿できることをテスト
     *
     * @return void
     */
    public function test_authenticated_user_can_post_a_comment(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $post = Post::factory()->create();

        $response = $this->post(route('posts.comments.store', $post->id), [
            'body' => 'This is a test comment.',
        ]);

        $response->assertRedirect(route('posts.show', $post->id));
        $this->assertDatabaseHas('comments', [
            'post_id' => $post->id,
            'user_id' => $user->id,
            'body' => 'This is a test comment.',
        ]);
    }

    /**
     * ゲストユーザーがコメントを投稿できないことをテスト
     *
     * @return void
     */
    public function test_guest_cannot_post_a_comment(): void
    {
        $post = Post::factory()->create();

        $response = $this->post(route('posts.comments.store', $post->id), [
            'body' => 'This is a test comment.',
        ]);

        $response->assertRedirect('/login');
        $this->assertDatabaseCount('comments', 0);
    }

    /**
     * コメント本文が空の場合にバリデーションエラーが発生することをテスト
     *
     * @return void
     */
    public function test_comment_body_is_required(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $post = Post::factory()->create();

        $response = $this->post(route('posts.comments.store', $post->id), [
            'body' => '',
        ]);

        $response->assertSessionHasErrors('body');
        $this->assertDatabaseCount('comments', 0);
    }
}
