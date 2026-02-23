@extends('layouts.app')
@section('title', 'Pricing — RentRight')

@section('content')
<section class="pt-32 pb-20 bg-gradient-to-b from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto" data-aos="fade-up">
            <p class="text-brand-green font-semibold text-sm uppercase tracking-wider mb-3">Pricing</p>
            <h1 class="text-4xl sm:text-5xl font-bold mb-6">Simple, <span class="gradient-text">Transparent</span> Pricing</h1>
            <p class="text-lg text-gray-600">No hidden fees. No surprises. Start free and scale when you're ready.</p>
        </div>
    </div>
</section>

<section class="pb-20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-3 gap-6 lg:gap-8 mb-20">
            {{-- Free --}}
            <div data-aos="fade-up" class="bg-white rounded-2xl border border-gray-200 p-8 hover:shadow-lg transition-all duration-300">
                <h3 class="font-bold text-xl mb-1">Starter</h3>
                <p class="text-sm text-gray-500 mb-6">For first-time landlords</p>
                <div class="mb-8"><span class="text-5xl font-bold">Free</span><span class="text-gray-500 text-sm ml-2">forever</span></div>
                <a href="#" class="block text-center py-3.5 border-2 border-gray-200 rounded-full text-sm font-semibold hover:border-brand-navy hover:text-brand-navy transition mb-8">Get Started Free</a>
                <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-4">Includes:</p>
                <ul class="space-y-3">
                    @foreach(['1 property', '1 tenant', 'Basic dashboard', 'Maintenance tracking', 'Mobile app access', 'Community support'] as $item)
                    <li class="flex items-center gap-2.5 text-sm text-gray-600"><svg class="w-4 h-4 text-brand-green flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
            {{-- Pro --}}
            <div data-aos="fade-up" data-aos-delay="100" class="bg-brand-navy rounded-2xl p-8 text-white relative shadow-xl shadow-brand-navy/25 scale-[1.03]">
                <div class="absolute -top-3 left-1/2 -translate-x-1/2 px-4 py-1 bg-brand-green text-white text-xs font-bold rounded-full uppercase tracking-wider shadow-lg">Most Popular</div>
                <h3 class="font-bold text-xl mb-1">Pro</h3>
                <p class="text-sm text-blue-200 mb-6">For serious landlords</p>
                <div class="mb-8"><span class="text-5xl font-bold">R149</span><span class="text-blue-200 text-sm ml-2">/month</span></div>
                <a href="#" class="block text-center py-3.5 bg-brand-green rounded-full text-sm font-semibold hover:bg-green-600 transition shadow-lg shadow-green-500/25 mb-8">Start 14-Day Free Trial</a>
                <p class="text-xs text-blue-300 uppercase tracking-wider font-semibold mb-4">Everything in Starter, plus:</p>
                <ul class="space-y-3">
                    @foreach(['Unlimited properties', 'Unlimited tenants', 'Full dashboard & analytics', 'Tenant portal', 'FICA verification', 'CPA-compliant leases', 'Move-in/out inspections', 'Digital signatures', 'Financial reports & charts', 'SARS tax reports', 'Maintenance Kanban board', 'Priority email support'] as $item)
                    <li class="flex items-center gap-2.5 text-sm text-blue-100"><svg class="w-4 h-4 text-brand-green flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
            {{-- Enterprise --}}
            <div data-aos="fade-up" data-aos-delay="200" class="bg-white rounded-2xl border border-gray-200 p-8 hover:shadow-lg transition-all duration-300">
                <h3 class="font-bold text-xl mb-1">Enterprise</h3>
                <p class="text-sm text-gray-500 mb-6">For property managers & agencies</p>
                <div class="mb-8"><span class="text-5xl font-bold">Custom</span></div>
                <a href="/contact" class="block text-center py-3.5 border-2 border-gray-200 rounded-full text-sm font-semibold hover:border-brand-navy hover:text-brand-navy transition mb-8">Contact Sales</a>
                <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-4">Everything in Pro, plus:</p>
                <ul class="space-y-3">
                    @foreach(['Custom integrations', 'Dedicated account manager', 'SLA guarantees', 'Bulk property import', 'API access', 'Custom branding & white-label', 'On-site training', 'Phone support'] as $item)
                    <li class="flex items-center gap-2.5 text-sm text-gray-600"><svg class="w-4 h-4 text-brand-green flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- Feature comparison --}}
        <div data-aos="fade-up">
            <h2 class="text-2xl font-bold text-center mb-10">Detailed Feature Comparison</h2>
            <div class="overflow-x-auto">
                <table class="w-full bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50">
                            <th class="text-left py-4 px-6 text-sm font-semibold text-gray-700">Feature</th>
                            <th class="py-4 px-4 text-center text-sm font-semibold text-gray-700">Starter</th>
                            <th class="py-4 px-4 text-center text-sm font-semibold text-brand-navy bg-brand-navy/5">Pro</th>
                            <th class="py-4 px-4 text-center text-sm font-semibold text-gray-700">Enterprise</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach([
                            ['Properties', '1', 'Unlimited', 'Unlimited'],
                            ['Tenants', '1', 'Unlimited', 'Unlimited'],
                            ['Dashboard', '✅', '✅', '✅'],
                            ['Maintenance Tracking', '✅', '✅', '✅'],
                            ['Mobile App', '✅', '✅', '✅'],
                            ['Tenant Portal', '❌', '✅', '✅'],
                            ['FICA Verification', '❌', '✅', '✅'],
                            ['CPA Leases', '❌', '✅', '✅'],
                            ['Inspections', '❌', '✅', '✅'],
                            ['Digital Signatures', '❌', '✅', '✅'],
                            ['Financial Reports', '❌', '✅', '✅'],
                            ['Tax Reports', '❌', '✅', '✅'],
                            ['API Access', '❌', '❌', '✅'],
                            ['Custom Branding', '❌', '❌', '✅'],
                            ['Dedicated Support', '❌', '❌', '✅'],
                        ] as $row)
                        <tr class="hover:bg-gray-50/50">
                            <td class="py-3 px-6 text-sm text-gray-700 font-medium">{{ $row[0] }}</td>
                            <td class="py-3 px-4 text-center text-sm">{{ $row[1] }}</td>
                            <td class="py-3 px-4 text-center text-sm bg-brand-navy/5 font-medium">{{ $row[2] }}</td>
                            <td class="py-3 px-4 text-center text-sm">{{ $row[3] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<section class="py-16 bg-brand-navy text-center">
    <div class="max-w-3xl mx-auto px-4" data-aos="fade-up">
        <h2 class="text-3xl font-bold text-white mb-4">Still have questions?</h2>
        <p class="text-blue-200 mb-8">We're happy to help you find the right plan.</p>
        <a href="/contact" class="inline-flex px-8 py-4 bg-white text-brand-navy font-semibold rounded-full hover:bg-gray-100 transition">Contact Us</a>
    </div>
</section>
@endsection
