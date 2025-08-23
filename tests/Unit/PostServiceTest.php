<?php

namespace Tests\Unit;

use App\Models\Post;
use App\Models\User;
use App\Repositories\PostImageRepository;
use App\Repositories\PostRepository;
use App\Services\PostService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Tests\TestCase;

class PostServiceTest extends TestCase
{
    protected $postRepository;
    protected $postImageRepository;
    protected $tagRepository;
    protected $postService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->postRepository = Mockery::mock(PostRepository::class);
        $this->postImageRepository = Mockery::mock(PostImageRepository::class);
        $this->tagRepository = Mockery::mock('App\\Repositories\\TagRepository');
        $this->postService = new PostService($this->postRepository, $this->tagRepository, $this->postImageRepository);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * 投稿一覧取得のテスト
     *
     * @return void
     */
    public function test_get_all_posts(): void
    {
        $this->postRepository->shouldReceive('getAll')->once()->andReturn(collect([new Post(), new Post()]));

        $posts = $this->postService->getAllPosts();

        $this->assertCount(2, $posts);
    }

    /**
     * ユーザーの投稿一覧取得のテスト
     *
     * @return void
     */
    public function test_get_user_posts(): void
    {
        $user = User::factory()->create();
        $this->postRepository->shouldReceive('getByUser')->once()->with($user->id)->andReturn(collect([new Post()]));

        $posts = $this->postService->getUserPosts($user);

        $this->assertCount(1, $posts);
    }

    /**
     * 投稿作成のテスト
     *
     * @return void
     */
    public function test_create_post(): void
    {
        Storage::fake('public');
        // Mock the Storage facade's disk method
        Storage::shouldReceive('disk')
            ->once()
            ->with('public')
            ->andReturn(
                $mockDisk = Mockery::mock(\Illuminate\Filesystem\FilesystemAdapter::class)
            );

        $mockDisk->shouldReceive('putFileAs')
            ->once()
            ->with('post_images', Mockery::type(UploadedFile::class), Mockery::any(), [])
            ->andReturn('post_images/test_image.jpg');

        $user = User::factory()->make(['id' => 1]);
        $data = [
            'title' => 'Test Title',
            'body' => 'Test Body',
            'status' => 1,
            'tags' => 'tag1,tag2',
            'images' => [UploadedFile::fake()->image('post_image.jpg')],
        ];
        $post = new Post();
        $post->id = 1;

        $this->postRepository->shouldReceive('create')->once()->andReturn($post);
        $this->postRepository->shouldReceive('syncTags')->once()->with($post, Mockery::type('array'));
        $this->postImageRepository->shouldReceive('create')->once()->andReturnUsing(function($post, $data) {
            return new \App\Models\PostImage(['path' => $data['path']]);
        });
        $this->tagRepository->shouldReceive('firstOrCreate')->zeroOrMoreTimes()->andReturnUsing(function($args) { return new \App\Models\Tag(['name' => $args['name']]); });

        $result = $this->postService->createPost($data, $user);

        $this->assertInstanceOf(Post::class, $result);
    }

    /**
     * 投稿更新のテスト
     *
     * @return void
     */
    public function test_update_post(): void
    {
        Storage::fake('public');
        // Mock the Storage facade's disk method
        Storage::shouldReceive('disk')
            ->once()
            ->with('public')
            ->andReturn(
                $mockDisk = Mockery::mock(\Illuminate\Filesystem\FilesystemAdapter::class)
            );

        $mockDisk->shouldReceive('putFileAs')
            ->once()
            ->with('post_images', Mockery::type(UploadedFile::class), Mockery::any(), [])
            ->andReturn('post_images/updated_image.png');

        $post = Post::factory()->make(['id' => 1]);
        // Create a dummy PostImage to be "deleted"
        $dummyImage = \App\Models\PostImage::factory()->make(['id' => 100, 'post_id' => $post->id]);
        $post->setRelation('images', collect([$dummyImage])); // Attach dummy image to post

        $data = [
            'title' => 'Updated Title',
            'body' => 'Updated Body',
            'status' => 0,
            'tags' => 'tag3',
            'images' => [UploadedFile::fake()->image('new_image.png')],
            'existing_image_ids' => [], // No existing images to keep, so dummyImage will be deleted
        ];

        $this->postRepository->shouldReceive('update')->once()->andReturn($post);
        $this->postRepository->shouldReceive('syncTags')->once()->with($post, Mockery::type('array'));
        $this->postImageRepository->shouldReceive('deleteByPostId')->once()->with($dummyImage->id)->andReturn(true);
        $this->postImageRepository->shouldReceive('create')->once()->andReturnUsing(function($post, $data) {
            return new \App\Models\PostImage(['path' => $data['path']]);
        });
        $this->tagRepository->shouldReceive('firstOrCreate')->zeroOrMoreTimes()->andReturnUsing(function($args) { return new \App\Models\Tag(['name' => $args['name']]); });

        $result = $this->postService->updatePost($post, $data);

        $this->assertInstanceOf(Post::class, $result);
    }

    /**
     * 投稿削除のテスト
     *
     * @return void
     */
    public function test_delete_post(): void
    {
        $post = Post::factory()->make(['id' => 1]);

        $this->postRepository->shouldReceive('delete')->once()->with(Mockery::type(Post::class))->andReturn(true);
        $this->postImageRepository->shouldReceive('deleteByPostId')->once()->with($post->id)->andReturn(true);

        $this->postService->deletePost($post);

        // Assert that the mocked methods were called
        $this->postRepository->shouldHaveReceived('delete');
        $this->postImageRepository->shouldHaveReceived('deleteByPostId');

        $this->assertTrue(true);
    }
}
