@extends('layouts.public')

@section('title', 'Our Services')
@section('description', 'IT services in Nairobi and across Kenya: web development, mobile apps, custom software, web hosting, IT support, networking and cybersecurity from NexaCore Technologies.')

@push('schema')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'name' => 'NexaCore Technologies services',
    'itemListElement' => $services->values()->map(fn ($s, $i) => [
        '@type' => 'ListItem',
        'position' => $i + 1,
        'item' => [
            '@type' => 'Service',
            'name' => $s->title,
            'description' => $s->short_description ?: \Illuminate\Support\Str::limit(strip_tags((string) $s->description), 200),
            'provider' => ['@id' => url('/') . '#organization'],
            'areaServed' => ['@type' => 'Country', 'name' => 'Kenya'],
        ],
    ])->all(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')

@include('partials.page-hero', [
    'eyebrow' => 'What we offer',
    'title' => 'Services that move your business forward',
    'subtitle' => 'Comprehensive technology solutions tailored to your goals, designed, built and supported by one dedicated team.',
    'crumbs' => ['Services' => null],
])

<section class="section bg-background">
    <div class="container-site">
        @if($services->count() > 1)
        <nav class="mb-10 -mx-4 px-4 sm:mx-0 sm:px-0 overflow-x-auto" data-scroll-x aria-label="Jump to service">
            <div class="flex sm:flex-wrap gap-2 w-max sm:w-auto">
                @foreach($services as $service)
                <a href="#service-{{ $service->id }}" class="px-4 py-2 rounded-full bg-white ring-1 ring-slate-200 text-sm font-medium text-slate-600 hover:ring-primary/40 hover:text-primary whitespace-nowrap transition-colors">{{ $service->title }}</a>
                @endforeach
            </div>
        </nav>
        @endif

        <div class="space-y-6">
            @php $tones = require resource_path('data/service-tones.php'); @endphp
            @forelse($services as $service)
            @php [$tone, $toneSoft, $toneDeep] = $tones[$loop->index % count($tones)]; @endphp
            <article id="service-{{ $service->id }}" class="card relative overflow-hidden lg:p-10 scroll-mt-24 transition-colors" style="border-top: 3px solid {{ $tone }}">
                <div class="grid lg:grid-cols-12 gap-8 lg:gap-12">
                    <div class="lg:col-span-7">
                        <div class="flex items-center gap-4">
                            <span class="w-14 h-14 rounded-2xl text-white flex items-center justify-center flex-shrink-0" style="background: linear-gradient(145deg, {{ $tone }}, {{ $toneDeep }}); box-shadow: 0 12px 24px -12px {{ $tone }}">
                                <x-service-icon :title="$service->title" class="w-7 h-7" />
                            </span>
                            <div class="min-w-0">
                                <span class="text-xs font-semibold text-muted">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <h2 class="text-xl sm:text-2xl font-bold text-dark tracking-tight">{{ $service->title }}</h2>
                            </div>
                        </div>
                        <p class="mt-5 text-muted leading-relaxed">{{ $service->description }}</p>
                    </div>
                    <div class="lg:col-span-5 flex flex-col rounded-2xl p-5 sm:p-6" style="background: {{ $toneSoft }}; box-shadow: inset 0 0 0 1px {{ $tone }}1f">
                        @if($service->features && count($service->features) > 0)
                        <h3 class="text-sm font-semibold text-dark">What's included</h3>
                        <ul class="mt-4 grid sm:grid-cols-2 lg:grid-cols-1 gap-x-6 gap-y-2.5 mb-6">
                            @foreach($service->features as $feature)
                            <li class="flex items-start gap-2.5 text-sm text-slate-600">
                                <span class="mt-0.5 w-4 h-4 rounded-full text-white flex items-center justify-center flex-shrink-0" style="background: {{ $tone }}">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                {{ $feature }}
                            </li>
                            @endforeach
                        </ul>
                        @endif
                        <a href="{{ route('quote') }}?service={{ urlencode($service->title) }}" class="btn-primary w-full mt-auto">
                            Request this service
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </div>
            </article>
            @empty
            <div class="card empty-state">
                <div class="empty-state-icon">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                </div>
                <p class="text-muted">Services information is being updated. Please check back soon.</p>
                <a href="{{ route('contact') }}" class="btn-primary mt-5">Contact us directly</a>
            </div>
            @endforelse
        </div>
    </div>
</section>

@endsection
