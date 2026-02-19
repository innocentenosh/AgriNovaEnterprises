@extends('layouts.admin')
@section('title', 'Edit Post')
@section('page-title', 'Edit Post')
@section('breadcrumb', 'Content / Posts / Edit')

@section('content')
<form method="POST" action="{{ route('admin.posts.update', $post) }}" enctype="multipart/form-data" class="space-y-6 py-4">
    @csrf @method('PUT')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Main content --}}
        <div class="lg:col-span-2 space-y-5">
            <div class="card p-5">
                <div class="form-group">
                    <label class="form-label">Post Title <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $post->title) }}"
                           class="form-input text-lg font-medium" required>
                    @error('title') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div class="form-group mt-3">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $post->slug) }}"
                           class="form-input font-mono text-sm">
                </div>
            </div>

            <div class="card p-5">
                <label class="form-label">Content <span class="text-red-500">*</span></label>
                <textarea name="body" rows="20" class="form-input font-mono text-sm">{{ old('body', $post->body) }}</textarea>
                @error('body') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="card p-5">
                <label class="form-label">Excerpt</label>
                <textarea name="excerpt" rows="3" class="form-input">{{ old('excerpt', $post->excerpt) }}</textarea>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-5">
            <div class="card p-5 space-y-3">
                <h3 class="font-semibold text-gray-800 dark:text-white text-sm">Publish Settings</h3>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-input">
                        <option value="draft"     {{ old('status',$post->status) === 'draft'     ? 'selected':'' }}>Draft</option>
                        <option value="published" {{ old('status',$post->status) === 'published' ? 'selected':'' }}>Published</option>
                        <option value="scheduled" {{ old('status',$post->status) === 'scheduled' ? 'selected':'' }}>Scheduled</option>
                        <option value="archived"  {{ old('status',$post->status) === 'archived'  ? 'selected':'' }}>Archived</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Publish Date</label>
                    <input type="datetime-local" name="published_at"
                           value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}"
                           class="form-input">
                </div>
                <div class="flex items-center space-x-2">
                    <input type="checkbox" name="is_featured" id="is_featured" value="1"
                           class="rounded border-gray-300 text-primary-600"
                           {{ old('is_featured', $post->is_featured) ? 'checked' : '' }}>
                    <label for="is_featured" class="text-sm text-gray-700 dark:text-gray-300">Mark as Featured</label>
                </div>
                <div class="flex items-center space-x-2">
                    <input type="checkbox" name="allow_comments" id="allow_comments" value="1"
                           class="rounded border-gray-300 text-primary-600"
                           {{ old('allow_comments', $post->allow_comments) ? 'checked' : '' }}>
                    <label for="allow_comments" class="text-sm text-gray-700 dark:text-gray-300">Allow Comments</label>
                </div>
                <div class="flex space-x-2 pt-2">
                    <button type="submit" class="btn-primary flex-1 justify-center">Update Post</button>
                    <a href="{{ route('admin.posts.index') }}" class="btn-secondary">Cancel</a>
                </div>
            </div>

            <div class="card p-5">
                <h3 class="font-semibold text-gray-800 dark:text-white text-sm mb-3">Category</h3>
                <select name="category_id" class="form-input">
                    <option value="">— No Category —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id',$post->category_id) == $cat->id ? 'selected':'' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="card p-5">
                <h3 class="font-semibold text-gray-800 dark:text-white text-sm mb-3">Tags</h3>
                <div class="space-y-2 max-h-48 overflow-y-auto">
                    @php $postTagIds = $post->tags->pluck('id')->toArray(); @endphp
                    @foreach($tags as $tag)
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                               class="rounded border-gray-300 text-primary-600"
                               {{ in_array($tag->id, old('tags', $postTagIds)) ? 'checked' : '' }}>
                        <span class="text-sm text-gray-700 dark:text-gray-300">{{ $tag->name }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            <div class="card p-5">
                <h3 class="font-semibold text-gray-800 dark:text-white text-sm mb-3">Featured Image</h3>
                @if($post->featuredImage)
                <div class="mb-3">
                    <img src="{{ $post->featuredImage->url }}" class="w-full h-32 object-cover rounded-lg" alt="">
                    <p class="text-xs text-gray-400 mt-1">Current image — upload a new one to replace.</p>
                </div>
                @endif
                <input type="file" name="featured_image" accept="image/*" class="form-input p-1.5 text-xs">
                @error('featured_image') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>
</form>
@endsection
