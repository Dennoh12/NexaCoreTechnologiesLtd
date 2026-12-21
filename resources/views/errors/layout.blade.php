{{-- Self-contained error layout: no Vite assets or database calls, so it still renders when those are what failed. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') — {{ config('app.name') }}</title>
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body { height: 100%; }
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;
               padding: 32px 16px; color: #1E293B; background: #F8FAFC; position: relative; overflow-x: hidden;
               font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
               -webkit-font-smoothing: antialiased; }
        body::before { content: ""; position: absolute; inset: 0; pointer-events: none;
               background-image: linear-gradient(to right, rgba(15,23,42,.05) 1px, transparent 1px),
                                 linear-gradient(to bottom, rgba(15,23,42,.05) 1px, transparent 1px);
               background-size: 40px 40px;
               -webkit-mask-image: radial-gradient(ellipse at center, #000 20%, transparent 70%);
                       mask-image: radial-gradient(ellipse at center, #000 20%, transparent 70%); }
        body::after { content: ""; position: absolute; top: -160px; left: 50%; transform: translateX(-50%);
               width: 560px; max-width: 100%; height: 360px; border-radius: 50%; background: rgba(29,78,216,.18);
               filter: blur(100px); pointer-events: none; }
        .box { position: relative; z-index: 1; width: 100%; max-width: 520px; text-align: center; }
        .brand { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; margin-bottom: 48px; }
        .logo { width: 40px; height: 40px; border-radius: 12px; color: #fff; font-weight: 700; font-size: 18px;
                background: linear-gradient(135deg, #1D4ED8, #0EA5E9); display: flex; align-items: center; justify-content: center;
                box-shadow: 0 8px 20px -6px rgba(29,78,216,.5); }
        .name { font-weight: 700; font-size: 19px; color: #0F172A; letter-spacing: -.01em; }
        .name span { color: #1D4ED8; }
        .code { font-size: clamp(72px, 22vw, 128px); font-weight: 800; line-height: 1; margin: 0 0 20px; letter-spacing: -.05em;
                background: linear-gradient(135deg, #1D4ED8 20%, #0EA5E9); -webkit-background-clip: text; background-clip: text; color: transparent; }
        h1 { font-size: clamp(22px, 5vw, 30px); line-height: 1.25; color: #0F172A; margin: 0 0 12px; letter-spacing: -.02em; }
        p { color: #64748B; line-height: 1.65; margin: 0 auto 32px; max-width: 420px; }
        .actions { display: flex; flex-wrap: wrap; gap: 12px; justify-content: center; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-width: 160px;
               background: #1D4ED8; color: #fff; text-decoration: none; font-weight: 600; font-size: 15px;
               padding: 12px 22px; border-radius: 12px; box-shadow: 0 6px 16px -6px rgba(29,78,216,.6);
               transition: background .15s, transform .15s; }
        .btn:hover { background: #2563EB; transform: translateY(-1px); }
        .btn-light { background: #fff; color: #0F172A; box-shadow: 0 0 0 1px #E2E8F0; }
        .btn-light:hover { background: #F1F5F9; }
        .foot { margin-top: 48px; font-size: 13px; color: #94A3B8; }
        .foot a { color: #64748B; }
        @media (max-width: 420px) { .btn { width: 100%; } }
    </style>
</head>
<body>
    <main class="box">
        <a href="/" class="brand">
            <img src="/images/logo-mark.png" alt="" width="48" height="40" style="height:40px;width:auto">
            <span class="name">NexaCore<span>Tech</span></span>
        </a>
        <p class="code">@yield('code')</p>
        <h1>@yield('heading')</h1>
        <p>@yield('message')</p>
        <div class="actions">
            @hasSection('action')
                @yield('action')
            @else
                <a href="/" class="btn">Back to Home</a>
                <a href="/contact" class="btn btn-light">Contact support</a>
            @endif
        </div>
        <p class="foot">&copy; {{ date('Y') }} NexaCore Technologies Ltd</p>
    </main>
</body>
</html>
