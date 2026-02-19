@extends('layouts.app')

@section('meta_title', \App\Models\Setting::get('seo.meta_title', 'AgriNova Enterprises Limited | Malawi Agribusiness NGO'))
@section('meta_description', \App\Models\Setting::get('seo.meta_description', 'Improving food security and farmer incomes in rural Malawi through sustainable agricultural practices.'))

@section('content')

{{-- ── HERO ─────────────────────────────────────────────────── --}}
<section class="relative min-h-[90vh] flex items-center bg-gradient-to-br from-primary-900 via-primary-800 to-primary-700 overflow-hidden">

    {{-- Background pattern --}}
    <div class="absolute inset-0 opacity-10">
        <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid slice">
            <defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse">
                <path d="M 10 0 L 0 0 0 10" fill="none" stroke="white" stroke-width="0.5"/>
            </pattern></defs>
            <rect width="100%" height="100%" fill="url(#grid)"/>
        </svg>
    </div>

    {{-- Decorative circles --}}
    <div class="absolute top-20 right-20 w-64 h-64 bg-gold-400/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-20 left-10 w-96 h-96 bg-primary-500/30 rounded-full blur-3xl"></div>

    <div class="container mx-auto px-4 lg:px-6 relative z-10 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            {{-- Text --}}
            <div class="text-white" x-data x-intersect="$el.classList.add('animate-slide-up')">

                <h1 class="text-4xl lg:text-6xl font-bold leading-tight mb-6">
                    Building
                    <span class="text-gold-400">Resilient</span>
                    Rural Communities
                </h1>
                <p class="text-xl text-primary-100 leading-relaxed mb-8 max-w-lg">
                    AgriNova Enterprises Limited empowers smallholder farmers with knowledge, resources, and sustainable practices to improve food security and livelihoods across Malawi.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('services.index') }}"
                       class="px-8 py-3 bg-gold-500 hover:bg-gold-600 text-white font-semibold rounded-xl transition-all shadow-lg hover:shadow-gold-500/30 hover:-translate-y-0.5">
                        Our Services
                    </a>
                    <a href="{{ route('projects.index') }}"
                       class="px-8 py-3 bg-white/10 hover:bg-white/20 text-white font-semibold rounded-xl border border-white/30 transition-all backdrop-blur-sm">
                        View Projects
                    </a>
                </div>
            </div>

            {{-- Stats card --}}
            <div class="grid grid-cols-2 gap-4">
                @php
                    $stats = [
                        ['value' => \App\Models\Setting::get('impact.farmers_reached', '5000'), 'label' => 'Farmers Reached', 'icon' => '👨‍🌾', 'color' => 'bg-white/10'],
                        ['value' => \App\Models\Setting::get('impact.districts', '8'),          'label' => 'Districts Covered', 'icon' => '🗺️',  'color' => 'bg-gold-500/20'],
                        ['value' => \App\Models\Setting::get('impact.projects', '24'),          'label' => 'Active Projects',   'icon' => '🌱',  'color' => 'bg-white/10'],
                        ['value' => \App\Models\Setting::get('impact.years', '10'),             'label' => 'Years of Impact',   'icon' => '📅',  'color' => 'bg-gold-500/20'],
                    ];
                @endphp
                @foreach($stats as $stat)
                <div class="rounded-2xl {{ $stat['color'] }} backdrop-blur-sm border border-white/20 p-6 text-white text-center hover:scale-105 transition-transform">
                    <div class="text-3xl mb-2">{{ $stat['icon'] }}</div>
                    <div class="text-3xl font-bold text-gold-300">{{ number_format((int)$stat['value']) }}+</div>
                    <div class="text-sm text-primary-100 mt-1">{{ $stat['label'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Wave divider --}}
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 60" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full">
            <path d="M0 60L60 50C120 40 240 20 360 15C480 10 600 20 720 28C840 36 960 44 1080 44C1200 44 1320 36 1380 32L1440 28V60H0Z"
                  class="fill-white dark:fill-gray-950"/>
        </svg>
    </div>
</section>

{{-- ── MISSION STRIP ───────────────────────────────────────────── --}}
<section class="py-16 bg-white dark:bg-gray-950">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['icon' => '🌾', 'title' => 'Food Security',    'desc' => 'Ensuring communities have consistent access to nutritious food through improved farming techniques.'],
                ['icon' => '💰', 'title' => 'Farmer Incomes',   'desc' => 'Connecting farmers to markets and improving yields to increase household incomes.'],
                ['icon' => '🌍', 'title' => 'Sustainability',   'desc' => 'Promoting eco-friendly agriculture that protects land and water for future generations.'],
            ] as $item)
            <div class="flex items-start space-x-4 p-6 rounded-2xl bg-gray-50 dark:bg-gray-900 hover:shadow-md transition-shadow">
                <div class="text-4xl flex-shrink-0">{{ $item['icon'] }}</div>
                <div>
                    <h3 class="font-bold text-gray-800 dark:text-white mb-2">{{ $item['title'] }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed">{{ $item['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── SERVICES ──────────────────────────────────────────────────── --}}
@if($featuredServices->count())
<section class="py-20 bg-gray-50 dark:bg-gray-900">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="text-center mb-14">
            <span class="inline-block px-4 py-1.5 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 text-sm font-semibold rounded-full mb-3">What We Do</span>
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-800 dark:text-white mb-4">Our Services</h2>
            <p class="text-gray-500 dark:text-gray-400 max-w-xl mx-auto">Comprehensive support for farmers from training to market access.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredServices as $service)
            <a href="{{ route('services.show', $service) }}"
               class="group bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm hover:shadow-xl border border-gray-100 dark:border-gray-700 transition-all hover:-translate-y-1">
                <div class="w-12 h-12 bg-primary-100 dark:bg-primary-900/30 rounded-xl flex items-center justify-center mb-4 group-hover:bg-primary-600 transition-colors">
                    @if($service->featuredImage)
                        <img src="{{ $service->featuredImage->url }}" class="w-8 h-8 object-cover rounded-lg" alt="">
                    @else
                        <svg class="w-6 h-6 text-primary-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    @endif
                </div>
                <h3 class="font-bold text-gray-800 dark:text-white mb-2 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors">{{ $service->title }}</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed line-clamp-3">{{ $service->short_description }}</p>
                <div class="mt-4 flex items-center text-primary-600 dark:text-primary-400 text-sm font-medium">
                    <span>Learn more</span>
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>
            @endforeach
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('services.index') }}" class="inline-flex items-center space-x-2 px-8 py-3 bg-primary-600 hover:bg-primary-700 text-white rounded-xl font-semibold transition-colors shadow-lg">
                <span>View All Services</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>
@endif

{{-- ── FEATURED PROJECTS ─────────────────────────────────────────── --}}
@if($featuredProjects->count())
<section class="py-20 bg-white dark:bg-gray-950">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-14">
            <div>
                <span class="inline-block px-4 py-1.5 bg-earth-100 dark:bg-earth-900/30 text-earth-700 dark:text-earth-400 text-sm font-semibold rounded-full mb-3">Our Impact</span>
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-800 dark:text-white">Featured Projects</h2>
            </div>
            <a href="{{ route('projects.index') }}" class="mt-4 sm:mt-0 text-primary-600 dark:text-primary-400 font-medium hover:underline text-sm">View all projects →</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($featuredProjects as $project)
            <a href="{{ route('projects.show', $project) }}"
               class="group relative overflow-hidden rounded-2xl bg-gray-900 h-72 flex flex-col justify-end">
                @if($project->featuredImage)
                    <img src="{{ $project->featuredImage->url }}" alt="{{ $project->title }}"
                         class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-70">
                @else
                    <div class="absolute inset-0 bg-gradient-to-br from-primary-800 to-earth-700"></div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                <div class="relative p-6">
                    <span class="inline-block px-2.5 py-1 text-xs font-medium rounded-full mb-2
                        {{ $project->status === 'ongoing' ? 'bg-green-500/80 text-white' : 'bg-blue-500/80 text-white' }}">
                        {{ ucfirst($project->status) }}
                    </span>
                    <h3 class="text-white font-bold text-lg leading-tight group-hover:text-gold-300 transition-colors">{{ $project->title }}</h3>
                    @if($project->location)
                    <p class="text-gray-300 text-sm mt-1 flex items-center space-x-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                        <span>{{ $project->location }}</span>
                    </p>
                    @endif
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── TESTIMONIALS ──────────────────────────────────────────────── --}}
@if($featuredTestimonials->count())
<section class="py-20 bg-primary-700 dark:bg-primary-900 relative overflow-hidden">
    <div class="absolute inset-0 opacity-5">
        <svg viewBox="0 0 200 200" class="w-full h-full"><path fill="white" d="M40,-62.5C52.2,-55.6,63,-45.5,69.8,-33C76.5,-20.5,79.1,-5.6,77.5,9.4C75.8,24.4,69.8,39.5,60,51.1C50.2,62.7,36.5,70.8,21.9,74.9C7.3,79,-8.2,79.1,-22.8,74.9C-37.4,70.7,-51.1,62.3,-60.7,50.5C-70.3,38.7,-75.8,23.5,-76.4,8.1C-77,-7.3,-72.8,-22.9,-64.7,-35.6C-56.5,-48.3,-44.4,-58.1,-31.3,-64.7C-18.3,-71.3,-4.2,-74.7,8.2,-72.2C20.7,-69.7,27.9,-69.4,40,-62.5Z" transform="translate(100 100)"/></svg>
    </div>
    <div class="container mx-auto px-4 lg:px-6 relative z-10">
        <div class="text-center mb-14">
            <span class="inline-block px-4 py-1.5 bg-white/10 text-white text-sm font-semibold rounded-full mb-3">Farmer Stories</span>
            <h2 class="text-3xl lg:text-4xl font-bold text-white mb-4">What Farmers Say</h2>
            <p class="text-primary-200 max-w-xl mx-auto">Real stories from the communities we serve across Malawi.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($featuredTestimonials as $testimonial)
            <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-2xl p-6 text-white">
                <div class="flex text-gold-400 mb-4">
                    @for($i = 0; $i < $testimonial->rating; $i++) ★ @endfor
                    @for($i = $testimonial->rating; $i < 5; $i++) <span class="text-white/30">★</span> @endfor
                </div>
                <p class="text-primary-100 leading-relaxed mb-6 italic">"{{ $testimonial->quote }}"</p>
                <div class="flex items-center space-x-3">
                    @if($testimonial->photo)
                        <img src="{{ $testimonial->photo->url }}" class="w-10 h-10 rounded-full object-cover border-2 border-white/30" alt="">
                    @else
                        <div class="w-10 h-10 bg-primary-500 rounded-full flex items-center justify-center text-white font-bold">
                            {{ substr($testimonial->author_name, 0, 1) }}
                        </div>
                    @endif
                    <div>
                        <p class="font-semibold text-sm">{{ $testimonial->author_name }}</p>
                        <p class="text-primary-300 text-xs">{{ $testimonial->role }}{{ $testimonial->location ? ' · '.$testimonial->location : '' }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('testimonials.index') }}" class="inline-flex items-center space-x-2 px-8 py-3 bg-white text-primary-700 rounded-xl font-semibold hover:bg-primary-50 transition-colors">
                <span>Read More Stories</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>
@endif

{{-- ── LATEST BLOG ───────────────────────────────────────────────── --}}
@if($latestPosts->count())
<section class="py-20 bg-white dark:bg-gray-950">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-14">
            <div>
                <span class="inline-block px-4 py-1.5 bg-gold-100 dark:bg-gold-900/30 text-gold-700 dark:text-gold-400 text-sm font-semibold rounded-full mb-3">Latest News</span>
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-800 dark:text-white">From Our Blog</h2>
            </div>
            <a href="{{ route('blog.index') }}" class="mt-4 sm:mt-0 text-primary-600 dark:text-primary-400 font-medium hover:underline text-sm">View all articles →</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($latestPosts as $post)
            <article class="group bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl border border-gray-100 dark:border-gray-700 transition-all hover:-translate-y-1">
                @if($post->featuredImage)
                    <div class="overflow-hidden h-48">
                        <img src="{{ $post->featuredImage->url }}" alt="{{ $post->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                @else
                    <div class="h-48 bg-gradient-to-br from-primary-100 to-primary-200 dark:from-primary-900 dark:to-primary-800 flex items-center justify-center">
                        <svg class="w-12 h-12 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                    </div>
                @endif
                <div class="p-5">
                    @if($post->category)
                    <span class="text-xs font-semibold text-primary-600 dark:text-primary-400 uppercase tracking-wider">{{ $post->category->name }}</span>
                    @endif
                    <h3 class="font-bold text-gray-800 dark:text-white mt-1 mb-2 leading-tight group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors line-clamp-2">
                        <a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a>
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 line-clamp-2 mb-4">{{ $post->excerpt }}</p>
                    <div class="flex items-center justify-between text-xs text-gray-400">
                        <span>{{ $post->author->name }}</span>
                        <span>{{ $post->published_at?->format('M d, Y') }}</span>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── CTA BANNER ────────────────────────────────────────────────── --}}
<section class="py-20 bg-gradient-to-r from-earth-700 to-earth-600 dark:from-earth-900 dark:to-earth-800">
    <div class="container mx-auto px-4 lg:px-6 text-center">
        <h2 class="text-3xl lg:text-4xl font-bold text-white mb-4">Ready to Work With Us?</h2>
        <p class="text-earth-200 max-w-xl mx-auto mb-8 text-lg">Join thousands of farmers already benefiting from AgriNova's programs and support.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('contact.index') }}"
               class="px-8 py-3 bg-gold-500 hover:bg-gold-600 text-white font-semibold rounded-xl transition-all shadow-lg hover:-translate-y-0.5">
                Get In Touch
            </a>
            <a href="{{ route('about') }}"
               class="px-8 py-3 bg-white/10 hover:bg-white/20 text-white font-semibold rounded-xl border border-white/30 transition-all">
                Learn About Us
            </a>
        </div>
    </div>
</section>

@endsection
