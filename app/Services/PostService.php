<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Collection;
use App\Repositories\PostRepository;
use App\Repositories\TagRepository;
use App\Repositories\PostImageRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;

class PostService
{
    /**
     * @var PostRepository
     */
    protected PostRepository $postRepository;

    /**
     * @var TagRepository
     */
    protected TagRepository $tagRepository;

    /**
     * @var PostImageRepository
     */
    protected PostImageRepository $postImageRepository;

    /**
     * PostService constructor.
     *
     * @param PostRepository $postRepository
     * @param TagRepository $tagRepository
     * @param PostImageRepository $postImageRepository
     */
    public function __construct(
        PostRepository $postRepository,
        TagRepository $tagRepository,
        PostImageRepository $postImageRepository
    ) {
        $this->postRepository = $postRepository;
        $this->tagRepository = $tagRepository;
        $this->postImageRepository = $postImageRepository;
    }

    /**
     * 公開されている投稿を検索し、ページネートして取得します。
     *
     * @param Request $request
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getPublicPosts(Request $request)
    {
        return $this->postRepository->getPublicPostsWithSearch($request->input('search'));
    }

    /**
     * 全ての投稿を取得します。
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllPosts(): \Illuminate\Support\Collection
    {
        return $this->postRepository->getAll();
    }

    /**
     * 特定のユーザーの投稿を全て取得します。
     *
     * @param User $user
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getUserPosts(User $user): \Illuminate\Support\Collection
    {
        return $this->postRepository->getByUser($user->id);
    }

    /**
     * 投稿詳細を取得します。
     *
     * @param Post $post
     * @return Post
     */
    public function getPostDetail(Post $post): Post
    {
        return $this->postRepository->getPostWithRelations($post);
    }

    /**
     * 新しい投稿を作成します。
     *
     * @param array $data
     * @param User $user
     * @return Post
     */
    public function createPost(array $data, User $user): Post
    {
        return DB::transaction(function () use ($data, $user) {
            $post = $this->postRepository->create($user, $data);
            $this->syncTags($post, $data['tags'] ?? null);
            $this->handleImages($post, $data['images'] ?? null);
            return $post;
        });
    }

    /**
     * 既存の投稿を更新します。
     *
     * @param Post $post
     * @param array $data
     * @return Post
     */
    public function updatePost(Post $post, array $data): Post
    {
        return DB::transaction(function () use ($post, $data) {
            $this->postRepository->update($post, $data);
            $this->syncTags($post, $data['tags'] ?? null);
            $this->updateImages($post, $data['images'] ?? null, $data['existing_image_ids'] ?? []);
            return $post;
        });
    }

    /**
     * 投稿を削除します。
     *
     * @param Post $post
     * @return void
     */
    public function deletePost(Post $post): void
    {
        $this->postRepository->delete($post);
        $this->postImageRepository->deleteByPostId($post->id);
    }

    /**
     * 認証済みユーザーの投稿をステータスでフィルタリングして取得します。
     *
     * @param Request $request
     * @param User $user
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getMyPosts(Request $request, User $user)
    {
        return $this->postRepository->getPostsByUserAndStatus($user, $request->input('status'));
    }

    /**
     * 投稿にタグを同期します。
     *
     * @param Post $post
     * @param string|null $tagNamesString
     * @return void
     */
    private function syncTags(Post $post, ?string $tagNamesString): void
    {
        $tagIds = [];
        if ($tagNamesString) {
            $tagNames = array_map('trim', explode(',', $tagNamesString));
            foreach ($tagNames as $tagName) {
                if (!empty($tagName)) {
                    $tag = $this->tagRepository->firstOrCreate(['name' => $tagName]);
                    $tagIds[] = $tag->id;
                }
            }
        }
        $this->postRepository->syncTags($post, $tagIds);
    }

    /**
     * 新しい画像を投稿に関連付けます。
     *
     * @param Post $post
     * @param array|null $images
     * @return void
     */
    private function handleImages(Post $post, ?array $images): void
    {
        if ($images) {
            foreach ($images as $image) {
                $path = $image->store('post_images', 'public');
                $this->postImageRepository->create($post, ['path' => $path]);
            }
        }
    }

    /**
     * 投稿の画像を更新します（削除と追加）。
     *
     * @param Post $post
     * @param array|null $newImages
     * @param array $existingImageIds
     * @return void
     */
    private function updateImages(Post $post, ?array $newImages, array $existingImageIds): void
    {
        // 削除された画像を処理
        $currentImageIds = $post->images->pluck('id')->toArray();
        $imagesToDelete = array_diff($currentImageIds, $existingImageIds);
        foreach ($imagesToDelete as $imageId) {
            $this->postImageRepository->deleteByPostId($imageId);
        }

        // 新しい画像を追加
        $this->handleImages($post, $newImages);
    }
}
