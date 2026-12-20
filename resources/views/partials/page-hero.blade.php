{{-- Dark hero used at the top of public inner pages.
     Params: $eyebrow, $title, $subtitle (optional), $crumbs (optional [label => url|null]) --}}
<section class="page-hero">
    <div class="absolute inset-0 bg-grid opacity-70 [mask-image:radial-gradient(ellipse_at_top_left,black_20%,transparent_70%)]"></div>
    <div class="absolute -top-32 -right-24 w-[28rem] h-[28rem] max-w-full rounded-full bg-primary/30 blur-[110px] pointer-events-none"></div>
    <div class="page-hero-inner">
        @if(!empty($crumbs))
        <nav aria-label="Breadcrumb" class="mb-6">
            <ol class="flex flex-wrap items-center gap-1.5 text-sm text-slate-400">
                <li><a href="{{ route('home') }}" class="hover:text-white">Home</a></li>
                @foreach($crumbs as $label => $url)
                <li class="flex items-center gap-1.5 min-w-0">
                    <svg class="w-3.5 h-3.5 text-slate-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    @if($url)<a href="{{ $url }}" class="hover:text-white">{{ $label }}</a>@else<span class="text-slate-300 truncate max-w-[14rem] sm:max-w-md">{{ $label }}</span>@endif
                </li>
                @endforeach
            </ol>
        </nav>
        @endif
        <div class="max-w-3xl">
            @isset($eyebrow)<span class="eyebrow text-sky-400">{{ $eyebrow }}</span>@endisset
            <h1 class="mt-3">{{ $title }}</h1>
            @if(!empty($subtitle))<p>{{ $subtitle }}</p>@endif        </div>
    </div>
</section>
