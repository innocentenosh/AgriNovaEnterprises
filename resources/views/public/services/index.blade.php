@extends('layouts.app')
@section('meta_title', 'Our Services | AgriNova Enterprises')
@section('meta_description', 'Comprehensive agricultural services for smallholder farmers in Malawi.')

@section('content')

<section class="bg-gradient-to-br from-primary-800 to-primary-600 py-16">
    <div class="container mx-auto px-4 lg:px-6 text-center text-white">
        <h1 class="text-4xl font-bold mb-3">Our Services</h1>
        <p class="text-primary-100 text-lg max-w-xl mx-auto">Empowering farmers with the tools, knowledge and support they need to thrive.</p>
    </div>
</section>

<section class="py-20 bg-white dark:bg-gray-950">
    <div class="container mx-auto px-4 lg:px-6">
        @if($services->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($services as $service)
            <a href="{{ route('services.show', $service) }}"
               class="group bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl border border-gray-100 dark:border-gray-700 transition-all hover:-translate-y-1">
                @if($service->featuredImage)
                <div class="h-44 overflow-hidden">
                    <img src="{{ $service->featuredImage->url }}" alt="{{ $service->title }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                @else
                <div class="h-44 bg-gradient-to-br from-primary-100 to-primary-200 dark:from-primary-900/50 dark:to-primary-800/50 flex items-center justify-center">
                    <svg class="w-16 h-16 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                @endif
                <div class="p-5">
                    <h3 class="font-bold text-gray-800 dark:text-white mb-2 group-hover:text-primary-600 transition-colors">{{ $service->title }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed line-clamp-3">{{ $service->short_description }}</p>
                    <div class="mt-4 flex items-center text-primary-600 dark:text-primary-400 text-sm font-medium">
                        <span>Learn more</span>
                        <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        @else
        <div class="text-center py-20 text-gray-400">
            <p class="text-lg">No services available yet. Check back soon!</p>
        </div>
        @endif
    </div>
</section>
@endsection
