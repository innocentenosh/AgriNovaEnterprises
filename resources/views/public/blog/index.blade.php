@extends('layouts.app')
@section('meta_title', 'Blog & News | AgriNova Enterprises')
@section('meta_description', 'Latest agricultural news, tips, and stories from AgriNova Enterprises Limited.')

@section('content')

{{-- Page Header --}}
<section class="bg-gradient-to-br from-primary-800 to-primary-600 py-16">
    <div class="container mx-auto px-4 lg:px-6 text-center text-white">
        <h1 class="text-4xl font-bold mb-3">Blog & News</h1>
        <p class="text-primary-100 text-lg">Stories, insights and updates from the field</p>
    </div>
</section>

<section class="py-16 bg-white dark:bg-gray-950">
    <div class="container mx-auto px-4 lg:px-6">

        {{-- Search bar --}}
        <form method="GET" action="{{ route('blog.search') }}" class="max-w-lg mx-auto mb-12">
            <div class="flex rounded-xl overflow-hidden shadow-sm border border-gray-200 dark:border-gray-700">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search articles..."
                       class="flex-1 px-4 py-3 text-sm bg-white dark:bg-gray-800 text-gray-700 dark:text-white outline-none">
                <button type="submit" class="px-5 bg-primary-600 hover:bg-primary-700 text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>
            </div>
        </form>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

            {{-- Posts grid --}}
            <div class="lg:col-span-3">
                @if(isset($query) && $query)
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Search results for "<strong>{{ $query }}</strong>" — {{ $posts->total() }} found</p>
                @endif

                @if(isset($category))
                    <div class="flex items-center space-x-2 mb-6">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Category:</span>
                        <span class="px-3 py-1 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 rounded-full text-sm font-medium">{{ $category->name }}</span>
                        <a href="{{ route('blog.index') }}" class="text-xs text-gray-400 hover:text-red-500">✕ Clear</a>
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @forelse($posts as $post)
                    <article class="group bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl border border-gray-100 dark:border-gray-700 transition-all hover:-translate-y-1">
                        @if($post->featuredImage)
                        <div class="overflow-hidden h-44">
                            <img src="{{ $post->featuredImage->url }}" alt="{{ $post->title }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        @endif
                        <div class="p-5">
                            @if($post->category)
                            <a href="{{ route('blog.category', $post->category) }}"
                               class="text-xs font-semibold text-primary-600 dark:text-primary-400 uppercase tracking-wider hover:underline">
                                {{ $post->category->name }}
                            </a>
                            @endif
                            <h2 class="font-bold text-gray-800 dark:text-white mt-1 mb-2 leading-tight group-hover:text-primary-600 transition-colors line-clamp-2">
                                <a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a>
                            </h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400 line-clamp-2 mb-4">{{ $post->excerpt }}</p>
                            <div class="flex items-center justify-between text-xs text-gray-400">
                                <span class="flex items-center space-x-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    <span>{{ $post->author->name }}</span>
                                </span>
                                <span>{{ $post->published_at?->format('M d, Y') }}</span>
                            </div>
                        </div>
                    </article>
                    @empty
                    <div class="col-span-2 py-16 text-center text-gray-400">
                        <svg class="w-16 h-16 mx-auto mb-4 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                        <p class="text-lg font-medium">No articles found</p>
                    </div>
                    @endforelse
                </div>

                @if(method_exists($posts, 'hasPages') && $posts->hasPages())
                <div class="mt-10">{{ $posts->withQueryString()->links() }}</div>
                @endif
            </div>

            {{-- Sidebar --}}
            <aside class="space-y-6">

                {{-- Categories --}}
                @if(isset($categories) && $categories->count())
                <div class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-5">
                    <h3 class="font-bold text-gray-800 dark:text-white mb-4 text-sm uppercase tracking-wider">Categories</h3>
                    <ul class="space-y-2">
                        @foreach($categories as $cat)
                        <li>
                            <a href="{{ route('blog.category', $cat) }}"
                               class="flex items-center justify-between text-sm text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 transition-colors py-1">
                                <span>{{ $cat->name }}</span>
                                <span class="bg-gray-200 dark:bg-gray-700 text-gray-500 dark:text-gray-400 text-xs px-2 py-0.5 rounded-full">{{ $cat->posts_count }}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                {{-- Tags --}}
                @if(isset($tags) && $tags->count())
                <div class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-5">
                    <h3 class="font-bold text-gray-800 dark:text-white mb-4 text-sm uppercase tracking-wider">Tags</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($tags as $tag)
                        <a href="{{ route('blog.tag', $tag) }}"
                           class="px-3 py-1 text-xs bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 text-gray-600 dark:text-gray-300 rounded-full hover:bg-primary-50 hover:border-primary-200 hover:text-primary-600 transition-colors">
                            {{ $tag->name }}
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </aside>
        </div>
    </div>
</section>
@endsection
