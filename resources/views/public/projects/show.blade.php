@extends('layouts.app')
@section('meta_title', $project->title . ' | AgriNova Projects')

@section('content')
<section class="bg-gradient-to-br from-earth-700 to-earth-600 py-16">
    <div class="container mx-auto px-4 lg:px-6 text-white">
        <a href="{{ route('projects.index') }}" class="text-earth-200 hover:text-white text-sm mb-4 inline-flex items-center space-x-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            <span>All Projects</span>
        </a>
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-4xl font-bold mb-2">{{ $project->title }}</h1>
                <div class="flex flex-wrap gap-3 text-sm text-earth-200">
                    @if($project->location)<span>📍 {{ $project->location }}</span>@endif
                    @if($project->funder)<span>💰 {{ $project->funder }}</span>@endif
                    @if($project->start_date)<span>📅 {{ $project->start_date->format('M Y') }}@if($project->end_date) — {{ $project->end_date->format('M Y') }}@endif</span>@endif
                </div>
            </div>
            <span class="px-4 py-2 text-sm font-semibold rounded-full
                {{ $project->status === 'ongoing' ? 'bg-green-500/80 text-white' : 'bg-blue-500/80 text-white' }}">
                {{ ucfirst($project->status) }}
            </span>
        </div>
    </div>
</section>

<section class="py-16 bg-white dark:bg-gray-950">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <div class="lg:col-span-2">
                @if($project->featuredImage)
                <img src="{{ $project->featuredImage->url }}" alt="{{ $project->title }}" class="w-full rounded-2xl shadow-lg mb-8">
                @endif
                @if($project->short_description)
                <p class="text-xl text-gray-600 dark:text-gray-300 leading-relaxed mb-6 font-light">{{ $project->short_description }}</p>
                @endif
                <div class="prose prose-lg dark:prose-invert max-w-none">
                    {!! nl2br(e($project->description)) !!}
                </div>
                @if($project->tags->count())
                <div class="flex flex-wrap gap-2 mt-8 pt-6 border-t border-gray-100 dark:border-gray-800">
                    @foreach($project->tags as $tag)
                    <span class="px-3 py-1 text-xs bg-gray-100 dark:bg-gray-800 text-gray-500 rounded-full">#{{ $tag->name }}</span>
                    @endforeach
                </div>
                @endif
            </div>
            <div class="space-y-6">
                @if($project->impact_metrics)
                <div class="bg-primary-50 dark:bg-primary-900/20 rounded-2xl p-6">
                    <h3 class="font-bold text-gray-800 dark:text-white mb-4">Impact Metrics</h3>
                    <div class="space-y-3">
                        @foreach($project->impact_metrics as $key => $value)
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500 dark:text-gray-400 capitalize">{{ str_replace('_', ' ', $key) }}</span>
                            <span class="font-bold text-primary-600 dark:text-primary-400">{{ number_format($value) }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
                <div class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-6">
                    <h3 class="font-bold text-gray-800 dark:text-white mb-4">Project Details</h3>
                    <dl class="space-y-3 text-sm">
                        @if($project->client)<div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Client</dt><dd class="font-medium text-gray-800 dark:text-white">{{ $project->client }}</dd></div>@endif
                        @if($project->funder)<div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Funder</dt><dd class="font-medium text-gray-800 dark:text-white">{{ $project->funder }}</dd></div>@endif
                        @if($project->location)<div class="flex justify-between"><dt class="text-gray-500 dark:text-gray-400">Location</dt><dd class="font-medium text-gray-800 dark:text-white">{{ $project->location }}</dd></div>@endif
                    </dl>
                </div>
                <a href="{{ route('contact.index') }}" class="block w-full text-center px-5 py-3 bg-primary-600 hover:bg-primary-700 text-white rounded-xl font-semibold transition-colors">
                    Partner With Us
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
