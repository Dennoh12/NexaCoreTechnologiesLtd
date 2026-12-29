@php
    $bookingYear = now()->month >= 10 ? now()->year + 1 : now()->year;
    $latestPost = \Illuminate\Support\Facades\Cache::remember('announce.latest_post.v2', 600, fn () =>
        \App\Models\BlogPost::where('status', 'published')->latest('published_at')->first(['title', 'slug'])?->only(['title', 'slug'])
    );
    $announcements = array_values(array_filter([
        ['tag' => 'Now booking', 'text' => "Taking on new projects for {$bookingYear}. Limited slots available.", 'short' => "Booking projects for {$bookingYear}", 'link' => 'Get a free quote', 'url' => route('quote')],
        $latestPost ? ['tag' => 'New on the blog', 'text' => $latestPost['title'], 'short' => $latestPost['title'], 'link' => 'Read article', 'url' => route('blog.show', $latestPost['slug'])] : null,
        ['tag' => 'Our work', 'text' => 'Websites, apps and software for businesses across Kenya and East Africa.', 'short' => 'See what we have built', 'link' => 'Portfolio', 'url' => route('portfolio')],
    ]));
@endphp
<style>
    .nx-ab { position: relative; z-index: 51; color: #e2e8f0; font-size: .8125rem; overflow: hidden;
             background: linear-gradient(90deg, #050d1a 0%, #0b1f44 50%, #050d1a 100%);
             transition: margin-top .3s ease, opacity .3s ease; }
    .nx-ab::after { content: ""; position: absolute; inset: auto 0 0 0; height: 1px;
                    background: linear-gradient(90deg, transparent, rgba(56,189,248,.45), transparent); }
    .nx-ab.is-closing { margin-top: -40px; opacity: 0; }
    .nx-ab-inner { position: relative; max-width: 80rem; margin: 0 auto; padding: 0 2.75rem; height: 40px; }
    .nx-ab-stage { position: relative; height: 100%; }
    .nx-ab-msg { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; gap: .75rem;
                 color: inherit; white-space: nowrap; opacity: 0; transform: translateY(100%); pointer-events: none;
                 transition: opacity .5s ease, transform .6s cubic-bezier(.2,.7,.2,1); }
    .nx-ab-msg.is-active { opacity: 1; transform: none; pointer-events: auto; }
    .nx-ab-msg.is-leaving { opacity: 0; transform: translateY(-100%); }
    .nx-ab-tag { display: inline-flex; align-items: center; gap: .4rem; padding: .2rem .6rem; border-radius: 999px; flex-shrink: 0;
                 font-size: .7rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: #7dd3fc;
                 background: rgba(56,189,248,.1); box-shadow: inset 0 0 0 1px rgba(56,189,248,.25); }
    .nx-ab-dot { width: 6px; height: 6px; border-radius: 999px; background: #38bdf8; box-shadow: 0 0 0 0 rgba(56,189,248,.6); animation: nxAbPulse 2s infinite; }
    .nx-ab-text { overflow: hidden; text-overflow: ellipsis; min-width: 0; color: #cbd5e1; }
    .nx-ab-short { display: none; overflow: hidden; text-overflow: ellipsis; min-width: 0; color: #e2e8f0; }
    .nx-ab-link { display: inline-flex; align-items: center; gap: .3rem; flex-shrink: 0; font-weight: 600; color: #fff; }
    .nx-ab-msg:hover .nx-ab-link { color: #7dd3fc; }
    .nx-ab-msg:hover .nx-ab-link svg { transform: translateX(2px); }
    .nx-ab-link svg { transition: transform .2s; }
    .nx-ab-close { position: absolute; right: .75rem; top: 50%; transform: translateY(-50%); width: 28px; height: 28px; border-radius: 8px;
                   display: grid; place-items: center; color: #94a3b8; transition: background .2s, color .2s; }
    .nx-ab-close:hover { background: rgba(255,255,255,.08); color: #fff; }
    @keyframes nxAbPulse { 70% { box-shadow: 0 0 0 6px rgba(56,189,248,0); } 100% { box-shadow: 0 0 0 0 rgba(56,189,248,0); } }
    @media (max-width: 767px) {
        .nx-ab { font-size: .75rem; }
        .nx-ab-inner { height: 36px; padding: 0 2.5rem 0 1rem; }
        .nx-ab-msg { justify-content: flex-start; gap: .5rem; }
        .nx-ab-text, .nx-ab-tag { display: none; }
        .nx-ab-short { display: block; }
        .nx-ab.is-closing { margin-top: -36px; }
    }
    @media (prefers-reduced-motion: reduce) { .nx-ab-dot { animation: none; } .nx-ab-msg { transition: none; } }
    @media print { .nx-ab { display: none; } }
</style>
<div class="nx-ab" id="nx-ab" role="region" aria-label="Announcements">
    <div class="nx-ab-inner">
        <div class="nx-ab-stage" aria-live="polite">
            @foreach($announcements as $i => $a)
            <a href="{{ $a['url'] }}" class="nx-ab-msg {{ $i === 0 ? 'is-active' : '' }}" @if($i !== 0) tabindex="-1" aria-hidden="true" @endif>
                <span class="nx-ab-tag"><span class="nx-ab-dot"></span>{{ $a['tag'] }}</span>
                <span class="nx-ab-text">{{ $a['text'] }}</span>
                <span class="nx-ab-short">{{ $a['short'] }}</span>
                <span class="nx-ab-link">{{ $a['link'] }}
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </span>
            </a>
            @endforeach
        </div>
        <button type="button" class="nx-ab-close" aria-label="Dismiss announcements">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
</div>
<script>
(function () {
    var bar = document.getElementById('nx-ab');
    try { if (sessionStorage.getItem('nx-ab-closed') === '1') { bar.remove(); return; } } catch (e) {}
    var msgs = bar.querySelectorAll('.nx-ab-msg'), i = 0, hold = false;
    bar.querySelector('.nx-ab-close').addEventListener('click', function () {
        bar.classList.add('is-closing');
        try { sessionStorage.setItem('nx-ab-closed', '1'); } catch (e) {}
        setTimeout(function () { bar.remove(); }, 300);
    });
    if (msgs.length < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    bar.addEventListener('mouseenter', function () { hold = true; });
    bar.addEventListener('mouseleave', function () { hold = false; });
    bar.addEventListener('focusin', function () { hold = true; });
    bar.addEventListener('focusout', function () { hold = false; });
    setInterval(function () {
        if (hold || document.hidden) return;
        var cur = msgs[i];
        cur.classList.remove('is-active'); cur.classList.add('is-leaving');
        cur.setAttribute('tabindex', '-1'); cur.setAttribute('aria-hidden', 'true');
        setTimeout(function () { cur.classList.remove('is-leaving'); }, 600);
        i = (i + 1) % msgs.length;
        msgs[i].classList.add('is-active');
        msgs[i].removeAttribute('tabindex'); msgs[i].removeAttribute('aria-hidden');
    }, 5000);
})();
</script>
