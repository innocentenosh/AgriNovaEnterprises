@extends('layouts.app')
@section('meta_title', 'Contact Us | AgriNova Enterprises')
@section('meta_description', 'Get in touch with AgriNova Enterprises Limited in Rumphi District, Malawi.')

@section('content')

<section class="bg-gradient-to-br from-primary-800 to-primary-600 py-16">
    <div class="container mx-auto px-4 lg:px-6 text-center text-white">
        <h1 class="text-4xl font-bold mb-3">Contact Us</h1>
        <p class="text-primary-100 text-lg max-w-xl mx-auto">We'd love to hear from you. Reach out and we'll respond as soon as possible.</p>
    </div>
</section>

<section class="py-20 bg-white dark:bg-gray-950">
    <div class="container mx-auto px-4 lg:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">

            {{-- Contact Info --}}
            <div class="lg:col-span-2 space-y-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-2">Get In Touch</h2>
                    <p class="text-gray-500 dark:text-gray-400 leading-relaxed">Whether you're a farmer seeking support, a partner looking to collaborate, or a donor interested in our work — we welcome your message.</p>
                </div>

                <div class="space-y-4">
                    <div class="flex items-start space-x-4 p-4 bg-gray-50 dark:bg-gray-800 rounded-xl">
                        <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800 dark:text-white text-sm">Address</p>
                            <p class="text-gray-500 dark:text-gray-400 text-sm">{{ \App\Models\Setting::get('site.address', 'Rumphi District, Malawi') }}</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4 p-4 bg-gray-50 dark:bg-gray-800 rounded-xl">
                        <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800 dark:text-white text-sm">Email</p>
                            <a href="mailto:{{ \App\Models\Setting::get('site.email', 'info@agrinova.mw') }}"
                               class="text-primary-600 dark:text-primary-400 hover:underline text-sm">
                                {{ \App\Models\Setting::get('site.email', 'info@agrinova.mw') }}
                            </a>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4 p-4 bg-gray-50 dark:bg-gray-800 rounded-xl">
                        <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800 dark:text-white text-sm">Phone</p>
                            <a href="tel:{{ \App\Models\Setting::get('site.phone') }}"
                               class="text-primary-600 dark:text-primary-400 hover:underline text-sm">
                                {{ \App\Models\Setting::get('site.phone', '+265 999 000 000') }}
                            </a>
                        </div>
                    </div>
                </div>

                <div class="bg-primary-50 dark:bg-primary-900/20 rounded-xl p-5">
                    <h3 class="font-semibold text-gray-800 dark:text-white text-sm mb-3">Office Hours</h3>
                    <div class="space-y-1 text-sm text-gray-500 dark:text-gray-400">
                        <div class="flex justify-between"><span>Monday – Friday</span><span class="font-medium text-gray-700 dark:text-gray-300">7:30 AM – 5:00 PM</span></div>
                        <div class="flex justify-between"><span>Saturday</span><span class="font-medium text-gray-700 dark:text-gray-300">8:00 AM – 12:00 PM</span></div>
                        <div class="flex justify-between"><span>Sunday</span><span class="text-gray-400">Closed</span></div>
                    </div>
                </div>
            </div>

            {{-- Contact Form --}}
            <div class="lg:col-span-3">
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 p-8">
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Send Us a Message</h2>

                    @if(session('success'))
                    <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-xl flex items-center space-x-3">
                        <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-green-700 dark:text-green-400 text-sm">{{ session('success') }}</p>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" class="space-y-5">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Full Name *</label>
                                <input type="text" name="name" value="{{ old('name') }}" required
                                       class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-colors"
                                       placeholder="Your full name">
                                @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email Address *</label>
                                <input type="email" name="email" value="{{ old('email') }}" required
                                       class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-colors"
                                       placeholder="your@email.com">
                                @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Phone Number</label>
                                <input type="text" name="phone" value="{{ old('phone') }}"
                                       class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-colors"
                                       placeholder="+265 999 000 000">
                            </div>

                            {{-- ✅ Custom Alpine.js dropdown — fully styled, no browser defaults --}}
                            <div x-data="customSelect('{{ old('subject', '') }}')" class="relative">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Subject *</label>

                                {{-- Hidden real input submitted with form --}}
                                <input type="hidden" name="subject" :value="selected">

                                {{-- Trigger button --}}
                                <button type="button"
                                        @click="open = !open"
                                        @keydown.escape="open = false"
                                        class="w-full px-4 py-2.5 text-sm rounded-xl border text-left flex items-center justify-between transition-colors outline-none"
                                        :class="open
                                            ? 'border-primary-500 ring-2 ring-primary-500 bg-white dark:bg-gray-700'
                                            : 'border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 hover:border-primary-400'"
                                        :class="selected ? 'text-gray-800 dark:text-white' : 'text-gray-400 dark:text-gray-400'">
                                    <span x-text="selectedLabel || 'Select a subject'"></span>
                                    <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 flex-shrink-0"
                                         :class="open ? 'rotate-180' : ''"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>

                                {{-- Dropdown list --}}
                                <div x-show="open"
                                     x-transition:enter="transition ease-out duration-150"
                                     x-transition:enter-start="opacity-0 -translate-y-1"
                                     x-transition:enter-end="opacity-100 translate-y-0"
                                     x-transition:leave="transition ease-in duration-100"
                                     x-transition:leave-start="opacity-100 translate-y-0"
                                     x-transition:leave-end="opacity-0 -translate-y-1"
                                     @click.outside="open = false"
                                     class="absolute z-50 w-full mt-1 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-xl shadow-xl overflow-hidden">
                                    <template x-for="option in options" :key="option.value">
                                        <button type="button"
                                                @click="select(option)"
                                                class="w-full px-4 py-2.5 text-sm text-left transition-colors flex items-center justify-between"
                                                :class="selected === option.value
                                                    ? 'bg-primary-600 text-white font-medium'
                                                    : 'text-gray-700 dark:text-gray-200 hover:bg-primary-50 dark:hover:bg-primary-900/30 hover:text-primary-700 dark:hover:text-primary-300'">
                                            <span x-text="option.label"></span>
                                            {{-- Checkmark on selected --}}
                                            <svg x-show="selected === option.value"
                                                 class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </button>
                                    </template>
                                </div>

                                @error('subject') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Message *</label>
                            <textarea name="message" rows="5" required
                                      class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-white focus:ring-2 focus:ring-primary-500 outline-none transition-colors resize-none"
                                      placeholder="Tell us how we can help you...">{{ old('message') }}</textarea>
                            @error('message') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <button type="submit"
                                class="w-full py-3 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-xl transition-all shadow-lg hover:shadow-primary-500/30 hover:-translate-y-0.5 flex items-center justify-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                            <span>Send Message</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Alpine component for custom select --}}
<script>
function customSelect(oldValue) {
    const options = [
        { value: 'General Inquiry',      label: 'General Inquiry' },
        { value: 'Partnership',          label: 'Partnership Opportunity' },
        { value: 'Farmer Support',       label: 'Farmer Support' },
        { value: 'Donation / Funding',   label: 'Donation / Funding' },
        { value: 'Volunteer',            label: 'Volunteer' },
        { value: 'Media / Press',        label: 'Media / Press' },
        { value: 'Other',               label: 'Other' },
    ];

    const matched = options.find(o => o.value === oldValue);

    return {
        open: false,
        selected: oldValue || '',
        selectedLabel: matched ? matched.label : '',
        options,

        select(option) {
            this.selected = option.value;
            this.selectedLabel = option.label;
            this.open = false;
        }
    }
}
</script>

@endsection