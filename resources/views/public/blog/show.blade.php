@extends('layouts.app')
@section('meta_title', $post->getSeoTitle())
@section('meta_description', $post->getSeoDescription())

@section('content')

<article class="py-12 bg-white dark:bg-gray-950">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-10">

            {{-- Main article --}}
            <div class="lg:col-span-3">

                {{-- Breadcrumb --}}
                <nav class="text-sm text-gray-400 mb-6 flex items-center space-x-2">
                    <a href="{{ route('blog.index') }}" class="hover:text-primary-600">Blog</a>
                    @if($post->category)
                    <span>/</span>
                    <a href="{{ route('blog.category', $post->category) }}" class="hover:text-primary-600">{{ $post->category->name }}</a>
                    @endif
                    <span>/</span>
                    <span class="text-gray-600 dark:text-gray-300 truncate">{{ $post->title }}</span>
                </nav>

                {{-- Header --}}
                @if($post->category)
                <a href="{{ route('blog.category', $post->category) }}"
                   class="inline-block px-3 py-1 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 text-xs font-semibold rounded-full mb-4 hover:bg-primary-200 transition-colors">
                    {{ $post->category->name }}
                </a>
                @endif

                <h1 class="text-3xl lg:text-4xl font-bold text-gray-800 dark:text-white leading-tight mb-4">{{ $post->title }}</h1>

                <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 dark:text-gray-400 mb-8 pb-6 border-b border-gray-100 dark:border-gray-800">
                    <div class="flex items-center space-x-2">
                        <img src="{{ $post->author->avatar_url }}" class="w-7 h-7 rounded-full" alt="">
                        <span>{{ $post->author->name }}</span>
                    </div>
                    <span>{{ $post->published_at?->format('F d, Y') }}</span>
                    <span class="flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <span>{{ number_format($post->views) }} views</span>
                    </span>
                </div>

                {{-- Featured Image --}}
                @if($post->featuredImage)
                <div class="rounded-2xl overflow-hidden mb-8 shadow-lg">
                    <img src="{{ $post->featuredImage->url }}" alt="{{ $post->title }}" class="w-full max-h-96 object-cover">
                </div>
                @endif

                {{-- Body --}}
                <div class="prose prose-lg dark:prose-invert max-w-none prose-headings:font-bold prose-a:text-primary-600 prose-img:rounded-xl">
                    {!! nl2br(e($post->body)) !!}
                </div>

                {{-- Tags --}}
                @if($post->tags->count())
                <div class="flex flex-wrap gap-2 mt-10 pt-6 border-t border-gray-100 dark:border-gray-800">
                    <span class="text-sm text-gray-500 dark:text-gray-400 mr-1">Tags:</span>
                    @foreach($post->tags as $tag)
                    <a href="{{ route('blog.tag', $tag) }}"
                       class="px-3 py-1 text-xs bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 rounded-full hover:bg-primary-50 hover:text-primary-600 transition-colors">
                        #{{ $tag->name }}
                    </a>
                    @endforeach
                </div>
                @endif

                {{-- Related Posts --}}
                @if($related->count())
                <div class="mt-12 pt-8 border-t border-gray-100 dark:border-gray-800">
                    <h3 class="font-bold text-gray-800 dark:text-white text-lg mb-6">Related Articles</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach($related as $rel)
                        <a href="{{ route('blog.show', $rel) }}" class="group">
                            @if($rel->featuredImage)
                            <div class="overflow-hidden rounded-xl h-32 mb-2">
                                <img src="{{ $rel->featuredImage->url }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" alt="">
                            </div>
                            @endif
                            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 group-hover:text-primary-600 transition-colors line-clamp-2">{{ $rel->title }}</h4>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Comments --}}
                @if($post->allow_comments)
                <div class="mt-12 pt-8 border-t border-gray-100 dark:border-gray-800">
                    <h3 class="font-bold text-gray-800 dark:text-white text-lg mb-6">
                        Comments ({{ $post->approvedComments->count() }})
                    </h3>

                    {{-- Approved comments --}}
                    <div class="space-y-6 mb-10">
                        @forelse($post->approvedComments as $comment)
                        <div class="flex space-x-4">
                            <div class="w-9 h-9 bg-primary-100 dark:bg-primary-900/30 rounded-full flex items-center justify-center text-primary-600 font-bold text-sm flex-shrink-0">
                                {{ substr($comment->author_name, 0, 1) }}
                            </div>
                            <div class="flex-1">
                                <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="font-semibold text-sm text-gray-800 dark:text-white">{{ $comment->author_name }}</span>
                                        <span class="text-xs text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">{{ $comment->body }}</p>
                                </div>
                            </div>
                        </div>
                        @empty
                        <p class="text-sm text-gray-400 text-center py-6">No comments yet. Be the first to share your thoughts!</p>
                        @endforelse
                    </div>

                    {{-- Comment form --}}
                    <div class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-6">
                        <h4 class="font-bold text-gray-800 dark:text-white mb-4">Leave a Comment</h4>
                        <form method="POST" action="{{ route('blog.comments.store', $post) }}" class="space-y-4">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Name *</label>
                                    <input type="text" name="author_name" value="{{ old('author_name') }}" required
                                           class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none">
                                    @error('author_name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email *</label>
                                    <input type="email" name="author_email" value="{{ old('author_email') }}" required
                                           class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none">
                                    @error('author_email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Comment *</label>
                                <textarea name="body" rows="4" required
                                          class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none">{{ old('body') }}</textarea>
                                @error('body') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <button type="submit" class="px-6 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-lg transition-colors">
                                Submit Comment
                            </button>
                        </form>
                    </div>
                </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <aside class="space-y-6">
                <div class="sticky top-24">
                    <div class="bg-primary-50 dark:bg-primary-900/20 rounded-2xl p-5">
                        <h3 class="font-bold text-gray-800 dark:text-white text-sm mb-3">Share This Article</h3>
                        <div class="flex space-x-2">
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($post->title) }}"
                               target="_blank" class="flex-1 py-2 bg-gray-900 text-white text-xs rounded-lg text-center hover:bg-gray-700 transition-colors">Twitter</a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                               target="_blank" class="flex-1 py-2 bg-blue-600 text-white text-xs rounded-lg text-center hover:bg-blue-700 transition-colors">Facebook</a>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</article>
@endsection
