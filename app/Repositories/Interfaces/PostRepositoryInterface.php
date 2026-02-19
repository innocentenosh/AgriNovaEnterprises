<?php

namespace App\Repositories\Interfaces;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface PostRepositoryInterface extends BaseRepositoryInterface
{
    public function getPublished(int $perPage = 12): LengthAwarePaginator;
    public function getFeatured(int $limit = 3): Collection;
    public function getByCategory(string $categorySlug, int $perPage = 12): LengthAwarePaginator;
    public function getByTag(string $tagSlug, int $perPage = 12): LengthAwarePaginator;
    public function search(string $query, int $perPage = 12): LengthAwarePaginator;
    public function getRecent(int $limit = 5): Collection;
    public function getRelated(int $postId, int $categoryId, int $limit = 3): Collection;
}
