{{--
    Home page effects: particle waves behind the hero, the rotating featured-project card,
    and the technology logo marquee. Self-contained CSS/JS so it works without a Vite rebuild.
--}}
@push('styles')
<style>
    /* ── Particle waves ── */
    .nx-waves { position: absolute; inset: 0; width: 100%; height: 100%; pointer-events: none; }

    /* ── Rotating project card ── */
    .nx-pc { border-radius: 1.5rem; background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1);
             -webkit-backdrop-filter: blur(20px); backdrop-filter: blur(20px); padding: 1.25rem;
             box-shadow: 0 25px 50px -12px rgba(0,0,0,.5); }
    .nx-pc-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem; }
    .nx-pc-eyebrow { display: flex; align-items: center; gap: .5rem; font-size: .7rem; font-weight: 600;
                     letter-spacing: .16em; text-transform: uppercase; color: #94a3b8; }
    .nx-pc-live { width: .5rem; height: .5rem; border-radius: 9999px; background: #38bdf8;
                  box-shadow: 0 0 0 0 rgba(56,189,248,.6); animation: nxPulse 2s infinite; }
    .nx-pc-count { font-size: .75rem; font-weight: 600; color: #64748b; font-variant-numeric: tabular-nums; }
    .nx-pc-count span { color: #e2e8f0; }

    .nx-pc-stage { display: grid; }
    .nx-pc-slide { grid-area: 1 / 1; opacity: 0; visibility: hidden; transform: translateY(10px);
                   transition: opacity .6s ease, transform .6s ease, visibility 0s linear .6s; }
    .nx-pc-slide.is-active { opacity: 1; visibility: visible; transform: none;
                             transition: opacity .6s ease, transform .6s ease, visibility 0s; }

    .nx-pc-media { position: relative; display: block; aspect-ratio: 16 / 10; border-radius: 1rem; overflow: hidden;
                   background: #0f1b33; box-shadow: inset 0 0 0 1px rgba(255,255,255,.08); }
    .nx-pc-media img { width: 100%; height: 100%; object-fit: cover; transform: scale(1.02); transition: transform 6.5s ease-out; }
    .nx-pc-slide.is-active .nx-pc-media img { transform: scale(1.1); }
    .nx-pc-media::after { content: ""; position: absolute; inset: 0; background: linear-gradient(to top, rgba(5,13,26,.55), transparent 55%); }
    .nx-pc-badge { position: absolute; z-index: 1; top: .75rem; left: .75rem; padding: .25rem .65rem; border-radius: 9999px;
                   font-size: .7rem; font-weight: 600; color: #e0f2fe; background: rgba(15,23,42,.55);
                   border: 1px solid rgba(255,255,255,.15); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); }

    .nx-pc-body { padding: 1rem .25rem 0; }
    .nx-pc-title { font-size: 1.125rem; font-weight: 700; color: #fff; line-height: 1.35; }
    .nx-pc-client { margin-top: .15rem; font-size: .8rem; font-weight: 500; color: #7dd3fc; }
    .nx-pc-desc { margin-top: .5rem; font-size: .875rem; line-height: 1.55; color: #94a3b8;
                  display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .nx-pc-link { margin-top: .75rem; display: inline-flex; align-items: center; gap: .4rem; font-size: .875rem; font-weight: 600; color: #7dd3fc; transition: color .2s, gap .2s; }
    .nx-pc-link:hover { color: #fff; gap: .6rem; }

    .nx-pc-progress { display: block; height: 2px; margin-top: 1rem; border-radius: 2px; transform: scaleX(0); transform-origin: left;
                      background: linear-gradient(90deg, #3b82f6, #22d3ee); }
    .nx-pc-slide.is-active .nx-pc-progress { animation: nxProgress 6s linear forwards; }
    .nx-pc.is-paused .nx-pc-progress { animation-play-state: paused; }

    .nx-pc-foot { display: flex; align-items: center; justify-content: space-between; margin-top: .9rem; }
    .nx-pc-dots { display: flex; gap: .4rem; }
    .nx-pc-dots button { width: .45rem; height: .45rem; border-radius: 9999px; background: rgba(255,255,255,.2); transition: all .3s; }
    .nx-pc-dots button:hover { background: rgba(255,255,255,.45); }
    .nx-pc-dots button.is-active { width: 1.5rem; background: #38bdf8; }
    .nx-pc-arrows { display: flex; gap: .5rem; }
    .nx-pc-arrows button { width: 2.25rem; height: 2.25rem; border-radius: 9999px; display: flex; align-items: center; justify-content: center;
                           color: #cbd5e1; background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.12); transition: all .2s; }
    .nx-pc-arrows button:hover { color: #fff; background: #1D4ED8; border-color: #1D4ED8; }

    .nx-pc-stat { margin-top: 1rem; display: flex; align-items: center; gap: .9rem; padding: .85rem 1rem; border-radius: 1rem;
                  background: linear-gradient(90deg, rgba(16,185,129,.15), transparent); border: 1px solid rgba(52,211,153,.2); }
    .nx-pc-stat-icon { width: 2.5rem; height: 2.5rem; flex-shrink: 0; border-radius: .75rem; display: flex; align-items: center; justify-content: center;
                       color: #6ee7b7; background: rgba(16,185,129,.2); }
    .nx-pc-stat-title { font-size: .875rem; font-weight: 600; color: #fff; }
    .nx-pc-stat-sub { font-size: .75rem; color: #94a3b8; }

    /* ── Technology marquee (slim bar under the header) ── */
    .nx-tech { position: relative; overflow: hidden; padding: .7rem 0;
               background: linear-gradient(180deg, #f8fafc, #fff);
               border-top: 1px solid #eef2f7; border-bottom: 1px solid #e2e8f0; }
    .nx-tech-viewport { display: flex; overflow: hidden;
                        -webkit-mask-image: linear-gradient(90deg, transparent, #000 7%, #000 93%, transparent);
                        mask-image: linear-gradient(90deg, transparent, #000 7%, #000 93%, transparent); }
    .nx-tech-track { display: flex; flex-shrink: 0; align-items: center; gap: 2.75rem; padding-right: 2.75rem; margin: 0; list-style: none;
                     animation: nxMarquee 50s linear infinite; will-change: transform; }
    .nx-tech-item { display: flex; align-items: center; gap: .55rem; white-space: nowrap; color: #475569;
                    font-size: .875rem; font-weight: 600; letter-spacing: -.005em; line-height: 1; transition: color .25s; }
    .nx-tech-item svg { width: 22px; height: 22px; color: var(--brand, #1D4ED8); flex-shrink: 0; transition: transform .25s; }
    @media (hover: hover) {
        .nx-tech-viewport:hover .nx-tech-track { animation-play-state: paused; }
        .nx-tech-item:hover { color: var(--brand, #1D4ED8); }
        .nx-tech-item:hover svg { transform: scale(1.12); }
    }

    /* ── Services: hover explorer (lg+) and coloured cards (below lg) ── */
    .nx-sx { display: none; }
    .nx-sc-grid { display: grid; gap: 1rem; grid-template-columns: 1fr; }
    @media (min-width: 640px) { .nx-sc-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.25rem; } }
    @media (min-width: 1024px) {
        .nx-sx { display: grid; grid-template-columns: 5fr 7fr; gap: 2rem; align-items: stretch; }
        .nx-sc-grid { display: none; }
    }
    .nx-sx-list { margin: 0; padding: 0; list-style: none; display: flex; flex-direction: column; gap: .5rem; }
    .nx-sx-row { position: relative; display: flex; align-items: center; gap: 1rem; padding: 1.05rem 1.25rem; border-radius: 1rem;
                 border: 1px solid #e2e8f0; background: #fff; color: #0f172a; overflow: hidden;
                 transition: background .3s, border-color .3s, box-shadow .3s, transform .3s; }
    .nx-sx-row::before { content: ""; position: absolute; left: 0; top: 18%; bottom: 18%; width: 3px; border-radius: 3px;
                         background: var(--tone); transform: scaleY(0); transition: transform .3s; }
    .nx-sx-num { font-size: .75rem; font-weight: 700; color: #cbd5e1; width: 1.4rem; transition: color .3s; }
    .nx-sx-ico { width: 2.5rem; height: 2.5rem; border-radius: .75rem; display: grid; place-items: center; flex-shrink: 0;
                 background: var(--tone-soft); color: var(--tone); transition: background .3s, color .3s; }
    .nx-sx-title { flex: 1; font-weight: 600; font-size: 1rem; letter-spacing: -.01em; }
    .nx-sx-arrow { color: #cbd5e1; transition: color .3s, transform .3s; }
    .nx-sx-row.is-active { background: var(--tone-soft); border-color: color-mix(in srgb, var(--tone) 30%, transparent);
                           box-shadow: 0 10px 30px -12px color-mix(in srgb, var(--tone) 35%, transparent); transform: translateX(4px); }
    .nx-sx-row.is-active::before { transform: scaleY(1); }
    .nx-sx-row.is-active .nx-sx-num { color: var(--tone); }
    .nx-sx-row.is-active .nx-sx-ico { background: var(--tone); color: #fff; }
    .nx-sx-row.is-active .nx-sx-arrow { color: var(--tone); transform: translateX(3px); }
    .nx-sx-row:focus-visible { outline: 2px solid var(--tone); outline-offset: 2px; }

    .nx-sx-stage { display: grid; }
    .nx-sx-panel { grid-area: 1 / 1; position: relative; overflow: hidden; border-radius: 1.5rem; padding: 2.5rem;
                   color: #fff; display: flex; flex-direction: column;
                   background: radial-gradient(120% 90% at 100% 0%, color-mix(in srgb, var(--tone) 55%, #fff 0%) 0%, transparent 60%),
                               linear-gradient(145deg, var(--tone) 0%, var(--tone-deep) 100%);
                   box-shadow: 0 30px 60px -30px color-mix(in srgb, var(--tone) 70%, transparent);
                   opacity: 0; transform: translateY(14px) scale(.985); visibility: hidden;
                   transition: opacity .45s ease, transform .55s cubic-bezier(.2,.7,.2,1), visibility 0s .45s; }
    .nx-sx-panel.is-active { opacity: 1; transform: none; visibility: visible; transition-delay: 0s; }
    .nx-sx-big { width: 4.25rem; height: 4.25rem; border-radius: 1.25rem; display: grid; place-items: center;
                 background: rgba(255,255,255,.16); box-shadow: inset 0 0 0 1px rgba(255,255,255,.25); backdrop-filter: blur(6px); }
    .nx-sx-tag { margin-top: 1.75rem; font-size: .7rem; font-weight: 700; letter-spacing: .18em; text-transform: uppercase; color: rgba(255,255,255,.7); }
    .nx-sx-h { margin-top: .5rem; font-size: 1.85rem; line-height: 1.15; font-weight: 800; letter-spacing: -.025em; }
    .nx-sx-p { margin-top: .9rem; color: rgba(255,255,255,.85); line-height: 1.65; max-width: 34rem; }
    .nx-sx-feats { margin: 1.4rem 0 0; padding: 0; list-style: none; display: grid; grid-template-columns: 1fr 1fr; gap: .6rem 1.25rem; }
    .nx-sx-feats li { display: flex; align-items: flex-start; gap: .5rem; font-size: .9rem; color: rgba(255,255,255,.92); }
    .nx-sx-feats svg { flex-shrink: 0; margin-top: .2rem; padding: 2px; border-radius: 999px; background: rgba(255,255,255,.2); width: 18px; height: 18px; }
    .nx-sx-more { margin-top: auto; padding-top: 1.75rem; display: inline-flex; align-items: center; gap: .5rem; font-weight: 600; font-size: .95rem; }
    .nx-sx-orb { position: absolute; right: -5rem; bottom: -5rem; width: 16rem; height: 16rem; border-radius: 999px; pointer-events: none;
                 border: 1px solid rgba(255,255,255,.18); box-shadow: 0 0 0 2.5rem rgba(255,255,255,.04), 0 0 0 5rem rgba(255,255,255,.03); }

    .nx-sc { position: relative; display: flex; flex-direction: column; padding: 1.5rem; border-radius: 1.25rem; overflow: hidden;
             background: #fff; border: 1px solid #e2e8f0; color: #0f172a;
             transition: border-color .3s, box-shadow .3s, transform .3s; }
    .nx-sc::before { content: ""; position: absolute; inset: 0 0 auto 0; height: 3px; background: var(--tone); }
    .nx-sc::after { content: ""; position: absolute; right: -3rem; top: -3rem; width: 8rem; height: 8rem; border-radius: 999px;
                    background: var(--tone-soft); z-index: 0; transition: transform .4s; }
    .nx-sc > * { position: relative; z-index: 1; }
    .nx-sc-top { display: flex; align-items: center; justify-content: space-between; }
    .nx-sc-ico { width: 3rem; height: 3rem; border-radius: .9rem; display: grid; place-items: center; color: #fff;
                 background: linear-gradient(145deg, var(--tone), var(--tone-deep));
                 box-shadow: 0 10px 20px -10px var(--tone); }
    .nx-sc-num { font-size: .8rem; font-weight: 700; color: var(--tone); opacity: .6; }
    .nx-sc-h { margin-top: 1.1rem; font-size: 1.075rem; font-weight: 700; letter-spacing: -.01em; }
    .nx-sc-p { margin-top: .4rem; font-size: .9rem; line-height: 1.6; color: #64748b; flex: 1; }
    .nx-sc-more { margin-top: 1.1rem; display: inline-flex; align-items: center; gap: .4rem; font-size: .875rem; font-weight: 600; color: var(--tone); }
    .nx-sc:active { transform: scale(.99); }
    @media (hover: hover) {
        .nx-sc:hover { border-color: color-mix(in srgb, var(--tone) 35%, transparent); transform: translateY(-3px);
                       box-shadow: 0 18px 36px -18px color-mix(in srgb, var(--tone) 45%, transparent); }
        .nx-sc:hover::after { transform: scale(1.35); }
    }

    @keyframes nxProgress { to { transform: scaleX(1); } }
    @keyframes nxMarquee  { to { transform: translateX(-100%); } }
    @keyframes nxPulse    { 70% { box-shadow: 0 0 0 7px rgba(56,189,248,0); } 100% { box-shadow: 0 0 0 0 rgba(56,189,248,0); } }

    @media (max-width: 1023px) {
        .nx-tech-track { gap: 2.25rem; padding-right: 2.25rem; animation-duration: 42s; }
    }
    @media (max-width: 640px) {
        .nx-tech { padding: .55rem 0; }
        .nx-tech-viewport { -webkit-mask-image: linear-gradient(90deg, transparent, #000 10%, #000 90%, transparent);
                            mask-image: linear-gradient(90deg, transparent, #000 10%, #000 90%, transparent); }
        .nx-tech-track { gap: 1.6rem; padding-right: 1.6rem; animation-duration: 34s; }
        .nx-tech-item { font-size: .78rem; gap: .4rem; }
        .nx-tech-item svg { width: 18px; height: 18px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .nx-pc-slide.is-active .nx-pc-progress { animation: none; }
        .nx-pc-slide, .nx-pc-media img { transition: none; }
        .nx-pc-live { animation: none; }
        .nx-tech-track { animation: none; padding-left: 1rem; }
        .nx-tech-track[aria-hidden] { display: none; }
        .nx-tech-viewport { overflow-x: auto; scrollbar-width: none; }
        .nx-tech-viewport::-webkit-scrollbar { display: none; }
    }
</style>
@endpush

@push('scripts')
<script>
    // Rotating featured-project card. Each slide's progress bar drives the rotation (see @animationend),
    // so hovering (which pauses the bar) pauses the rotation too.
    window.nxProjectCard = function (count) {
        return {
            i: 0, hover: false, sx: null,
            next() { this.i = (this.i + 1) % count; },
            prev() { this.i = (this.i - 1 + count) % count; },
            go(k)  { this.i = k; },
            init() {
                this.$el.addEventListener('touchstart', e => { this.sx = e.touches[0].clientX; }, { passive: true });
                this.$el.addEventListener('touchend', e => {
                    if (this.sx === null) return;
                    const dx = e.changedTouches[0].clientX - this.sx;
                    if (Math.abs(dx) > 40) dx < 0 ? this.next() : this.prev();
                    this.sx = null;
                });
            },
        };
    };

    // Particle waves behind the hero: a perspective field of glowing dots moving in slow waves.
    (function () {
        const canvas = document.querySelector('[data-nx-waves]');
        if (!canvas || !canvas.getContext) return;
        const ctx = canvas.getContext('2d');
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const palette = [[59, 130, 246], [56, 189, 248], [34, 211, 238]];   // blue → sky → cyan
        let W = 0, H = 0, dpr = 1, cols = 0, rows = 0, raf = null, visible = true, t = 0, last = 0;
        let sprites = [], sparks = [];

        function sprite([r, g, b]) {
            const s = document.createElement('canvas');
            s.width = s.height = 32;
            const c = s.getContext('2d');
            const gr = c.createRadialGradient(16, 16, 0, 16, 16, 16);
            gr.addColorStop(0, `rgba(${r},${g},${b},1)`);
            gr.addColorStop(0.3, `rgba(${r},${g},${b},.55)`);
            gr.addColorStop(1, `rgba(${r},${g},${b},0)`);
            c.fillStyle = gr;
            c.fillRect(0, 0, 32, 32);
            return s;
        }

        function resize() {
            const rect = canvas.getBoundingClientRect();
            dpr = Math.min(window.devicePixelRatio || 1, 1.5);
            W = Math.max(1, Math.round(rect.width * dpr));
            H = Math.max(1, Math.round(rect.height * dpr));
            canvas.width = W; canvas.height = H;
            const small = rect.width < 640;
            cols = Math.round(Math.min(110, rect.width / (small ? 11 : 13)));
            rows = small ? 16 : 26;
            sparks = Array.from({ length: small ? 25 : 60 }, () => ({
                x: Math.random(), y: Math.random() * 0.85, s: 0.6 + Math.random() * 1.6,
                p: Math.random() * Math.PI * 2, v: 0.004 + Math.random() * 0.01,
            }));
            if (reduce || !raf) draw();
        }

        function draw() {
            ctx.clearRect(0, 0, W, H);
            ctx.globalCompositeOperation = 'lighter';
            const amp = H * 0.075;
            for (let r = 0; r < rows; r++) {
                const z = r / (rows - 1);                       // 0 = far, 1 = near
                const p = 0.3 + z * 0.9;                        // perspective scale
                const yBase = H * 0.5 + Math.pow(z, 1.5) * H * 0.6;
                for (let c = 0; c < cols; c++) {
                    const xn = (c / (cols - 1)) * 2 - 1;        // -1 … 1
                    const wave = Math.sin(xn * 3.2 + t * 0.8 + z * 4) * 0.6 + Math.sin(xn * 5.5 - t * 0.55 + z * 2.2) * 0.4;
                    const x = W / 2 + xn * W * 0.62 * (0.55 + p * 0.6);
                    const y = yBase + wave * amp * p;
                    if (x < -20 || x > W + 20 || y > H + 20) continue;
                    const edge = 1 - Math.pow(Math.abs(xn), 4);
                    const crest = 0.65 + 0.35 * wave;
                    ctx.globalAlpha = Math.max(0, (0.08 + z * 0.5) * edge * crest);
                    const size = (1.6 + z * 4.2) * dpr;
                    const sp = sprites[xn < -0.3 ? 0 : xn < 0.35 ? 1 : 2];
                    ctx.drawImage(sp, x - size, y - size, size * 2, size * 2);
                }
            }
            for (const s of sparks) {
                ctx.globalAlpha = 0.25 + 0.35 * Math.sin(s.p + t * 2 * s.v * 60);
                const size = s.s * 2.4 * dpr;
                ctx.drawImage(sprites[1], s.x * W - size, s.y * H - size, size * 2, size * 2);
            }
            ctx.globalAlpha = 1;
            ctx.globalCompositeOperation = 'source-over';
        }

        function frame(now) {
            raf = null;
            if (!visible || document.hidden) return;
            const dt = Math.min(64, now - (last || now));
            last = now;
            t += dt / 1000;
            for (const s of sparks) { s.y -= s.v * dt / 1000; if (s.y < -0.02) { s.y = 0.9; s.x = Math.random(); } }
            draw();
            raf = requestAnimationFrame(frame);
        }

        function start() {
            if (reduce || raf || !visible || document.hidden) return;
            last = 0;
            raf = requestAnimationFrame(frame);
        }

        sprites = palette.map(sprite);
        resize();
        if ('ResizeObserver' in window) new ResizeObserver(resize).observe(canvas);
        else window.addEventListener('resize', resize);
        if ('IntersectionObserver' in window) {
            new IntersectionObserver(([e]) => { visible = e.isIntersecting; start(); }).observe(canvas);
        }
        document.addEventListener('visibilitychange', start);
        start();
    })();
</script>
@endpush
