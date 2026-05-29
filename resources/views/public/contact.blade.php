@extends('layouts.public')

@section('title', 'Contact Us — NexaCore Technologies Ltd')

@section('content')

<section class="bg-gradient-to-r from-dark to-slate-800 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="text-primary font-semibold text-sm uppercase tracking-wider mb-2">Get In Touch</p>
            <h1 class="text-4xl sm:text-5xl font-bold text-white mb-4">Contact Us</h1>
            <p class="text-xl text-white/70">We'd love to hear from you. Send us a message and we'll respond within 24 hours.</p>
        </div>
    </div>
</section>

<section class="py-20 bg-background">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-10">
            {{-- Contact Form --}}
            <div class="lg:col-span-2">
                <div class="card">
                    <h2 class="text-2xl font-bold text-dark mb-6">Send Us a Message</h2>
                    <form method="POST" action="{{ route('contact.store') }}" class="space-y-5">
                        @csrf
                        <div class="grid sm:grid-cols-2 gap-5">
                            <div>
                                <label class="label">Full Name *</label>
                                <input type="text" name="name" value="{{ old('name') }}" required
                                       class="input @error('name') border-red-500 @enderror"
                                       placeholder="John Doe">
                                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="label">Email Address *</label>
                                <input type="email" name="email" value="{{ old('email') }}" required
                                       class="input @error('email') border-red-500 @enderror"
                                       placeholder="john@example.com">
                                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-5">
                            <div>
                                <label class="label">Phone Number</label>
                                <input type="tel" name="phone" value="{{ old('phone') }}"
                                       class="input" placeholder="+254 700 000 000">
                            </div>
                            <div>
                                <label class="label">Service Interested In</label>
                                <select name="service" class="input">
                                    <option value="">Select a service...</option>
                                    @foreach($services as $service)
                                    <option value="{{ $service }}" {{ old('service') === $service ? 'selected' : '' }}>{{ $service }}</option>
                                    @endforeach
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="label">Message *</label>
                            <textarea name="message" rows="5" required
                                      class="input @error('message') border-red-500 @enderror"
                                      placeholder="Tell us about your project or question...">{{ old('message') }}</textarea>
                            @error('message') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="btn-primary w-full justify-center">
                            Send Message
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Contact Info --}}
            <div class="space-y-6">
                <div class="card">
                    <h3 class="font-semibold text-dark mb-4">Contact Information</h3>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <p class="font-medium text-dark text-sm">Office Address</p>
                                <p class="text-muted text-sm">Nairobi CBD, Kenya</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            <div>
                                <p class="font-medium text-dark text-sm">Phone / WhatsApp</p>
                                <p class="text-muted text-sm">+254 700 000 000</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <p class="font-medium text-dark text-sm">Email</p>
                                <p class="text-muted text-sm">info@nexacoretech.co.ke</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <p class="font-medium text-dark text-sm">Working Hours</p>
                                <p class="text-muted text-sm">Mon–Fri: 8:00am – 6:00pm</p>
                                <p class="text-muted text-sm">Saturday: 9:00am – 2:00pm</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Google Maps --}}
                <div class="card p-0 overflow-hidden">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15955.277444357687!2d36.81677735!3d-1.2920659!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182f10d664e60797%3A0x754f5a7d95b7b04!2sNairobi%20City%20County!5e0!3m2!1sen!2ske!4v1620000000000"
                        width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade" title="NexaCore Location"></iframe>
                </div>

                {{-- Quick action --}}
                <a href="{{ route('quote') }}" class="btn-primary w-full justify-center">
                    Get a Free Quote Instead
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
