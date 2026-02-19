@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6 py-4">

    {{-- ── STAT CARDS ────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

        <div class="stat-card">
            <div class="stat-icon bg-primary-100 dark:bg-primary-900/30">
                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ $stats['posts'] }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">Blog Posts</p>
                <p class="text-xs text-primary-600">{{ $stats['published'] }} published</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-gold-100 dark:bg-gold-900/30">
                <svg class="w-6 h-6 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ $stats['services'] }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">Services</p>
                <p class="text-xs text-gold-600">Active offerings</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-earth-100 dark:bg-earth-900/30">
                <svg class="w-6 h-6 text-earth-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ $stats['projects'] }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">Projects</p>
                <p class="text-xs text-earth-600">Impact portfolio</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon {{ $stats['unread_messages'] > 0 ? 'bg-red-100 dark:bg-red-900/30' : 'bg-blue-100 dark:bg-blue-900/30' }}">
                <svg class="w-6 h-6 {{ $stats['unread_messages'] > 0 ? 'text-red-600' : 'text-blue-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ $stats['unread_messages'] }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">New Messages</p>
                <p class="text-xs text-blue-600">{{ $stats['pending_comments'] }} pending comments</p>
            </div>
        </div>
    </div>

    {{-- ── MAIN GRID ──────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Recent Posts --}}
        <div class="lg:col-span-2 card">
            <div class="card-header">
                <h3 class="font-semibold text-gray-800 dark:text-white">Recent Posts</h3>
                <a href="{{ route('admin.posts.create') }}" class="btn-primary btn-sm">+ New Post</a>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($recentPosts as $post)
                <div class="flex items-center justify-between px-6 py-3">
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('admin.posts.edit', $post) }}"
                           class="text-sm font-medium text-gray-800 dark:text-white hover:text-primary-600 truncate block">
                            {{ $post->title }}
                        </a>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ $post->author->name }} • {{ $post->created_at->diffForHumans() }}
                        </p>
                    </div>
                    <span class="ml-4 flex-shrink-0
                        @if($post->status === 'published') badge-green
                        @elseif($post->status === 'draft') badge-gray
                        @else badge-gold @endif">
                        {{ ucfirst($post->status) }}
                    </span>
                </div>
                @empty
                <div class="px-6 py-8 text-center text-gray-400 dark:text-gray-500">
                    <p class="text-sm">No posts yet.</p>
                    <a href="{{ route('admin.posts.create') }}" class="text-primary-600 text-sm hover:underline">Create your first post →</a>
                </div>
                @endforelse
            </div>
            @if($recentPosts->count())
            <div class="px-6 py-3 border-t border-gray-100 dark:border-gray-700">
                <a href="{{ route('admin.posts.index') }}" class="text-sm text-primary-600 hover:underline">View all posts →</a>
            </div>
            @endif
        </div>

        {{-- Quick Actions + Messages --}}
        <div class="space-y-6">

            {{-- Quick Actions --}}
            <div class="card">
                <div class="card-header">
                    <h3 class="font-semibold text-gray-800 dark:text-white">Quick Actions</h3>
                </div>
                <div class="card-body grid grid-cols-2 gap-2">
                    <a href="{{ route('admin.posts.create') }}" class="flex flex-col items-center p-3 rounded-lg bg-primary-50 hover:bg-primary-100 dark:bg-primary-900/20 dark:hover:bg-primary-900/30 transition-colors group">
                        <svg class="w-6 h-6 text-primary-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span class="text-xs text-primary-700 font-medium">New Post</span>
                    </a>
                    <a href="{{ route('admin.services.create') }}" class="flex flex-col items-center p-3 rounded-lg bg-gold-50 hover:bg-gold-100 dark:bg-gold-900/20 dark:hover:bg-gold-900/30 transition-colors">
                        <svg class="w-6 h-6 text-gold-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span class="text-xs text-gold-700 font-medium">New Service</span>
                    </a>
                    <a href="{{ route('admin.projects.create') }}" class="flex flex-col items-center p-3 rounded-lg bg-earth-50 hover:bg-earth-100 dark:bg-earth-900/20 dark:hover:bg-earth-900/30 transition-colors">
                        <svg class="w-6 h-6 text-earth-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span class="text-xs text-earth-700 font-medium">New Project</span>
                    </a>
                    <a href="{{ route('admin.media.index') }}" class="flex flex-col items-center p-3 rounded-lg bg-blue-50 hover:bg-blue-100 dark:bg-blue-900/20 dark:hover:bg-blue-900/30 transition-colors">
                        <svg class="w-6 h-6 text-blue-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        <span class="text-xs text-blue-700 font-medium">Upload Media</span>
                    </a>
                </div>
            </div>

            {{-- Recent Messages --}}
            <div class="card">
                <div class="card-header">
                    <h3 class="font-semibold text-gray-800 dark:text-white">Recent Messages</h3>
                    @if($stats['unread_messages'])
                        <span class="badge-red">{{ $stats['unread_messages'] }} new</span>
                    @endif
                </div>
                <div class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($recentMessages as $msg)
                    <a href="{{ route('admin.messages.show', $msg) }}"
                       class="flex items-start px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors block">
                        <div class="w-2 h-2 rounded-full mt-1.5 mr-3 flex-shrink-0
                            {{ $msg->status === 'unread' ? 'bg-red-500' : 'bg-gray-300 dark:bg-gray-600' }}">
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-800 dark:text-white truncate">{{ $msg->name }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ $msg->subject }}</p>
                            <p class="text-xs text-gray-400">{{ $msg->created_at->diffForHumans() }}</p>
                        </div>
                    </a>
                    @empty
                    <div class="px-4 py-6 text-center text-sm text-gray-400">No messages yet.</div>
                    @endforelse
                </div>
                @if($recentMessages->count())
                <div class="px-4 py-3 border-t border-gray-100 dark:border-gray-700">
                    <a href="{{ route('admin.messages.index') }}" class="text-sm text-primary-600 hover:underline">View all →</a>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ── ACTIVITY LOG ────────────────────────────────────────── --}}
    <div class="card">
        <div class="card-header">
            <h3 class="font-semibold text-gray-800 dark:text-white">Recent Activity</h3>
            <a href="{{ route('admin.activity.index') }}" class="text-sm text-primary-600 hover:underline">View all</a>
        </div>
        <div class="divide-y divide-gray-100 dark:divide-gray-700">
            @forelse($recentActivity as $log)
            <div class="flex items-center px-6 py-3 space-x-4">
                <img src="{{ $log->user?->avatar_url }}" class="w-7 h-7 rounded-full flex-shrink-0" alt="">
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-gray-700 dark:text-gray-300">
                        <span class="font-medium">{{ $log->user?->name ?? 'System' }}</span>
                        <span class="text-gray-500"> {{ $log->action }}</span>
                        @if($log->model_type)
                            <span class="text-gray-500"> {{ class_basename($log->model_type) }}</span>
                        @endif
                    </p>
                    <p class="text-xs text-gray-400">{{ $log->created_at->diffForHumans() }} • {{ $log->ip_address }}</p>
                </div>
                <span class="badge-gray text-xs">{{ $log->action }}</span>
            </div>
            @empty
            <div class="px-6 py-8 text-center text-sm text-gray-400">No activity yet.</div>
            @endforelse
        </div>
    </div>

</div>
@endsection
