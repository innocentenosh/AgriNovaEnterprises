@extends('layouts.admin')
@section('title', 'Blog Posts')
@section('page-title', 'Blog Posts')
@section('breadcrumb', 'Content / Posts')

@section('content')
<div class="space-y-4 py-4">

    {{-- Header --}}
    <div class="page-header">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Manage all blog posts and news articles.</p>
        </div>
        <a href="{{ route('admin.posts.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>New Post</span>
        </a>
    </div>

    {{-- Filters --}}
    <div class="card p-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search posts..." class="form-input w-48">
            <select name="status" class="form-input w-36">
                <option value="">All Statuses</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                <option value="draft"     {{ request('status') === 'draft'     ? 'selected' : '' }}>Draft</option>
                <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                <option value="archived"  {{ request('status') === 'archived'  ? 'selected' : '' }}>Archived</option>
            </select>
            <select name="category" class="form-input w-44">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn-secondary">Filter</button>
            @if(request()->hasAny(['search','status','category']))
                <a href="{{ route('admin.posts.index') }}" class="btn-secondary">Clear</a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Views</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts as $post)
                    <tr>
                        <td class="max-w-xs">
                            <div>
                                <a href="{{ route('admin.posts.edit', $post) }}"
                                   class="font-medium text-gray-800 dark:text-white hover:text-primary-600 block truncate">
                                    {{ $post->title }}
                                </a>
                                @if($post->is_featured)
                                    <span class="badge-gold text-xs">⭐ Featured</span>
                                @endif
                            </div>
                        </td>
                        <td class="text-sm">{{ $post->author?->name }}</td>
                        <td class="text-sm">{{ $post->category?->name ?? '—' }}</td>
                        <td>
                            <span class="
                                @if($post->status === 'published') badge-green
                                @elseif($post->status === 'draft') badge-gray
                                @elseif($post->status === 'scheduled') badge-blue
                                @else badge-red @endif">
                                {{ ucfirst($post->status) }}
                            </span>
                        </td>
                        <td class="text-sm text-gray-500">{{ $post->published_at?->format('M d, Y') ?? '—' }}</td>
                        <td class="text-sm text-gray-500">{{ number_format($post->views) }}</td>
                        <td>
                            <div class="flex items-center justify-end space-x-2">
                                @if($post->status !== 'published')
                                <form method="POST" action="{{ route('admin.posts.publish', $post) }}">
                                    @csrf @method('PATCH')
                                    <button class="btn-primary btn-sm">Publish</button>
                                </form>
                                @else
                                <form method="POST" action="{{ route('admin.posts.unpublish', $post) }}">
                                    @csrf @method('PATCH')
                                    <button class="btn-secondary btn-sm">Unpublish</button>
                                </form>
                                @endif
                                <a href="{{ route('admin.posts.edit', $post) }}" class="btn-secondary btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.posts.destroy', $post) }}"
                                      onsubmit="return confirm('Delete this post?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-12 text-gray-400 dark:text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <p>No posts found.</p>
                            <a href="{{ route('admin.posts.create') }}" class="text-primary-600 hover:underline text-sm">Create your first post →</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($posts->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">
            {{ $posts->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
