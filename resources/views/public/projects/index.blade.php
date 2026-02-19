@extends('layouts.app')
@section('meta_title', 'Our Projects | AgriNova Enterprises')
@section('meta_description', 'Explore AgriNova\'s agricultural and community development projects across Malawi.')

@section('content')

{{-- Hero -- inline style used so Tailwind JIT doesn't purge the earth colors --}}

<section class="bg-gradient-to-br from-primary-800 to-primary-600 py-16">
    <div class="container mx-auto px-4 lg:px-6 text-center text-white">
        <h1 class="text-4xl font-bold mb-3">Our Projects</h1>
        <p class="text-primary-100 text-lg max-w-xl mx-auto">Building resilient communities through sustainable agricultural development.</p>
    </div>
</section>

<section class="py-20 bg-white dark:bg-gray-950">
    <div class="container mx-auto px-4 lg:px-6">
        @if($projects->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects as $project)
            <a href="{{ route('projects.show', $project) }}"
               class="group relative overflow-hidden rounded-2xl bg-gray-900 h-72 flex flex-col justify-end shadow-lg hover:shadow-2xl transition-all">
                @if($project->featuredImage)
                    <img src="{{ $project->featuredImage->url }}" alt="{{ $project->title }}"
                         class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-70">
                @else
                    <div class="absolute inset-0" style="background: linear-gradient(135deg, #603913, #009444);"></div>
                @endif
                <div class="absolute inset-0" style="background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.2) 50%, transparent 100%);"></div>
                <div class="relative p-5">
                    <div class="flex items-center justify-between mb-2">
                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full
                            {{ $project->status === 'ongoing' ? 'bg-green-500/80 text-white' : 'bg-blue-500/80 text-white' }}">
                            {{ ucfirst($project->status) }}
                        </span>
                        @if($project->location)
                        <span class="text-gray-300 text-xs flex items-center space-x-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            </svg>
                            <span>{{ $project->location }}</span>
                        </span>
                        @endif
                    </div>
                    <h3 class="text-white font-bold text-lg leading-snug group-hover:text-yellow-300 transition-colors">{{ $project->title }}</h3>
                    @if($project->short_description)
                    <p class="text-gray-300 text-xs mt-1 line-clamp-2">{{ $project->short_description }}</p>
                    @endif
                </div>
            </a>
            @endforeach
        </div>
        @if($projects->hasPages())
        <div class="mt-10">{{ $projects->links() }}</div>
        @endif
        @else
        <div class="text-center py-20 text-gray-400">
            <svg class="w-16 h-16 mx-auto mb-4 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
            </svg>
            <p class="text-lg font-medium">No projects to display yet.</p>
            <p class="text-sm mt-1">Check back soon!</p>
        </div>
        @endif
    </div>
</section>
@endsection