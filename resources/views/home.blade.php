@extends('layouts.app')

@section('content')

{{-- HERO --}}
<section class="relative min-h-screen flex items-center overflow-hidden pt-20">
    {{-- Background decoration --}}
    <div class="absolute inset-0 -z-10">
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-gradient-to-bl from-red-50 via-blue-50 to-transparent rounded-full blur-3xl opacity-60"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-gradient-to-tr from-green-50 to-transparent rounded-full blur-3xl opacity-40"></div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <div data-aos="fade-right">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-brand-navy/5 rounded-full text-brand-navy text-sm font-medium mb-6">
                    <span class="w-2 h-2 bg-brand-green rounded-full animate-pulse"></span>
                    Now available in South Africa
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold leading-[1.1] tracking-tight mb-6">
                    Manage Your Rental Properties
                    <span class="gradient-text">Like a Pro</span>
                </h1>
                <p class="text-lg sm:text-xl text-gray-600 leading-relaxed mb-8 max-w-lg">
                    SA's smartest rental management platform. Track tenants, collect rent, handle maintenance — all in one app.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#download" class="inline-flex items-center gap-2 px-7 py-3.5 bg-brand-green text-white font-semibold rounded-full hover:bg-green-600 transition shadow-lg shadow-green-500/25 text-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Download App
                    </a>
                    <a href="#demo" class="inline-flex items-center gap-2 px-7 py-3.5 border-2 border-brand-navy text-brand-navy font-semibold rounded-full hover:bg-brand-navy hover:text-white transition text-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Watch Demo
                    </a>
                </div>
                <div class="mt-10 flex items-center gap-6 text-sm text-gray-500">
                    <div class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-brand-green" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        Free forever plan
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-brand-green" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        No credit card
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-brand-green" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        POPIA compliant
                    </div>
                </div>
            </div>

            {{-- Phone mockup --}}
            <div data-aos="fade-left" data-aos-delay="200" class="relative flex justify-center">
                <div class="relative w-[280px] h-[560px] bg-gray-900 rounded-[3rem] p-3 shadow-2xl shadow-gray-900/30 ring-1 ring-gray-800">
                    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-32 h-6 bg-gray-900 rounded-b-2xl z-10"></div>
                    <div class="w-full h-full bg-white rounded-[2.2rem] overflow-hidden">
                        {{-- Dashboard mockup --}}
                        <div class="p-4 bg-gradient-to-b from-brand-navy to-blue-800 text-white">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <p class="text-xs opacity-70">Welcome back</p>
                                    <p class="text-sm font-semibold">Bradley W.</p>
                                </div>
                                <div class="w-8 h-8 bg-white/20 rounded-full"></div>
                            </div>
                            <div class="bg-white/10 rounded-xl p-3 mb-2">
                                <p class="text-xs opacity-70">Total Income</p>
                                <p class="text-xl font-bold">R 47,500</p>
                                <div class="flex items-center gap-1 mt-1">
                                    <svg class="w-3 h-3 text-green-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                                    <span class="text-xs text-green-400">+12% this month</span>
                                </div>
                            </div>
                        </div>
                        <div class="p-4 space-y-3">
                            <div class="grid grid-cols-2 gap-2">
                                <div class="bg-green-50 rounded-lg p-2.5">
                                    <p class="text-[10px] text-gray-500">Occupancy</p>
                                    <p class="text-sm font-bold text-brand-green">94%</p>
                                </div>
                                <div class="bg-red-50 rounded-lg p-2.5">
                                    <p class="text-[10px] text-gray-500">Overdue</p>
                                    <p class="text-sm font-bold text-brand-red">2</p>
                                </div>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-2.5">
                                <p class="text-[10px] text-gray-500 mb-2">Properties</p>
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-medium">Sandton Apt</span>
                                        <span class="text-[10px] px-2 py-0.5 bg-green-100 text-green-700 rounded-full">Paid</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-medium">Soweto House</span>
                                        <span class="text-[10px] px-2 py-0.5 bg-red-100 text-red-700 rounded-full">Overdue</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-medium">Cape Town Flat</span>
                                        <span class="text-[10px] px-2 py-0.5 bg-green-100 text-green-700 rounded-full">Paid</span>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-2.5">
                                <p class="text-[10px] text-gray-500 mb-1">Maintenance</p>
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 bg-yellow-100 rounded flex items-center justify-center"><span class="text-xs">🔧</span></div>
                                    <div>
                                        <p class="text-xs font-medium">Leaking tap — Unit 3</p>
                                        <p class="text-[10px] text-gray-400">Reported 2h ago</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Floating badges --}}
                <div class="absolute -left-4 top-20 bg-white rounded-2xl shadow-xl shadow-gray-200/50 p-3 flex items-center gap-2 animate-bounce" style="animation-duration:3s">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center"><span class="text-sm">✅</span></div>
                    <div><p class="text-xs font-semibold">Rent Received</p><p class="text-[10px] text-gray-400">R8,500 — Unit 4</p></div>
                </div>
                <div class="absolute -right-4 bottom-32 bg-white rounded-2xl shadow-xl shadow-gray-200/50 p-3 flex items-center gap-2 animate-bounce" style="animation-duration:4s;animation-delay:1s">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center"><span class="text-sm">📊</span></div>
                    <div><p class="text-xs font-semibold">Occupancy Up</p><p class="text-[10px] text-gray-400">94% across portfolio</p></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- PAIN POINTS --}}
<section class="py-20 lg:py-28 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14" data-aos="fade-up">
            <h2 class="text-3xl sm:text-4xl font-bold mb-4">Sound Familiar?</h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">If you're managing rental properties, you've probably dealt with all of this.</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['📋', 'Chasing tenants for rent every month', 'Endless calls, awkward conversations, and still no payment.'],
                ['📝', 'Paper leases getting lost or damaged', 'Filing cabinets full of documents you can never find.'],
                ['🔧', 'Maintenance requests via WhatsApp chaos', 'Voice notes at midnight. Screenshots of leaks. No tracking.'],
                ['📊', 'No idea what your properties actually earn', 'Income minus expenses? Good luck doing that math monthly.'],
            ] as $i => $card)
            <div data-aos="fade-up" data-aos-delay="{{ $i * 100 }}" class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 group hover:-translate-y-1">
                <div class="text-4xl mb-4">{{ $card[0] }}</div>
                <h3 class="font-semibold text-lg mb-2">{{ $card[1] }}</h3>
                <p class="text-sm text-gray-500 leading-relaxed">{{ $card[2] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- FEATURES --}}
<section id="features" class="py-20 lg:py-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <p class="text-brand-green font-semibold text-sm uppercase tracking-wider mb-3">Features</p>
            <h2 class="text-3xl sm:text-4xl font-bold mb-4">Everything You Need to <span class="gradient-text">Manage Rentals</span></h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">Purpose-built for South African landlords and property managers.</p>
        </div>

        @php
        $features = [
            ['Dashboard', 'Your entire portfolio at a glance', 'See income cards, occupancy rates, and overdue alerts in real time. Know exactly how your properties are performing without spreadsheets.', 'from-brand-navy to-blue-600', '📊',
             ['Total income overview', 'Occupancy tracking', 'Overdue rent alerts', 'Multi-property support']],
            ['Tenant Portal', 'Tenants love it too', 'Give tenants their own portal to check balances, submit maintenance requests with photos & video, and communicate directly.', 'from-brand-green to-emerald-500', '👥',
             ['Self-service balance check', 'Photo/video maintenance requests', 'Direct messaging', 'Payment history']],
            ['Maintenance Kanban', 'Track every repair', 'Visual Kanban board to track maintenance from request to completion. Photo/video evidence, comment threads, and contractor assignment.', 'from-orange-500 to-amber-500', '🔧',
             ['Visual Kanban board', 'Photo/video evidence', 'Comment threads', 'Contractor assignment']],
            ['FICA & Compliance', 'Built for South Africa', 'FICA verification, CPA-compliant leases, SARS tax reports, and full POPIA compliance. Stay legal without the legal fees.', 'from-brand-red to-red-500', '🇿🇦',
             ['FICA verification', 'CPA-compliant leases', 'SARS tax reports', 'POPIA compliance']],
            ['Inspections', 'Move-in/out inspections', 'Room-by-room checklists with photo/video capture, digital signatures, and automated PDF reports. Never argue about deposit deductions again.', 'from-purple-600 to-violet-500', '🏠',
             ['Room-by-room checklists', 'Photo/video capture', 'Digital signatures', 'PDF reports']],
            ['Financial Reports', 'Know your numbers', 'Monthly statements, income vs expense charts, per-property breakdowns, and tax-ready summaries. Accounting made simple.', 'from-teal-500 to-cyan-500', '💰',
             ['Monthly statements', 'Income charts', 'Expense breakdowns', 'Tax summaries']],
        ];
        @endphp

        <div class="space-y-20 lg:space-y-28">
            @foreach($features as $i => $f)
            <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center {{ $i % 2 ? 'lg:flex-row-reverse' : '' }}">
                <div class="{{ $i % 2 ? 'lg:order-2' : '' }}" data-aos="{{ $i % 2 ? 'fade-left' : 'fade-right' }}">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-gray-100 rounded-full text-sm font-medium text-gray-700 mb-4">
                        <span>{{ $f[4] }}</span> {{ $f[0] }}
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-bold mb-4">{{ $f[1] }}</h3>
                    <p class="text-gray-600 leading-relaxed mb-6">{{ $f[2] }}</p>
                    <ul class="space-y-3">
                        @foreach($f[5] as $item)
                        <li class="flex items-center gap-3 text-sm text-gray-700">
                            <svg class="w-5 h-5 text-brand-green flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            {{ $item }}
                        </li>
                        @endforeach
                    </ul>
                </div>
                <div class="{{ $i % 2 ? 'lg:order-1' : '' }}" data-aos="{{ $i % 2 ? 'fade-right' : 'fade-left' }}" data-aos-delay="100">
                    <div class="bg-gradient-to-br {{ $f[3] }} rounded-3xl p-8 lg:p-12 aspect-[4/3] flex items-center justify-center">
                        <div class="text-8xl opacity-50">{{ $f[4] }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- COMPARISON TABLE --}}
<section class="py-20 lg:py-28 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14" data-aos="fade-up">
            <p class="text-brand-red font-semibold text-sm uppercase tracking-wider mb-3">Comparison</p>
            <h2 class="text-3xl sm:text-4xl font-bold mb-4">Why RentRight <span class="gradient-text">Wins</span></h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">See how we stack up against the alternatives.</p>
        </div>
        <div class="overflow-x-auto" data-aos="fade-up" data-aos-delay="100">
            <table class="w-full bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="text-left py-4 px-6 text-sm font-semibold text-gray-700">Feature</th>
                        <th class="py-4 px-4 text-center">
                            <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-brand-navy/10 rounded-full">
                                <img src="{{ asset('images/logo.png') }}" class="h-4 w-auto" alt="RentRight">
                                <span class="text-sm font-bold text-brand-navy">RentRight</span>
                            </div>
                        </th>
                        <th class="py-4 px-4 text-center text-sm font-medium text-gray-500">PayProp</th>
                        <th class="py-4 px-4 text-center text-sm font-medium text-gray-500">Landlordy</th>
                        <th class="py-4 px-4 text-center text-sm font-medium text-gray-500">TurboTenant</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach([
                        'Portfolio Dashboard', 'Tenant Portal', 'Maintenance Kanban', 'FICA Verification',
                        'CPA-Compliant Leases', 'Move-in/out Inspections', 'Photo/Video Evidence', 'Digital Signatures',
                        'Financial Reports', 'SARS Tax Reports', 'POPIA Compliance', 'Multi-Property Support',
                        'Mobile App', 'Free Plan Available'
                    ] as $j => $feature)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="py-3 px-6 text-sm text-gray-700 font-medium">{{ $feature }}</td>
                        <td class="py-3 px-4 text-center"><span class="text-brand-green text-lg">✅</span></td>
                        <td class="py-3 px-4 text-center"><span class="text-lg">{{ in_array($j, [0,1,8,11]) ? '✅' : '❌' }}</span></td>
                        <td class="py-3 px-4 text-center"><span class="text-lg">{{ in_array($j, [0,8,11,12]) ? '✅' : '❌' }}</span></td>
                        <td class="py-3 px-4 text-center"><span class="text-lg">{{ in_array($j, [0,1,8,11,12,13]) ? '✅' : '❌' }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

{{-- PRICING --}}
<section id="pricing" class="py-20 lg:py-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14" data-aos="fade-up">
            <p class="text-brand-green font-semibold text-sm uppercase tracking-wider mb-3">Pricing</p>
            <h2 class="text-3xl sm:text-4xl font-bold mb-4">Simple, Transparent Pricing</h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">Start free. Upgrade when you're ready.</p>
        </div>
        <div class="grid md:grid-cols-3 gap-6 lg:gap-8 max-w-5xl mx-auto">
            {{-- Free --}}
            <div data-aos="fade-up" class="bg-white rounded-2xl border border-gray-200 p-8 hover:shadow-lg transition-all duration-300">
                <h3 class="font-semibold text-lg mb-1">Starter</h3>
                <p class="text-sm text-gray-500 mb-6">Perfect for getting started</p>
                <div class="mb-6"><span class="text-4xl font-bold">Free</span><span class="text-gray-500 text-sm ml-1">forever</span></div>
                <ul class="space-y-3 mb-8">
                    @foreach(['1 property', '1 tenant', 'Basic dashboard', 'Maintenance tracking', 'Mobile app access'] as $item)
                    <li class="flex items-center gap-2 text-sm text-gray-600"><svg class="w-4 h-4 text-brand-green" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>{{ $item }}</li>
                    @endforeach
                </ul>
                <a href="#download" class="block text-center py-3 border-2 border-gray-200 rounded-full text-sm font-semibold hover:border-brand-navy hover:text-brand-navy transition">Get Started</a>
            </div>
            {{-- Pro --}}
            <div data-aos="fade-up" data-aos-delay="100" class="bg-brand-navy rounded-2xl p-8 text-white relative shadow-xl shadow-brand-navy/25 scale-[1.02]">
                <div class="absolute -top-3 left-1/2 -translate-x-1/2 px-4 py-1 bg-brand-green text-white text-xs font-bold rounded-full uppercase tracking-wider">Most Popular</div>
                <h3 class="font-semibold text-lg mb-1">Pro</h3>
                <p class="text-sm text-blue-200 mb-6">For serious landlords</p>
                <div class="mb-6"><span class="text-4xl font-bold">R149</span><span class="text-blue-200 text-sm ml-1">/month</span></div>
                <ul class="space-y-3 mb-8">
                    @foreach(['Unlimited properties', 'Unlimited tenants', 'Full dashboard & reports', 'Tenant portal', 'FICA verification', 'Inspections & signatures', 'Financial reports', 'Priority support'] as $item)
                    <li class="flex items-center gap-2 text-sm text-blue-100"><svg class="w-4 h-4 text-brand-green" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>{{ $item }}</li>
                    @endforeach
                </ul>
                <a href="#download" class="block text-center py-3 bg-brand-green rounded-full text-sm font-semibold hover:bg-green-600 transition shadow-lg shadow-green-500/25">Start Free Trial</a>
            </div>
            {{-- Enterprise --}}
            <div data-aos="fade-up" data-aos-delay="200" class="bg-white rounded-2xl border border-gray-200 p-8 hover:shadow-lg transition-all duration-300">
                <h3 class="font-semibold text-lg mb-1">Enterprise</h3>
                <p class="text-sm text-gray-500 mb-6">For property managers</p>
                <div class="mb-6"><span class="text-4xl font-bold">Custom</span></div>
                <ul class="space-y-3 mb-8">
                    @foreach(['Everything in Pro', 'Custom integrations', 'Dedicated account manager', 'SLA guarantees', 'Bulk property import', 'API access', 'Custom branding', 'On-site training'] as $item)
                    <li class="flex items-center gap-2 text-sm text-gray-600"><svg class="w-4 h-4 text-brand-green" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>{{ $item }}</li>
                    @endforeach
                </ul>
                <a href="/contact" class="block text-center py-3 border-2 border-gray-200 rounded-full text-sm font-semibold hover:border-brand-navy hover:text-brand-navy transition">Contact Us</a>
            </div>
        </div>
    </div>
</section>

{{-- TESTIMONIALS --}}
<section class="py-20 lg:py-28 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14" data-aos="fade-up">
            <h2 class="text-3xl sm:text-4xl font-bold mb-4">Loved by Landlords</h2>
            <p class="text-gray-600 text-lg">Here's what property owners across SA are saying.</p>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach([
                ['Thabo M.', 'Johannesburg', 'RentRight completely changed how I manage my 5 properties. I used to spend weekends chasing rent — now it\'s all automated. The dashboard alone is worth it.'],
                ['Sarah v.d. Berg', 'Cape Town', 'The inspection feature saved me R15,000 on a deposit dispute. Having photo evidence with timestamps and digital signatures made it an open-and-shut case.'],
                ['Mandla N.', 'Durban', 'Finally, a platform that understands South African regulations. FICA compliance, CPA leases, POPIA — it\'s all built in. My accountant loves the tax reports too.'],
            ] as $i => $t)
            <div data-aos="fade-up" data-aos-delay="{{ $i * 100 }}" class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="flex items-center gap-1 mb-4">
                    @for($s=0;$s<5;$s++)<svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor
                </div>
                <p class="text-gray-600 text-sm leading-relaxed mb-6">"{{ $t[2] }}"</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-brand-navy to-brand-red rounded-full flex items-center justify-center text-white font-bold text-sm">{{ substr($t[0],0,1) }}</div>
                    <div>
                        <p class="text-sm font-semibold">{{ $t[0] }}</p>
                        <p class="text-xs text-gray-500">{{ $t[1] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- FAQ --}}
<section id="faq" class="py-20 lg:py-28">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14" data-aos="fade-up">
            <h2 class="text-3xl sm:text-4xl font-bold mb-4">Frequently Asked Questions</h2>
            <p class="text-gray-600 text-lg">Got questions? We've got answers.</p>
        </div>
        <div class="space-y-3" data-aos="fade-up" data-aos-delay="100">
            @foreach([
                ['Is my data safe?', 'Absolutely. We use bank-level encryption (AES-256) and are fully POPIA compliant. Your data is stored securely in South African data centres and is never shared with third parties.'],
                ['How do I get started?', 'Download the app, create your account, and add your first property. It takes less than 5 minutes. No credit card required for the free plan.'],
                ['Can tenants use the app?', 'Yes! Tenants get their own portal where they can check their balance, submit maintenance requests with photos and videos, and communicate with you directly.'],
                ['What about FICA verification?', 'RentRight has built-in FICA verification. Tenants can upload their ID documents and proof of address directly through the app, and you can verify everything digitally.'],
                ['Do you support multiple properties?', 'The free plan supports 1 property. Our Pro plan (R149/mo) gives you unlimited properties and tenants.'],
                ['Can I generate tax reports?', 'Yes. RentRight generates SARS-ready income and expense reports that you can hand directly to your accountant. No more spreadsheets.'],
                ['Is there a contract or lock-in?', 'No contracts, no lock-in. You can cancel anytime. We believe our product should earn your business every month.'],
                ['How does the maintenance system work?', 'Tenants submit requests through the app with photos/videos. You see them on a Kanban board, assign contractors, track progress, and close them out — all with a full audit trail.'],
            ] as $i => $faq)
            <div x-data="{ open: false }" class="border border-gray-200 rounded-xl overflow-hidden">
                <button @click="open = !open" class="w-full flex items-center justify-between p-5 text-left hover:bg-gray-50 transition">
                    <span class="font-medium text-sm sm:text-base">{{ $faq[0] }}</span>
                    <svg :class="open && 'rotate-180'" class="w-5 h-5 text-gray-400 transition-transform duration-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open" x-cloak x-collapse>
                    <div class="px-5 pb-5 text-sm text-gray-600 leading-relaxed">{{ $faq[1] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section id="download" class="py-20 lg:py-28 bg-gradient-to-br from-brand-navy via-blue-800 to-brand-navy relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-10 right-10 w-96 h-96 bg-brand-red rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 left-10 w-72 h-72 bg-brand-green rounded-full blur-3xl"></div>
    </div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h2 data-aos="fade-up" class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-6">Ready to manage your rentals the smart way?</h2>
        <p data-aos="fade-up" data-aos-delay="100" class="text-lg text-blue-200 mb-10 max-w-2xl mx-auto">Join thousands of South African landlords who've already made the switch. Start free, upgrade anytime.</p>
        <div data-aos="fade-up" data-aos-delay="200" class="flex flex-wrap items-center justify-center gap-4 mb-10">
            <a href="#" class="inline-flex items-center gap-3 px-6 py-3 bg-white rounded-xl hover:bg-gray-50 transition shadow-lg">
                <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor"><path d="M17.05 20.28c-.98.95-2.05.8-3.08.35-1.09-.46-2.09-.48-3.24 0-1.44.62-2.2.44-3.06-.35C2.79 15.25 3.51 7.59 9.05 7.31c1.35.07 2.29.74 3.08.8 1.18-.24 2.31-.93 3.57-.84 1.51.12 2.65.72 3.4 1.8-3.12 1.87-2.38 5.98.48 7.13-.57 1.5-1.31 2.99-2.54 4.09zM12.03 7.25c-.15-2.23 1.66-4.07 3.74-4.25.29 2.58-2.34 4.5-3.74 4.25z"/></svg>
                <div class="text-left"><p class="text-[10px] text-gray-500 leading-none">Download on the</p><p class="text-sm font-semibold text-gray-900">App Store</p></div>
            </a>
            <a href="#" class="inline-flex items-center gap-3 px-6 py-3 bg-white rounded-xl hover:bg-gray-50 transition shadow-lg">
                <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor"><path d="M3.18 23.68c-.55-.31-.93-.85-.93-1.68V2c0-.83.38-1.37.93-1.68l11.54 11.68L3.18 23.68zm1.81-22.5L16.83 12 5 23.5 16.83 12 5 .5l-.01.68zm13.46 10.5l-2.54-1.44L18.45 12l-2.54 1.44 2.54 1.44zm1.73.98L5.58 23.34 16.74 12.98z"/></svg>
                <div class="text-left"><p class="text-[10px] text-gray-500 leading-none">Get it on</p><p class="text-sm font-semibold text-gray-900">Google Play</p></div>
            </a>
        </div>
        <div data-aos="fade-up" data-aos-delay="300" class="inline-flex flex-col items-center">
            <div class="w-32 h-32 bg-white rounded-2xl flex items-center justify-center mb-3">
                <div class="w-24 h-24 bg-gray-200 rounded-lg flex items-center justify-center text-gray-400 text-xs">QR Code</div>
            </div>
            <p class="text-sm text-blue-200">Scan to download</p>
        </div>
    </div>
</section>

@endsection
