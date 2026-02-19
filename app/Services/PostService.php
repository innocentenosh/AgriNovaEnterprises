<?php

namespace App\Services;

use App\Models\Post;
use App\Repositories\Interfaces\PostRepositoryInterface;
use App\Services\Interfaces\PostServiceInterface;
use App\Services\MediaService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class PostService implements PostServiceInterface
{
    public function __construct(
        private readonly PostRepositoryInterface $postRepository,
        private readonly MediaService $mediaService,
    ) {}

    public function createPost(array $data, ?UploadedFile $image = null): Post
    {
        return DB::transaction(function () use ($data, $image) {
            if ($image) {
                $media = $this->mediaService->upload($image, 'posts');
                $data['featured_image_id'] = $media->id;
            }

            $tags = $data['tags'] ?? [];
            unset($data['tags']);

            $post = $this->postRepository->create($data);

            if ($tags) {
                $post->tags()->sync($tags);
            }

            return $post->load(['author', 'category', 'featuredImage', 'tags']);
        });
    }

    public function updatePost(int $id, array $data, ?UploadedFile $image = null): Post
    {
        return DB::transaction(function () use ($id, $data, $image) {
            if ($image) {
                $media = $this->mediaService->upload($image, 'posts');
                $data['featured_image_id'] = $media->id;
            }

            $tags = $data['tags'] ?? null;
            unset($data['tags']);

            $post = $this->postRepository->update($id, $data);

            if ($tags !== null) {
                $post->tags()->sync($tags);
            }

            return $post->load(['author', 'category', 'featuredImage', 'tags']);
        });
    }

    public function deletePost(int $id): bool
    {
        return $this->postRepository->delete($id);
    }

    public function publishPost(int $id): Post
    {
        return $this->postRepository->update($id, [
            'status'       => 'published',
            'published_at' => now(),
        ]);
    }

    public function unpublishPost(int $id): Post
    {
        return $this->postRepository->update($id, ['status' => 'draft']);
    }

    public function getAdminList(int $perPage = 20, array $filters = []): LengthAwarePaginator
    {
        return $this->postRepository->paginate($perPage, $filters);
    }
}
