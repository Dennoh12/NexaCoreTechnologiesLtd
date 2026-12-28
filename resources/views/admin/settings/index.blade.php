@extends('layouts.admin')
@section('title', 'Settings')
@section('page-title', 'Settings')
@php use App\Models\Setting; @endphp

@section('content')

<div class="max-w-3xl" x-data="{ tab: 'general' }">
    {{-- Tab Nav --}}
    <div class="flex border-b border-slate-200 mb-6 gap-1 overflow-x-auto [scrollbar-width:none]">
        @foreach(['general' => 'General', 'contact' => 'Contact', 'social' => 'Social Media', 'homepage' => 'Homepage', 'email' => 'Email', 'payments' => 'Payments'] as $key => $label)
        <button type="button" x-on:click="tab = '{{ $key }}'"
                class="shrink-0 whitespace-nowrap px-4 py-2 text-sm font-medium rounded-t-lg transition-colors"
                :class="tab === '{{ $key }}' ? 'text-primary border-b-2 border-primary' : 'text-muted hover:text-dark'">
            {{ $label }}
        </button>
        @endforeach
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf @method('PUT')

        {{-- General --}}
        <div x-show="tab === 'general'" class="card space-y-4">
            <h3 class="font-semibold text-dark mb-2">General Settings</h3>
            <div>
                <label class="label">Company Name</label>
                <input type="text" name="company_name" value="{{ old('company_name', Setting::get('company_name', 'NexaCore Technologies Ltd')) }}" class="input">
            </div>
            <div>
                <label class="label">Tagline</label>
                <input type="text" name="tagline" value="{{ old('tagline', Setting::get('tagline')) }}" class="input" placeholder="Your digital transformation partner">
            </div>
            <div>
                <label class="label">About Us (short)</label>
                <textarea name="about_short" rows="3" class="input resize-none">{{ old('about_short', Setting::get('about_short')) }}</textarea>
            </div>
            <div>
                <label class="label">Website URL</label>
                <input type="url" name="site_url" value="{{ old('site_url', Setting::get('site_url')) }}" class="input">
            </div>
            <div>
                <label class="label">Currency</label>
                <select name="currency" class="input">
                    @foreach(['KES' => 'Kenyan Shilling (KES)', 'USD' => 'US Dollar (USD)', 'GBP' => 'British Pound (GBP)'] as $code => $label)
                    <option value="{{ $code }}" {{ Setting::get('currency', 'KES') === $code ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Contact --}}
        <div x-show="tab === 'contact'" class="card space-y-4" x-cloak>
            <h3 class="font-semibold text-dark mb-2">Contact Information</h3>
            <div>
                <label class="label">Email Address</label>
                <input type="email" name="contact_email" value="{{ old('contact_email', Setting::get('contact_email')) }}" class="input">
            </div>
            <div>
                <label class="label">Phone Number</label>
                <input type="text" name="contact_phone" value="{{ old('contact_phone', Setting::get('contact_phone')) }}" class="input" placeholder="+254 7XX XXX XXX">
            </div>
            <div>
                <label class="label">Address</label>
                <textarea name="address" rows="2" class="input resize-none">{{ old('address', Setting::get('address')) }}</textarea>
            </div>
            <div>
                <label class="label">City</label>
                <input type="text" name="city" value="{{ old('city', Setting::get('city', 'Nairobi')) }}" class="input">
            </div>
            <div>
                <label class="label">Country</label>
                <input type="text" name="country" value="{{ old('country', Setting::get('country', 'Kenya')) }}" class="input">
            </div>
            <div>
                <label class="label">Google Maps Embed URL</label>
                <input type="text" name="maps_url" value="{{ old('maps_url', Setting::get('maps_url')) }}" class="input">
            </div>
            <div>
                <label class="label">Business Hours</label>
                <textarea name="business_hours" rows="3" class="input" placeholder="Mon to Fri: 8am to 6pm&#10;Sat: 9am to 2pm">{{ old('business_hours', Setting::get('business_hours')) }}</textarea>
                <p class="text-xs text-muted mt-1">Shown in the website footer. Each line is displayed separately.</p>
            </div>
        </div>

        {{-- Social --}}
        <div x-show="tab === 'social'" class="card space-y-4" x-cloak>
            <h3 class="font-semibold text-dark mb-2">Social Media Links</h3>
            @foreach(['facebook' => 'Facebook', 'twitter' => 'Twitter / X', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube', 'github' => 'GitHub'] as $key => $label)
            <div>
                <label class="label">{{ $label }}</label>
                <input type="url" name="social_{{ $key }}" value="{{ old('social_'.$key, Setting::get('social_'.$key)) }}" class="input" placeholder="https://{{ $key }}.com/...">
            </div>
            @endforeach
        </div>

        {{-- Email --}}
        <div x-show="tab === 'email'" class="card space-y-4" x-cloak>
            <h3 class="font-semibold text-dark mb-2">Email Configuration</h3>
            <div>
                <label class="label">From Name</label>
                <input type="text" name="mail_from_name" value="{{ old('mail_from_name', Setting::get('mail_from_name', 'NexaCore Technologies')) }}" class="input">
            </div>
            <div>
                <label class="label">From Email</label>
                <input type="email" name="mail_from_address" value="{{ old('mail_from_address', Setting::get('mail_from_address')) }}" class="input">
            </div>
            <div>
                <label class="label">Invoice Email Footer</label>
                <textarea name="invoice_footer" rows="3" class="input resize-none" placeholder="Payment instructions, bank details...">{{ old('invoice_footer', Setting::get('invoice_footer')) }}</textarea>
            </div>
        </div>

        {{-- Homepage --}}
        <div x-show="tab === 'homepage'" class="card space-y-4" x-cloak>
            <h3 class="font-semibold text-dark mb-2">Homepage Statistics</h3>
            <p class="text-sm text-muted">These numbers appear in the home page hero and the "Why NexaCore" results panel, and on the About page. Example: 150+</p>
            <div class="grid sm:grid-cols-2 gap-4">
                @foreach([
                    'stat_projects'     => ['Projects completed', '150+'],
                    'stat_clients'      => ['Happy clients', '80+'],
                    'stat_experience'   => ['Years of experience', '5+'],
                    'stat_technologies' => ['Technologies mastered', '30+'],
                ] as $key => [$label, $default])
                <div>
                    <label class="label">{{ $label }}</label>
                    <input type="text" name="{{ $key }}" value="{{ old($key, Setting::get($key, $default)) }}" class="input" maxlength="10" placeholder="{{ $default }}">
                </div>
                @endforeach
            </div>
        </div>

        {{-- Payments --}}
        <div x-show="tab === 'payments'" class="card space-y-4" x-cloak>
            <h3 class="font-semibold text-dark mb-2">Payment Settings</h3>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-sm text-blue-700 mb-2">
                M-Pesa credentials are configured in the <code>.env</code> file for security.
            </div>
            <div>
                <label class="label">M-Pesa Paybill / Till Number</label>
                <input type="text" name="mpesa_shortcode_display" value="{{ old('mpesa_shortcode_display', Setting::get('mpesa_shortcode_display')) }}" class="input">
            </div>
            <div>
                <label class="label">Invoice Tax Rate (%)</label>
                <input type="number" name="default_tax_rate" value="{{ old('default_tax_rate', Setting::get('default_tax_rate', '16')) }}" class="input w-24" min="0" max="100">
            </div>
            <div>
                <label class="label">Invoice Payment Terms (days)</label>
                <input type="number" name="payment_terms_days" value="{{ old('payment_terms_days', Setting::get('payment_terms_days', '14')) }}" class="input w-24" min="1">
            </div>
        </div>

        <div class="mt-5">
            <button type="submit" class="btn-primary">Save Settings</button>
        </div>
    </form>
</div>

@endsection
