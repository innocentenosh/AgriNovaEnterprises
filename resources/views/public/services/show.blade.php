@extends('layouts.app')
@section('meta_title', $service->title . ' | AgriNova Services')

@section('content')
<section class="bg-gradient-to-br from-primary-800 to-primary-600 py-16">
    <div class="container mx-auto px-4 lg:px-6 text-white">
        <a href="{{ route('services.index') }}" class="text-primary-200 hover:text-white text-sm mb-4 inline-flex items-center space-x-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            <span>All Services</span>
        </a>
        <h1 class="text-4xl font-bold">{{ $service->title }}</h1>
        @if($service->short_description)
        <p class="text-primary-100 mt-3 text-lg max-w-2xl">{{ $service->short_description }}</p>
        @endif
    </div>
</section>

<section class="py-16 bg-white dark:bg-gray-950">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <div class="lg:col-span-2">
                @if($service->featuredImage)
                <img src="{{ $service->featuredImage->url }}" alt="{{ $service->title }}" class="w-full rounded-2xl shadow-lg mb-8">
                @endif
                <div class="prose prose-lg dark:prose-invert max-w-none">
                    {!! nl2br(e($service->description)) !!}
                </div>
            </div>
            <div class="space-y-6">
                <div class="bg-primary-50 dark:bg-primary-900/20 rounded-2xl p-6">
                    <h3 class="font-bold text-gray-800 dark:text-white mb-4">Get This Service</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Contact us to learn how we can help your farm or community.</p>
                    <a href="{{ route('contact.index') }}" class="block w-full text-center px-5 py-3 bg-primary-600 hover:bg-primary-700 text-white rounded-xl font-semibold transition-colors">
                        Contact Us
                    </a>
                </div>
                @if($related->count())
                <div>
                    <h3 class="font-bold text-gray-800 dark:text-white mb-4 text-sm uppercase tracking-wider">Other Services</h3>
                    <div class="space-y-3">
                        @foreach($related as $rel)
                        <a href="{{ route('services.show', $rel) }}" class="flex items-center space-x-3 p-3 bg-gray-50 dark:bg-gray-800 rounded-xl hover:bg-primary-50 dark:hover:bg-primary-900/20 transition-colors group">
                            <div class="w-8 h-8 bg-primary-100 dark:bg-primary-900/30 rounded-lg flex-shrink-0"></div>
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300 group-hover:text-primary-600 transition-colors">{{ $rel->title }}</span>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
