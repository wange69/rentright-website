@extends('layouts.app')
@section('title', 'Contact Us — RentRight')

@section('content')
<section class="pt-32 pb-20 bg-gradient-to-b from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto" data-aos="fade-up">
            <p class="text-brand-green font-semibold text-sm uppercase tracking-wider mb-3">Contact</p>
            <h1 class="text-4xl sm:text-5xl font-bold mb-6">Get in <span class="gradient-text">Touch</span></h1>
            <p class="text-lg text-gray-600">Have a question, need a demo, or want to discuss enterprise pricing? We'd love to hear from you.</p>
        </div>
    </div>
</section>

<section class="pb-20">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-5 gap-12">
            <div class="lg:col-span-3" data-aos="fade-right">
                @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl text-green-800 text-sm">
                    {{ session('success') }}
                </div>
                @endif
                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Full Name *</label>
                        <input type="text" name="name" id="name" required value="{{ old('name') }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy outline-none transition" placeholder="Your name">
                        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email Address *</label>
                        <input type="email" name="email" id="email" required value="{{ old('email') }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy outline-none transition" placeholder="you@example.com">
                        @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1.5">Phone Number</label>
                        <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy outline-none transition" placeholder="+27 XX XXX XXXX">
                    </div>
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-1.5">Message *</label>
                        <textarea name="message" id="message" rows="5" required class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy outline-none transition resize-none" placeholder="Tell us how we can help...">{{ old('message') }}</textarea>
                        @error('message')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="w-full py-3.5 bg-brand-navy text-white font-semibold rounded-xl hover:bg-blue-800 transition shadow-lg shadow-brand-navy/25">Send Message</button>
                </form>
            </div>
            <div class="lg:col-span-2 space-y-6" data-aos="fade-left">
                <div class="bg-gray-50 rounded-2xl p-6">
                    <h3 class="font-semibold mb-4">Other ways to reach us</h3>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 bg-brand-navy/10 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-brand-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium">Email</p>
                                <a href="mailto:info@orderlyxdevelopment.com" class="text-sm text-brand-navy hover:underline">info@orderlyxdevelopment.com</a>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 bg-brand-green/10 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-brand-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium">WhatsApp</p>
                                <p class="text-sm text-gray-500">Available during business hours</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 bg-brand-red/10 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium">Location</p>
                                <p class="text-sm text-gray-500">South Africa 🇿🇦</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-brand-navy/5 rounded-2xl p-6">
                    <h3 class="font-semibold mb-2">Looking for a demo?</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">We'd love to show you around RentRight. Mention "demo" in your message and we'll set up a personalised walkthrough.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
