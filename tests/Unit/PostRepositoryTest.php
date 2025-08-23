<?php

namespace Tests\Unit;

use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use App\Repositories\PostRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostRepositoryTest extends TestCase
{
    use RefreshDatabase;

    protected $postRepository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->postRepository = new PostRepository();
    }

    /**
     * 全ての投稿を取得するテスト
     *
     * @return void
     */
    public function test_get_all_posts(): void
    {
        Post::factory()->count(3)->create();

        $posts = $this->postRepository->getAll();

        $this->assertCount(3, $posts);
    }

    /**
     * ユーザーIDで投稿を取得するテスト
     *
     * @return void
     */
    public function test_get_posts_by_user_id(): void
    {
        $user = User::factory()->create();
        Post::factory()->count(2)->create(['user_id' => $user->id]);
        Post::factory()->count(1)->create(); // Other user's post

        $posts = $this->postRepository->getByUser($user->id);

        $this->assertCount(2, $posts);
        foreach ($posts as $post) {
            $this->assertEquals($user->id, $post->user_id);
        }
    }

    /**
     * 投稿を作成するテスト
     *
     * @return void
     */
    public function test_create_post(): void
    {
        $user = User::factory()->create();
        $data = [
            'user_id' => $user->id,
            'title' => 'New Post Title',
            'body' => 'New Post Body',
            'status' => 1,
        ];

        $post = $this->postRepository->create($user, $data);

        $this->assertInstanceOf(Post::class, $post);
        $this->assertDatabaseHas('posts', $data);
    }

    /**
     * 投稿を更新するテスト
     *
     * @return void
     */
    public function test_update_post(): void
    {
        $post = Post::factory()->create();
        $newData = [
            'title' => 'Updated Title',
            'body' => 'Updated Body',
            'status' => 0,
        ];

        $updatedPost = $this->postRepository->update($post, $newData);

        $this->assertInstanceOf(Post::class, $updatedPost);
        $this->assertEquals($newData['title'], $updatedPost->title);
        $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => 'Updated Title']);
    }

    /**
     * 投稿を削除するテスト
     *
     * @return void
     */
    public function test_delete_post(): void
    {
        $post = Post::factory()->create();

        $result = $this->postRepository->delete($post);

        $this->assertTrue($result);
        $this->assertSoftDeleted('posts', ['id' => $post->id]);
    }

    /**
     * タグを同期するテスト
     *
     * @return void
     */
    public function test_sync_tags(): void
    {
        $post = Post::factory()->create();
        $tag1 = Tag::factory()->create(['name' => 'tag1']);
        $tag2 = Tag::factory()->create(['name' => 'tag2']);
        $tagNames = ['tag1', 'tag2', 'new_tag'];

        $this->postRepository->syncTags($post, $tagNames);

        $this->assertCount(3, $post->tags);
        $this->assertTrue($post->tags->contains('name', 'tag1'));
        $this->assertTrue($post->tags->contains('name', 'tag2'));
        $this->assertTrue($post->tags->contains('name', 'new_tag'));
        $this->assertDatabaseHas('tags', ['name' => 'new_tag']);
        $this->assertDatabaseHas('post_tag', ['post_id' => $post->id, 'tag_id' => $tag1->id]);
        $this->assertDatabaseHas('post_tag', ['post_id' => $post->id, 'tag_id' => $tag2->id]);
    }
}
