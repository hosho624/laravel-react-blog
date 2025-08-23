<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 投稿一覧ページが表示されることをテスト
     *
     * @return void
     */
    public function test_index_page_can_be_rendered(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->component('Welcome'));
    }

    /**
     * 認証済みユーザーが投稿作成ページにアクセスできることをテスト
     *
     * @return void
     */
    public function test_create_page_can_be_rendered_for_authenticated_users(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/posts/create');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->component('Posts/Create'));
    }

    /**
     * ゲストユーザーが投稿作成ページにリダイレクトされることをテスト
     *
     * @return void
     */
    public function test_create_page_redirects_guests(): void
    {
        $response = $this->get('/posts/create');

        $response->assertRedirect('/login');
    }

    /**
     * 認証済みユーザーが投稿を保存できることをテスト
     *
     * @return void
     */
    public function test_authenticated_user_can_store_a_post(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post('/posts', [
            'title' => 'Test Post Title',
            'body' => 'This is the body of the test post.',
            'status' => 1, // 公開
            'tags' => '',
            'image' => null,
        ]);

        $response->assertRedirect(route('posts.show', Post::latest()->first()->id));
        $this->assertDatabaseHas('posts', [
            'user_id' => $user->id,
            'title' => 'Test Post Title',
            'body' => 'This is the body of the test post.',
            'status' => 1,
        ]);
    }

    /**
     * 認証済みユーザーが自分の投稿を編集できることをテスト
     *
     * @return void
     */
    public function test_authenticated_user_can_edit_their_own_post(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $post = Post::factory()->create(['user_id' => $user->id]);

        $response = $this->get("/posts/{$post->id}/edit");

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->component('Posts/Edit'));
    }

    /**
     * 認証済みユーザーが自分の投稿を更新できることをテスト
     *
     * @return void
     */
    public function test_authenticated_user_can_update_their_own_post(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $post = Post::factory()->create(['user_id' => $user->id]);

        $response = $this->patch("/posts/{$post->id}", [
            'title' => 'Updated Post Title',
            'body' => 'Updated body of the test post.',
            'status' => 0, // 下書き
            'tags' => '',
            'image' => null,
        ]);

        $response->assertRedirect(route('posts.show', $post->id));
        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Updated Post Title',
            'body' => 'Updated body of the test post.',
            'status' => 0,
        ]);
    }

    /**
     * 認証済みユーザーが自分の投稿を削除できることをテスト
     *
     * @return void
     */
    public function test_authenticated_user_can_delete_their_own_post(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $post = Post::factory()->create(['user_id' => $user->id]);

        $response = $this->delete("/posts/{$post->id}");

        $response->assertRedirect('/');
        $this->assertSoftDeleted('posts', ['id' => $post->id]);
    }
}
