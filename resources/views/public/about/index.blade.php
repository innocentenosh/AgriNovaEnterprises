@extends('layouts.app')
@section('meta_title', 'About Us | AgriNova Enterprises Limited')
@section('meta_description', 'Learn about AgriNova Enterprises Limited — our mission, vision, and the team behind our work in Malawi.')

@section('content')

{{-- Hero --}}
<section class="bg-gradient-to-br from-primary-800 to-primary-600 py-16">
    <div class="container mx-auto px-4 lg:px-6 text-center text-white">
        <h1 class="text-4xl font-bold mb-3">About AgriNova Enterprises Limited</h1>
        <p class="text-primary-100 text-lg max-w-xl mx-auto"> We are a Malawian agribusiness NGO dedicated to transforming rural agriculture and improving the lives of smallholder farmers across the Northern Region.</p>
    </div>
</section>

{{-- Mission / Vision --}}
<section class="py-20 bg-white dark:bg-gray-950">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
            <div class="bg-primary-50 dark:bg-primary-900/20 rounded-2xl p-8 border-l-4 border-primary-600">
                <div class="text-3xl mb-4">🎯</div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-3">Our Mission</h2>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                    To improve food security and increase farmer incomes in rural Malawi by providing access to modern agricultural technologies, markets, training, and sustainable farming practices.
                </p>
            </div>
            <div class="bg-yellow-50 dark:bg-yellow-900/20 rounded-2xl p-8 border-l-4 border-yellow-500">
                <div class="text-3xl mb-4">👁️</div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-3">Our Vision</h2>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                    A Malawi where every smallholder farmer has the resources, knowledge, and market access needed to achieve sustainable livelihoods and contribute to national food security.
                </p>
            </div>
        </div>

        {{-- Core values --}}
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-4">Our Core Values</h2>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-20">
            @foreach([
                ['icon' => '🌱', 'title' => 'Sustainability',  'desc' => 'Protecting land for future generations'],
                ['icon' => '🤝', 'title' => 'Partnership',     'desc' => 'Collaborating with communities'],
                ['icon' => '💡', 'title' => 'Innovation',      'desc' => 'Embracing new farming solutions'],
                ['icon' => '⚖️', 'title' => 'Integrity',       'desc' => 'Transparent and accountable'],
            ] as $v)
            <div class="text-center p-5 bg-gray-50 dark:bg-gray-800 rounded-2xl hover:shadow-md transition-shadow">
                <div class="text-3xl mb-3">{{ $v['icon'] }}</div>
                <h3 class="font-bold text-gray-800 dark:text-white text-sm mb-1">{{ $v['title'] }}</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $v['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Team --}}
@if($team->count())
<section class="py-20 bg-gray-50 dark:bg-gray-900">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="text-center mb-14">
            <span class="inline-block px-4 py-1.5 bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-400 text-sm font-semibold rounded-full mb-3">Our People</span>
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-800 dark:text-white">Meet the Team</h2>
            <p class="text-gray-500 dark:text-gray-400 mt-2 max-w-xl mx-auto">The passionate people working every day to support Malawian farmers.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($team as $member)
            <div class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-shadow group text-center">
                <div class="h-48 overflow-hidden bg-primary-50 dark:bg-primary-900/30 flex items-center justify-center">
                    @if($member->photo)
                        <img src="{{ $member->photo->url }}" alt="{{ $member->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                        <div class="w-20 h-20 bg-primary-600 rounded-full flex items-center justify-center text-3xl text-white font-bold">
                            {{ substr($member->name, 0, 1) }}
                        </div>
                    @endif
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-gray-800 dark:text-white">{{ $member->name }}</h3>
                    <p class="text-primary-600 dark:text-primary-400 text-sm font-medium">{{ $member->position }}</p>
                    @if($member->department)
                    <p class="text-xs text-gray-400 mt-0.5">{{ $member->department }}</p>
                    @endif
                    @if($member->bio)
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-3 line-clamp-3 leading-relaxed">{{ $member->bio }}</p>
                    @endif
                    <div class="flex justify-center space-x-2 mt-4">
                        @if($member->linkedin)
                        <a href="{{ $member->linkedin }}" target="_blank"
                           class="w-7 h-7 bg-blue-600 rounded-lg flex items-center justify-center text-white hover:bg-blue-700 transition-colors">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        </a>
                        @endif
                        @if($member->email)
                        <a href="mailto:{{ $member->email }}"
                           class="w-7 h-7 bg-gray-600 rounded-lg flex items-center justify-center text-white hover:bg-gray-700 transition-colors">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CTA --}}
<section class="py-16 text-white text-center" style="background: linear-gradient(135deg, #009444, #007d3a);">
    <div class="container mx-auto px-4 lg:px-6">
        <h2 class="text-3xl font-bold mb-4">Want to Partner With Us?</h2>
        <p class="mb-8 max-w-xl mx-auto text-lg" style="color: rgba(255,255,255,0.85);">We welcome collaborations with NGOs, government agencies, and private sector partners committed to agricultural development in Malawi.</p>
        <a href="{{ route('contact.index') }}"
           class="inline-block px-8 py-3 font-semibold rounded-xl transition-all shadow-lg hover:-translate-y-0.5"
           style="background-color: #DDA827; color: white;">
            Get In Touch
        </a>
    </div>
</section>

@endsection