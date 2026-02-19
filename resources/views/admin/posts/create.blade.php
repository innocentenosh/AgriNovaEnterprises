@extends('layouts.admin')
@section('title', 'Create Post')
@section('page-title', 'Create New Post')
@section('breadcrumb', 'Content / Posts / Create')

@section('content')
<form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data" class="space-y-6 py-4">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Main content --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Title --}}
            <div class="card p-5">
                <div class="form-group">
                    <label class="form-label">Post Title <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}"
                           class="form-input text-lg font-medium" placeholder="Enter post title..." required>
                    @error('title') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div class="form-group mt-3">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" value="{{ old('slug') }}"
                           class="form-input font-mono text-sm" placeholder="auto-generated-from-title">
                    <p class="text-xs text-gray-400 mt-1">Leave blank to auto-generate from title.</p>
                </div>
            </div>

            {{-- Body --}}
            <div class="card p-5">
                <label class="form-label">Content <span class="text-red-500">*</span></label>
                <textarea name="body" id="body" rows="20"
                          class="form-input font-mono text-sm" placeholder="Write your post content here...">{{ old('body') }}</textarea>
                @error('body') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            {{-- Excerpt --}}
            <div class="card p-5">
                <label class="form-label">Excerpt</label>
                <textarea name="excerpt" rows="3" class="form-input"
                          placeholder="Short summary shown in post listings...">{{ old('excerpt') }}</textarea>
                @error('excerpt') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Sidebar options --}}
        <div class="space-y-5">

            {{-- Publish --}}
            <div class="card p-5 space-y-3">
                <h3 class="font-semibold text-gray-800 dark:text-white text-sm">Publish Settings</h3>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-input">
                        <option value="draft"     {{ old('status','draft') === 'draft'     ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published</option>
                        <option value="scheduled" {{ old('status') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                        <option value="archived"  {{ old('status') === 'archived'  ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Publish Date</label>
                    <input type="datetime-local" name="published_at" value="{{ old('published_at') }}" class="form-input">
                </div>
                <div class="flex items-center space-x-2">
                    <input type="checkbox" name="is_featured" id="is_featured" value="1"
                           class="rounded border-gray-300 text-primary-600"
                           {{ old('is_featured') ? 'checked' : '' }}>
                    <label for="is_featured" class="text-sm text-gray-700 dark:text-gray-300">Mark as Featured</label>
                </div>
                <div class="flex items-center space-x-2">
                    <input type="checkbox" name="allow_comments" id="allow_comments" value="1"
                           class="rounded border-gray-300 text-primary-600"
                           {{ old('allow_comments', 1) ? 'checked' : '' }}>
                    <label for="allow_comments" class="text-sm text-gray-700 dark:text-gray-300">Allow Comments</label>
                </div>
                <div class="flex space-x-2 pt-2">
                    <button type="submit" class="btn-primary flex-1 justify-center">Save Post</button>
                    <a href="{{ route('admin.posts.index') }}" class="btn-secondary">Cancel</a>
                </div>
            </div>

            {{-- Category --}}
            <div class="card p-5">
                <h3 class="font-semibold text-gray-800 dark:text-white text-sm mb-3">Category</h3>
                <select name="category_id" class="form-input">
                    <option value="">— No Category —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tags --}}
            <div class="card p-5">
                <h3 class="font-semibold text-gray-800 dark:text-white text-sm mb-3">Tags</h3>
                <div class="space-y-2 max-h-48 overflow-y-auto">
                    @foreach($tags as $tag)
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                               class="rounded border-gray-300 text-primary-600"
                               {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}>
                        <span class="text-sm text-gray-700 dark:text-gray-300">{{ $tag->name }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Featured Image --}}
            <div class="card p-5">
                <h3 class="font-semibold text-gray-800 dark:text-white text-sm mb-3">Featured Image</h3>
                <div x-data="imagePreview()" class="space-y-3">
                    <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-4 text-center cursor-pointer hover:border-primary-400 transition-colors"
                         @click="$refs.imgInput.click()">
                        <template x-if="preview">
                            <img :src="preview" class="w-full h-32 object-cover rounded-lg mb-2">
                        </template>
                        <template x-if="!preview">
                            <div class="py-4">
                                <svg class="w-8 h-8 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <p class="text-xs text-gray-400">Click to upload image</p>
                                <p class="text-xs text-gray-400">JPG, PNG, WebP up to 5MB</p>
                            </div>
                        </template>
                    </div>
                    <input type="file" name="featured_image" x-ref="imgInput" @change="showPreview($event)"
                           accept="image/*" class="hidden">
                </div>
                @error('featured_image') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>
</form>

<script>
function imagePreview() {
    return {
        preview: null,
        showPreview(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = e => this.preview = e.target.result;
            reader.readAsDataURL(file);
        }
    }
}
</script>
@endsection
