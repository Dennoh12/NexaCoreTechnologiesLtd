@extends('layouts.public')

@section('title', 'Get a Free Quote — NexaCore Technologies Ltd')

@section('content')

<section class="bg-gradient-to-r from-dark to-primary py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="text-blue-200 font-semibold text-sm uppercase tracking-wider mb-2">Free Consultation</p>
            <h1 class="text-4xl sm:text-5xl font-bold text-white mb-4">Get a Free Quote</h1>
            <p class="text-xl text-white/70">Tell us about your project. We'll review it and send you a detailed quote within 24 hours — no obligation.</p>
        </div>
    </div>
</section>

<section class="py-20 bg-background">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="card">
            <form method="POST" action="{{ route('quote.store') }}" class="space-y-6">
                @csrf

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="label">Full Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="input @error('name') border-red-500 @enderror" placeholder="John Doe">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label">Email Address *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="input @error('email') border-red-500 @enderror" placeholder="john@example.com">
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="label">Phone Number</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" class="input" placeholder="+254 700 000 000">
                    </div>
                    <div>
                        <label class="label">Company Name</label>
                        <input type="text" name="company_name" value="{{ old('company_name') }}" class="input" placeholder="Optional">
                    </div>
                </div>

                <div>
                    <label class="label">Services Required * <span class="text-muted text-xs">(Select all that apply)</span></label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mt-2">
                        @foreach($services as $service)
                        <label class="flex items-center gap-2 p-3 border border-slate-200 rounded-lg hover:border-primary cursor-pointer transition-colors has-[:checked]:border-primary has-[:checked]:bg-primary/5">
                            <input type="checkbox" name="services[]" value="{{ $service }}"
                                   {{ in_array($service, old('services', [])) ? 'checked' : '' }}
                                   class="rounded border-slate-300 text-primary focus:ring-primary">
                            <span class="text-sm text-nexatext font-medium">{{ $service }}</span>
                        </label>
                        @endforeach
                    </div>
                    @error('services') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="label">Project Description *</label>
                    <textarea name="description" rows="5" required
                              class="input @error('description') border-red-500 @enderror"
                              placeholder="Describe your project in detail — what you need, your goals, target audience, any specific requirements...">{{ old('description') }}</textarea>
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="label">Budget Range</label>
                        <select name="budget" class="input">
                            <option value="">Select budget range...</option>
                            <option value="Under KES 50,000" {{ old('budget') === 'Under KES 50,000' ? 'selected' : '' }}>Under KES 50,000</option>
                            <option value="KES 50,000 – 150,000" {{ old('budget') === 'KES 50,000 – 150,000' ? 'selected' : '' }}>KES 50,000 – 150,000</option>
                            <option value="KES 150,000 – 500,000" {{ old('budget') === 'KES 150,000 – 500,000' ? 'selected' : '' }}>KES 150,000 – 500,000</option>
                            <option value="KES 500,000 – 1,000,000" {{ old('budget') === 'KES 500,000 – 1,000,000' ? 'selected' : '' }}>KES 500,000 – 1,000,000</option>
                            <option value="Over KES 1,000,000" {{ old('budget') === 'Over KES 1,000,000' ? 'selected' : '' }}>Over KES 1,000,000</option>
                        </select>
                    </div>
                    <div>
                        <label class="label">Project Timeline</label>
                        <select name="timeline" class="input">
                            <option value="">Select timeline...</option>
                            <option value="ASAP (Under 2 weeks)" {{ old('timeline') === 'ASAP (Under 2 weeks)' ? 'selected' : '' }}>ASAP (Under 2 weeks)</option>
                            <option value="2–4 weeks" {{ old('timeline') === '2–4 weeks' ? 'selected' : '' }}>2–4 weeks</option>
                            <option value="1–3 months" {{ old('timeline') === '1–3 months' ? 'selected' : '' }}>1–3 months</option>
                            <option value="3–6 months" {{ old('timeline') === '3–6 months' ? 'selected' : '' }}>3–6 months</option>
                            <option value="6+ months" {{ old('timeline') === '6+ months' ? 'selected' : '' }}>6+ months</option>
                            <option value="Flexible" {{ old('timeline') === 'Flexible' ? 'selected' : '' }}>Flexible</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="label">How Did You Hear About Us?</label>
                    <select name="source" class="input">
                        <option value="">Select...</option>
                        <option value="Google Search" {{ old('source') === 'Google Search' ? 'selected' : '' }}>Google Search</option>
                        <option value="Social Media" {{ old('source') === 'Social Media' ? 'selected' : '' }}>Social Media</option>
                        <option value="Referral / Friend" {{ old('source') === 'Referral / Friend' ? 'selected' : '' }}>Referral / Friend</option>
                        <option value="LinkedIn" {{ old('source') === 'LinkedIn' ? 'selected' : '' }}>LinkedIn</option>
                        <option value="Event / Conference" {{ old('source') === 'Event / Conference' ? 'selected' : '' }}>Event / Conference</option>
                        <option value="Other" {{ old('source') === 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>

                <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 text-sm text-blue-700">
                    <strong>What happens next?</strong> Our team will review your request and send you a detailed quote with timeline estimates within 24 hours. No commitment required.
                </div>

                <button type="submit" class="btn-primary w-full justify-center text-lg py-4">
                    Submit Quote Request
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                </button>
            </form>
        </div>
    </div>
</section>

@endsection
