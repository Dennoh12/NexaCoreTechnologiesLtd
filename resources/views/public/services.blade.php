@extends('layouts.public')

@section('title', 'Our Services — NexaCore Technologies Ltd')
@section('description', 'Explore all IT services offered by NexaCore Technologies — web development, mobile apps, software, hosting, IT support, networking, and more.')

@section('content')

{{-- Hero --}}
<section class="bg-gradient-to-r from-dark to-slate-800 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="text-primary font-semibold text-sm uppercase tracking-wider mb-2">What We Offer</p>
            <h1 class="text-4xl sm:text-5xl font-bold text-white mb-4">Our Services</h1>
            <p class="text-xl text-white/70">Comprehensive technology solutions tailored to your business needs.</p>
        </div>
    </div>
</section>

{{-- Services Grid --}}
<section class="py-20 bg-background">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @forelse($services as $service)
        <div class="bg-white rounded-xl border border-slate-100 p-8 mb-6 hover:border-primary transition-all" id="service-{{ $service->id }}">
            <div class="grid lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-7 h-7 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $service->icon }}"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-dark">{{ $service->title }}</h2>
                    </div>
                    <p class="text-muted leading-relaxed mb-4">{{ $service->description }}</p>
                </div>
                <div>
                    @if($service->features && count($service->features) > 0)
                    <h3 class="font-semibold text-dark mb-3">Key Features</h3>
                    <ul class="space-y-2 mb-6">
                        @foreach($service->features as $feature)
                        <li class="flex items-start gap-2 text-sm text-muted">
                            <svg class="w-4 h-4 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            {{ $feature }}
                        </li>
                        @endforeach
                    </ul>
                    @endif
                    <a href="{{ route('quote') }}?service={{ urlencode($service->title) }}" class="btn-primary w-full justify-center">
                        Request This Service
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-20">
            <p class="text-muted text-lg">Services information is being updated. Please check back soon.</p>
            <a href="{{ route('contact') }}" class="btn-primary mt-4">Contact Us Directly</a>
        </div>
        @endforelse
    </div>
</section>

{{-- CTA --}}
<section class="py-16 bg-primary">
    <div class="max-w-3xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-white mb-4">Not Sure What You Need?</h2>
        <p class="text-white/80 mb-8">Let's have a conversation. We'll help identify the right solution for your business — absolutely free.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('quote') }}" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-white text-primary font-bold rounded-lg hover:bg-slate-100 transition-colors">Get Free Consultation</a>
            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-white/10 border border-white/20 text-white font-semibold rounded-lg hover:bg-white/20 transition-colors">Contact Us</a>
        </div>
    </div>
</section>

@endsection
