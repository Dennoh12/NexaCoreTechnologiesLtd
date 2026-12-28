@extends('layouts.public')

@section('title', 'Get a Free Quote')
@section('description', 'Tell us about your project and get a detailed, no-obligation quote from NexaCore Technologies within 24 hours.')
@section('hide_cta', true)

@section('content')
@php
    $err = 'mt-1.5 text-xs font-medium text-red-600';
    $selectedServices = old('services', request('service') ? [request('service')] : []);
    $budgets = ['Under KES 50,000', 'KES 50,000 to 150,000', 'KES 150,000 to 500,000', 'KES 500,000 to 1,000,000', 'Over KES 1,000,000'];
    $timelines = ['ASAP (Under 2 weeks)', '2 to 4 weeks', '1 to 3 months', '3 to 6 months', '6+ months', 'Flexible'];
    $sources = ['Google Search', 'Social Media', 'Referral / Friend', 'LinkedIn', 'Event / Conference', 'Other'];
@endphp

@include('partials.page-hero', [
    'eyebrow' => 'Free consultation',
    'title' => 'Get a free project quote',
    'subtitle' => "Tell us what you need. We'll review it and send a detailed quote with timelines within 24 hours, with no obligation.",
    'crumbs' => ['Get a quote' => null],
])

<section class="section bg-background">
    <div class="container-site grid lg:grid-cols-3 gap-8 lg:gap-10 items-start">
        <form method="POST" action="{{ route('quote.store') }}" class="lg:col-span-2 card lg:p-10 space-y-10">
            @csrf
            <x-honeypot />

            {{-- Step 1 --}}
            <fieldset>
                <legend class="flex items-center gap-3 text-lg font-semibold text-dark">
                    <span class="w-8 h-8 rounded-full bg-primary text-white text-sm font-bold flex items-center justify-center">1</span>
                    Your details
                </legend>
                <div class="form-grid mt-6">
                    <div>
                        <label for="name" class="label">Full name <span class="text-red-500">*</span></label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" class="input @error('name') border-red-400 @enderror" placeholder="Jane Wanjiku">
                        @error('name') <p class="{{ $err }}">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="label">Email address <span class="text-red-500">*</span></label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="input @error('email') border-red-400 @enderror" placeholder="you@company.com">
                        @error('email') <p class="{{ $err }}">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="phone" class="label">Phone number</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" class="input @error('phone') border-red-400 @enderror" placeholder="+254 700 000 000">
                        @error('phone') <p class="{{ $err }}">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="company_name" class="label">Company <span class="text-muted font-normal">(optional)</span></label>
                        <input id="company_name" type="text" name="company_name" value="{{ old('company_name') }}" autocomplete="organization" class="input" placeholder="Your company name">
                    </div>
                </div>
            </fieldset>

            {{-- Step 2 --}}
            <fieldset>
                <legend class="flex items-center gap-3 text-lg font-semibold text-dark">
                    <span class="w-8 h-8 rounded-full bg-primary text-white text-sm font-bold flex items-center justify-center">2</span>
                    What do you need? <span class="text-red-500">*</span>
                </legend>
                <p class="mt-1.5 ml-11 text-sm text-muted">Select all that apply.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3 mt-5">
                    @foreach($services as $service)
                    <label class="relative flex items-center gap-3 p-3.5 rounded-xl ring-1 ring-slate-200 bg-white hover:ring-primary/50 cursor-pointer transition has-[:checked]:ring-2 has-[:checked]:ring-primary has-[:checked]:bg-primary/5">
                        <input type="checkbox" name="services[]" value="{{ $service }}" @checked(in_array($service, $selectedServices))
                               class="w-4 h-4 rounded border-slate-300 text-primary focus:ring-primary/30">
                        <span class="text-sm font-medium text-dark">{{ $service }}</span>
                    </label>
                    @endforeach
                </div>
                @error('services') <p class="{{ $err }}">{{ $message }}</p> @enderror

                <div class="mt-6">
                    <label for="description" class="label">Project description <span class="text-red-500">*</span></label>
                    <textarea id="description" name="description" rows="6" required
                              class="input @error('description') border-red-400 @enderror"
                              placeholder="What would you like to build? Tell us about your goals, audience and any specific requirements…">{{ old('description') }}</textarea>
                    @error('description') <p class="{{ $err }}">{{ $message }}</p> @enderror
                </div>
            </fieldset>

            {{-- Step 3 --}}
            <fieldset>
                <legend class="flex items-center gap-3 text-lg font-semibold text-dark">
                    <span class="w-8 h-8 rounded-full bg-primary text-white text-sm font-bold flex items-center justify-center">3</span>
                    Budget &amp; timeline
                </legend>
                <div class="form-grid mt-6">
                    <div>
                        <label for="budget" class="label">Budget range</label>
                        <select id="budget" name="budget" class="input">
                            <option value="">Select budget range…</option>
                            @foreach($budgets as $option)<option value="{{ $option }}" @selected(old('budget') === $option)>{{ $option }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label for="timeline" class="label">Timeline</label>
                        <select id="timeline" name="timeline" class="input">
                            <option value="">Select timeline…</option>
                            @foreach($timelines as $option)<option value="{{ $option }}" @selected(old('timeline') === $option)>{{ $option }}</option>@endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="source" class="label">How did you hear about us?</label>
                        <select id="source" name="source" class="input">
                            <option value="">Select…</option>
                            @foreach($sources as $option)<option value="{{ $option }}" @selected(old('source') === $option)>{{ $option }}</option>@endforeach
                        </select>
                    </div>
                </div>
            </fieldset>

            <div class="pt-2 flex flex-col sm:flex-row sm:items-center gap-4 border-t border-slate-100 pt-8">
                <button type="submit" class="btn-primary btn-lg w-full sm:w-auto">
                    Submit quote request
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                </button>
                <p class="text-xs text-muted">We'll never share your details. No spam, ever.</p>
            </div>
        </form>

        <aside class="space-y-6 lg:sticky lg:top-24">
            <div class="card">
                <h3 class="card-title">What happens next?</h3>
                <ol class="mt-5 space-y-5">
                    @foreach([
                        ['We review your request', 'A specialist reads through your requirements, usually the same day.'],
                        ['We send a detailed quote', 'Clear scope, pricing and timeline within 24 hours.'],
                        ['Kick-off call', "If you're happy, we schedule a call and get started."],
                    ] as [$title, $desc])
                    <li class="flex gap-4">
                        <span class="w-7 h-7 rounded-full bg-primary/10 text-primary text-xs font-bold flex items-center justify-center flex-shrink-0">{{ $loop->iteration }}</span>
                        <div>
                            <p class="text-sm font-semibold text-dark">{{ $title }}</p>
                            <p class="mt-0.5 text-sm text-muted">{{ $desc }}</p>
                        </div>
                    </li>
                    @endforeach
                </ol>
            </div>
            <div class="rounded-2xl bg-dark text-white p-6">
                <div class="flex text-amber-400 gap-0.5">
                    @for($i = 0; $i < 5; $i++)<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor
                </div>
                <p class="mt-3 text-sm text-slate-300 leading-relaxed">“They built our platform from scratch in just 6 weeks, and sales grew by 180% in the first quarter.”</p>
                <p class="mt-3 text-sm font-semibold">Grace Wambui <span class="font-normal text-slate-400">· ShopFast Kenya</span></p>
            </div>
            <p class="text-sm text-muted text-center">Prefer to talk? <a href="{{ route('contact') }}" class="font-semibold text-primary hover:text-accent">Contact us</a></p>
        </aside>
    </div>
</section>

@endsection
