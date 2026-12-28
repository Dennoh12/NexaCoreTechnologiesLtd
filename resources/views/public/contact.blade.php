@extends('layouts.public')

@section('title', 'Contact Us')
@section('description', 'Contact NexaCore Technologies in Nairobi, Kenya. Call, email or send us a message about your website, software or IT project. We respond within 24 hours.')
@section('hide_cta', true)

@section('content')
@php
    $setting = fn ($key, $default = '') => \App\Models\Setting::get($key, $default) ?: $default;
    $phone = $setting('contact_phone', '+254 700 000 000');
    $email = $setting('contact_email', 'info@nexacoretech.co.ke');
    $address = collect([$setting('address'), $setting('city'), $setting('country')])->filter()->implode(', ') ?: 'Nairobi, Kenya';
    $hours = $setting('business_hours', "Mon to Fri: 8:00am to 6:00pm\nSaturday: 9:00am to 2:00pm");
    $waNumber = preg_replace('/\D+/', '', $phone);
    $err = 'mt-1.5 text-xs font-medium text-red-600';
@endphp

@include('partials.page-hero', [
    'eyebrow' => 'Get in touch',
    'title' => "Let's talk about your project",
    'subtitle' => "Have a question or an idea? Send us a message and we'll get back to you within 24 hours.",
    'crumbs' => ['Contact' => null],
])

<section class="section bg-background">
    <div class="container-site">
        {{-- Quick contact cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5 -mt-24 sm:-mt-28 lg:-mt-32 mb-10 lg:mb-14 relative">
            @foreach([
                ['Call us', $phone, 'tel:' . preg_replace('/\s+/', '', $phone), 'M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z'],
                ['Email us', $email, 'mailto:' . $email, 'M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75'],
                ['WhatsApp', 'Chat with us instantly', 'https://wa.me/' . $waNumber, 'M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z'],
            ] as [$label, $value, $href, $icon])
            <a href="{{ $href }}" @if(str_starts_with($href, 'http')) target="_blank" rel="noopener" @endif
               class="group card hover-lift flex items-center gap-4 shadow-lg shadow-slate-900/5">
                <span class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center flex-shrink-0 group-hover:bg-primary group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                </span>
                <span class="min-w-0">
                    <span class="block text-sm text-muted">{{ $label }}</span>
                    <span class="block font-semibold text-dark truncate">{{ $value }}</span>
                </span>
            </a>
            @endforeach
        </div>

        <div class="grid lg:grid-cols-5 gap-8 lg:gap-10">
            {{-- Form --}}
            <div class="lg:col-span-3">
                <div class="card lg:p-10">
                    <h2 class="text-2xl font-bold text-dark tracking-tight">Send us a message</h2>
                    <p class="mt-1.5 text-sm text-muted">Fields marked <span class="text-red-500">*</span> are required.</p>
                    <form method="POST" action="{{ route('contact.store') }}" class="mt-8 space-y-5">
                        @csrf
                        <x-honeypot />
                        <div class="form-grid">
                            <div>
                                <label for="name" class="label">Full name <span class="text-red-500">*</span></label>
                                <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name"
                                       class="input @error('name') border-red-400 @enderror" placeholder="Jane Wanjiku">
                                @error('name') <p class="{{ $err }}">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="email" class="label">Email address <span class="text-red-500">*</span></label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                                       class="input @error('email') border-red-400 @enderror" placeholder="you@company.com">
                                @error('email') <p class="{{ $err }}">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="phone" class="label">Phone number</label>
                                <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel"
                                       class="input @error('phone') border-red-400 @enderror" placeholder="+254 700 000 000">
                                @error('phone') <p class="{{ $err }}">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="service" class="label">Service of interest</label>
                                <select id="service" name="service" class="input">
                                    <option value="">Select a service…</option>
                                    @foreach($services as $service)
                                    <option value="{{ $service }}" @selected(old('service') === $service)>{{ $service }}</option>
                                    @endforeach
                                    <option value="Other" @selected(old('service') === 'Other')>Other</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label for="message" class="label">Message <span class="text-red-500">*</span></label>
                            <textarea id="message" name="message" rows="6" required
                                      class="input @error('message') border-red-400 @enderror"
                                      placeholder="Tell us about your project or question…">{{ old('message') }}</textarea>
                            @error('message') <p class="{{ $err }}">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="btn-primary btn-lg w-full sm:w-auto">
                            Send message
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Info --}}
            <aside class="lg:col-span-2 space-y-6">
                <div class="card">
                    <h3 class="card-title">Visit our office</h3>
                    <dl class="mt-5 space-y-5 text-sm">
                        <div class="flex gap-3">
                            <dt class="sr-only">Address</dt>
                            <svg class="w-5 h-5 text-primary flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                            <dd class="text-slate-600">{{ $address }}</dd>
                        </div>
                        <div class="flex gap-3">
                            <dt class="sr-only">Business hours</dt>
                            <svg class="w-5 h-5 text-primary flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <dd class="text-slate-600">{!! nl2br(e($hours)) !!}</dd>
                        </div>
                    </dl>
                </div>

                <div class="card-flush">
                    <iframe
                        src="https://www.google.com/maps?q={{ urlencode($address) }}&output=embed"
                        class="w-full h-64 lg:h-72 block" style="border:0;" allowfullscreen loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade" title="Map showing the NexaCore office"></iframe>
                </div>

                <div class="rounded-2xl bg-gradient-to-br from-primary to-indigo-600 text-white p-6">
                    <h3 class="font-bold text-lg">Have a project in mind?</h3>
                    <p class="mt-1.5 text-sm text-blue-100">Get a detailed, no-obligation quote within 24 hours.</p>
                    <a href="{{ route('quote') }}" class="btn w-full mt-5 bg-white text-primary hover:bg-blue-50">Request a free quote</a>
                </div>
            </aside>
        </div>
    </div>
</section>

@endsection
