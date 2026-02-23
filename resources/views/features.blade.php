@extends('layouts.app')
@section('title', 'Features — RentRight')
@section('description', 'Explore all RentRight features: dashboard, tenant portal, maintenance tracking, FICA compliance, inspections, and financial reports.')

@section('content')
<section class="pt-32 pb-20 bg-gradient-to-b from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto" data-aos="fade-up">
            <p class="text-brand-green font-semibold text-sm uppercase tracking-wider mb-3">Features</p>
            <h1 class="text-4xl sm:text-5xl font-bold mb-6">Built for <span class="gradient-text">South African</span> Landlords</h1>
            <p class="text-lg text-gray-600 leading-relaxed">Every feature designed to save you time, reduce risk, and grow your rental income. No bloat, no fluff — just tools that work.</p>
        </div>
    </div>
</section>

@php
$features = [
    ['Portfolio Dashboard', '📊', 'from-brand-navy to-blue-600', 'Your entire portfolio at a glance', 'Get a bird\'s-eye view of all your properties, income, expenses, and occupancy. Real-time data means no more guessing.',
     [['Total Income Tracking', 'See exactly how much each property earns you monthly, quarterly, and annually.'],
      ['Occupancy Rates', 'Track which units are occupied, vacant, or in maintenance across all properties.'],
      ['Overdue Alerts', 'Instant notifications when rent is late. Automatic reminders sent to tenants.'],
      ['Multi-Property View', 'Switch between properties or see everything in one unified dashboard.']]],
    ['Tenant Portal', '👥', 'from-brand-green to-emerald-500', 'Tenants love it too', 'Give your tenants a professional self-service experience. They can check balances, make payments, and submit maintenance requests — no more WhatsApp chaos.',
     [['Balance & Statement Access', 'Tenants see their current balance, payment history, and upcoming due dates.'],
      ['Maintenance Requests', 'Submit requests with photos and videos. No more trying to describe a leak over text.'],
      ['Direct Communication', 'In-app messaging keeps all communication documented and professional.'],
      ['Payment Tracking', 'Tenants confirm payments and upload proof of payment instantly.']]],
    ['Maintenance Kanban', '🔧', 'from-orange-500 to-amber-500', 'Track every repair', 'Visual Kanban board brings clarity to chaos. Every maintenance request moves through stages: Reported → In Progress → Completed.',
     [['Visual Board', 'Drag-and-drop cards through workflow stages. See status at a glance.'],
      ['Photo & Video Evidence', 'Before, during, and after photos attached to every job. Full accountability.'],
      ['Comment Threads', 'Discuss repairs with tenants and contractors in context. No more scattered messages.'],
      ['Contractor Assignment', 'Assign jobs to contractors, set deadlines, and track completion.']]],
    ['FICA & Compliance', '🇿🇦', 'from-brand-red to-red-500', 'Built for South Africa', 'Stay compliant without expensive legal consultants. RentRight handles FICA, CPA, SARS, and POPIA requirements out of the box.',
     [['FICA Verification', 'Digital ID document collection and verification. Meets FICA requirements.'],
      ['CPA-Compliant Leases', 'Generate leases that comply with the Consumer Protection Act.'],
      ['SARS Tax Reports', 'Income and expense reports formatted for SARS submission. Your accountant will thank you.'],
      ['POPIA Compliance', 'Data handling that meets Protection of Personal Information Act requirements.']]],
    ['Inspections', '🏠', 'from-purple-600 to-violet-500', 'Move-in/out inspections', 'Never argue about deposit deductions again. Comprehensive inspection reports with irrefutable evidence.',
     [['Room-by-Room Checklists', 'Standardised checklists cover every room, fixture, and surface.'],
      ['Photo & Video Capture', 'Document condition with timestamped photos and videos built into the workflow.'],
      ['Digital Signatures', 'Both parties sign digitally. Legally binding and tamper-proof.'],
      ['PDF Reports', 'Auto-generated professional reports ready for disputes or record-keeping.']]],
    ['Financial Reports', '💰', 'from-teal-500 to-cyan-500', 'Know your numbers', 'Transform your rental data into actionable financial insights. See exactly what you earn, spend, and keep.',
     [['Monthly Statements', 'Per-property and portfolio-wide monthly financial statements.'],
      ['Income Charts', 'Visual charts showing income trends, seasonal patterns, and growth.'],
      ['Expense Breakdowns', 'Categorised expenses: maintenance, rates, insurance, management fees.'],
      ['Tax Summaries', 'Annual summaries formatted for easy tax filing. Export to CSV or PDF.']]],
];
@endphp

@foreach($features as $i => $f)
<section class="py-16 lg:py-24 {{ $i % 2 ? 'bg-gray-50' : 'bg-white' }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-start">
            <div class="{{ $i % 2 ? 'lg:order-2' : '' }}" data-aos="{{ $i % 2 ? 'fade-left' : 'fade-right' }}">
                <div class="bg-gradient-to-br {{ $f[2] }} rounded-3xl p-10 lg:p-14 aspect-[4/3] flex items-center justify-center sticky top-24">
                    <div class="text-[120px] opacity-40">{{ $f[1] }}</div>
                </div>
            </div>
            <div class="{{ $i % 2 ? 'lg:order-1' : '' }}" data-aos="{{ $i % 2 ? 'fade-right' : 'fade-left' }}">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-gray-100 rounded-full text-sm font-medium text-gray-700 mb-4">
                    <span>{{ $f[1] }}</span> {{ $f[0] }}
                </div>
                <h2 class="text-3xl sm:text-4xl font-bold mb-4">{{ $f[3] }}</h2>
                <p class="text-gray-600 leading-relaxed mb-8 text-lg">{{ $f[4] }}</p>
                <div class="space-y-6">
                    @foreach($f[5] as $detail)
                    <div class="flex gap-4">
                        <div class="w-6 h-6 rounded-full bg-brand-green/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5 text-brand-green" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-sm mb-1">{{ $detail[0] }}</h4>
                            <p class="text-sm text-gray-500 leading-relaxed">{{ $detail[1] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endforeach

{{-- CTA --}}
<section class="py-20 bg-brand-navy text-center">
    <div class="max-w-3xl mx-auto px-4" data-aos="fade-up">
        <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">Ready to try it?</h2>
        <p class="text-blue-200 text-lg mb-8">Start with our free plan. No credit card required.</p>
        <a href="/#download" class="inline-flex items-center px-8 py-4 bg-brand-green text-white font-semibold rounded-full hover:bg-green-600 transition shadow-lg shadow-green-500/25">Download RentRight</a>
    </div>
</section>
@endsection
