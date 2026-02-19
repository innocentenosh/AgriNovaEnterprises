<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'            => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:posts,slug,' . $this->route('post')->id,
            'excerpt'          => 'nullable|string|max:500',
            'body'             => 'required|string',
            'status'           => 'required|in:draft,published,scheduled,archived',
            'published_at'     => 'nullable|date',
            'category_id'      => 'nullable|exists:categories,id',
            'tags'             => 'nullable|array',
            'tags.*'           => 'exists:tags,id',
            'featured_image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_featured'      => 'boolean',
            'allow_comments'   => 'boolean',
        ];
    }
}
