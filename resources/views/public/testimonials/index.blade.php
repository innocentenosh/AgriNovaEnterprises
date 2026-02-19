@extends('layouts.app')
@section('meta_title', 'Farmer Testimonials | AgriNova Enterprises')
@section('meta_description', 'Real stories from farmers and communities across Malawi who have benefited from AgriNova programs.')

@section('content')
<section class="bg-gradient-to-br from-primary-800 to-primary-600 py-16">
    <div class="container mx-auto px-4 lg:px-6 text-center text-white">
        <h1 class="text-4xl font-bold mb-3">Farmer Stories</h1>
        <p class="text-primary-100 text-lg max-w-xl mx-auto">Real voices from the communities we serve across Malawi.</p>
    </div>
</section>

<section class="py-20 bg-white dark:bg-gray-950">
    <div class="container mx-auto px-4 lg:px-6">
        @if($testimonials->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($testimonials as $t)
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm hover:shadow-lg border border-gray-100 dark:border-gray-700 transition-all flex flex-col">
                <div class="flex text-gold-400 mb-4 text-lg">
                    @for($i = 0; $i < $t->rating; $i++) ★ @endfor
                    @for($i = $t->rating; $i < 5; $i++) <span class="text-gray-200 dark:text-gray-700">★</span> @endfor
                </div>
                <blockquote class="text-gray-600 dark:text-gray-300 leading-relaxed italic flex-1 mb-6">
                    "{{ $t->quote }}"
                </blockquote>
                <div class="flex items-center space-x-3 pt-4 border-t border-gray-100 dark:border-gray-700">
                    @if($t->photo)
                        <img src="{{ $t->photo->url }}" class="w-11 h-11 rounded-full object-cover border-2 border-primary-100" alt="">
                    @else
                        <div class="w-11 h-11 bg-primary-600 rounded-full flex items-center justify-center text-white font-bold text-lg flex-shrink-0">
                            {{ substr($t->author_name, 0, 1) }}
                        </div>
                    @endif
                    <div>
                        <p class="font-bold text-gray-800 dark:text-white text-sm">{{ $t->author_name }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ $t->role }}
                            @if($t->organization) · {{ $t->organization }}@endif
                            @if($t->location) · {{ $t->location }}@endif
                        </p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @if($testimonials->hasPages())
        <div class="mt-10">{{ $testimonials->links() }}</div>
        @endif
        @else
        <div class="text-center py-20 text-gray-400">
            <p class="text-lg">No testimonials yet.</p>
        </div>
        @endif
    </div>
</section>
@endsection
