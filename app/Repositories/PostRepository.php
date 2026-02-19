<?php

namespace App\Repositories;

use App\Models\Post;
use App\Repositories\Interfaces\PostRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class PostRepository extends BaseRepository implements PostRepositoryInterface
{
    public function __construct(Post $post)
    {
        parent::__construct($post);
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Post::with(['author', 'category', 'featuredImage'])
            ->when($filters['status'] ?? null, fn($q, $s) => $q->where('status', $s))
            ->when($filters['category'] ?? null, fn($q, $c) => $q->where('category_id', $c))
            ->when($filters['search'] ?? null, function ($q, $s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('excerpt', 'like', "%{$s}%");
            })
            ->latest('published_at');

        return $query->paginate($perPage);
    }

    public function getPublished(int $perPage = 12): LengthAwarePaginator
    {
        return Post::with(['author', 'category', 'featuredImage'])
            ->published()
            ->latest('published_at')
            ->paginate($perPage);
    }

    public function getFeatured(int $limit = 3): Collection
    {
        return Post::with(['author', 'category', 'featuredImage'])
            ->published()
            ->featured()
            ->latest('published_at')
            ->limit($limit)
            ->get();
    }

    public function getByCategory(string $categorySlug, int $perPage = 12): LengthAwarePaginator
    {
        return Post::with(['author', 'category', 'featuredImage'])
            ->published()
            ->whereHas('category', fn($q) => $q->where('slug', $categorySlug))
            ->latest('published_at')
            ->paginate($perPage);
    }

    public function getByTag(string $tagSlug, int $perPage = 12): LengthAwarePaginator
    {
        return Post::with(['author', 'category', 'featuredImage'])
            ->published()
            ->whereHas('tags', fn($q) => $q->where('slug', $tagSlug))
            ->latest('published_at')
            ->paginate($perPage);
    }

    public function search(string $query, int $perPage = 12): LengthAwarePaginator
    {
        return Post::with(['author', 'category', 'featuredImage'])
            ->published()
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('excerpt', 'like', "%{$query}%")
                  ->orWhere('body', 'like', "%{$query}%");
            })
            ->latest('published_at')
            ->paginate($perPage);
    }

    public function getRecent(int $limit = 5): Collection
    {
        return Post::with(['featuredImage'])
            ->published()
            ->latest('published_at')
            ->limit($limit)
            ->get();
    }

    public function getRelated(int $postId, int $categoryId, int $limit = 3): Collection
    {
        return Post::with(['author', 'featuredImage'])
            ->published()
            ->where('id', '!=', $postId)
            ->where('category_id', $categoryId)
            ->latest('published_at')
            ->limit($limit)
            ->get();
    }
}
