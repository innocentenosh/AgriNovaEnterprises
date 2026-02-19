<?php

namespace App\Services\Interfaces;

use App\Models\Post;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;

interface PostServiceInterface
{
    public function createPost(array $data, ?UploadedFile $image = null): Post;
    public function updatePost(int $id, array $data, ?UploadedFile $image = null): Post;
    public function deletePost(int $id): bool;
    public function publishPost(int $id): Post;
    public function unpublishPost(int $id): Post;
    public function getAdminList(int $perPage = 20, array $filters = []): LengthAwarePaginator;
}
