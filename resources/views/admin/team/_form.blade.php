@php
    $experience     = old('experience', $team->experience ?: []);
    $education      = old('education', $team->education ?: []);
    $certifications = old('certifications', $team->certifications ?: []);
    $skills         = old('skills', implode(', ', $team->skills ?? []));
@endphp

@if($errors->any())
<div class="rounded-lg bg-red-50 border border-red-400 text-red-800 text-sm p-4">
    Please fix the highlighted fields: {{ $errors->first() }}
</div>
@endif

{{-- Basics --}}
<div class="card space-y-4">
    <h3 class="font-semibold text-dark">Basic details</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="label">Full Name</label>
            <input type="text" name="name" value="{{ old('name', $team->name) }}" required class="input @error('name') border-red-500 @enderror">
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label">Role / Position</label>
            <input type="text" name="role" value="{{ old('role', $team->role) }}" required class="input @error('role') border-red-500 @enderror" placeholder="e.g. Lead Developer">
            @error('role') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label">Location</label>
            <input type="text" name="location" value="{{ old('location', $team->location) }}" class="input" placeholder="e.g. Nairobi, Kenya">
        </div>
        <div>
            <label class="label">Profile link</label>
            <input type="text" name="slug" value="{{ old('slug', $team->slug) }}" class="input @error('slug') border-red-500 @enderror" placeholder="Made from the name if left empty">
            @error('slug') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            <p class="text-xs text-muted mt-1">{{ url('/team') }}/<strong>{{ old('slug', $team->slug) ?: 'full-name' }}</strong></p>
        </div>
    </div>
    <div>
        <label class="label">Short bio <span class="text-muted font-normal">(shown on the About page card)</span></label>
        <textarea name="bio" rows="3" maxlength="500" class="input resize-none @error('bio') border-red-500 @enderror">{{ old('bio', $team->bio) }}</textarea>
        @error('bio') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="label">Full profile <span class="text-muted font-normal">(the "About" section on their page; blank lines start new paragraphs)</span></label>
        <textarea name="about" rows="8" class="input @error('about') border-red-500 @enderror">{{ old('about', $team->about) }}</textarea>
        @error('about') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="label">Skills <span class="text-muted font-normal">(separate with commas)</span></label>
        <input type="text" name="skills" value="{{ $skills }}" class="input" placeholder="e.g. Laravel, React, Project Management, AWS">
    </div>
</div>

{{-- Experience --}}
<div class="card space-y-4" x-data="{ rows: {{ \Illuminate\Support\Js::from(array_values($experience)) }} }">
    <div class="flex items-center justify-between">
        <h3 class="font-semibold text-dark">Work experience</h3>
        <button type="button" class="btn-secondary" @click="rows.push({title:'',company:'',period:'',description:''})">+ Add job</button>
    </div>
    <p class="text-sm text-muted" x-show="rows.length === 0">No jobs added yet. Put the most recent first.</p>
    <template x-for="(row, i) in rows" :key="i">
        <div class="rounded-lg border border-slate-200 p-4 space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <input type="text" class="input" placeholder="Job title" :name="`experience[${i}][title]`" x-model="row.title">
                <input type="text" class="input" placeholder="Company" :name="`experience[${i}][company]`" x-model="row.company">
            </div>
            <input type="text" class="input" placeholder="Period, e.g. Jan 2022 to Present" :name="`experience[${i}][period]`" x-model="row.period">
            <textarea rows="3" class="input" placeholder="What they did and achieved" :name="`experience[${i}][description]`" x-model="row.description"></textarea>
            <button type="button" class="text-xs text-red-500 hover:text-red-700" @click="rows.splice(i, 1)">Remove this job</button>
        </div>
    </template>
</div>

{{-- Education --}}
<div class="card space-y-4" x-data="{ rows: {{ \Illuminate\Support\Js::from(array_values($education)) }} }">
    <div class="flex items-center justify-between">
        <h3 class="font-semibold text-dark">Education</h3>
        <button type="button" class="btn-secondary" @click="rows.push({qualification:'',institution:'',period:''})">+ Add education</button>
    </div>
    <p class="text-sm text-muted" x-show="rows.length === 0">No education added yet.</p>
    <template x-for="(row, i) in rows" :key="i">
        <div class="rounded-lg border border-slate-200 p-4 space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <input type="text" class="input" placeholder="Qualification, e.g. BSc Computer Science" :name="`education[${i}][qualification]`" x-model="row.qualification">
                <input type="text" class="input" placeholder="Institution" :name="`education[${i}][institution]`" x-model="row.institution">
            </div>
            <input type="text" class="input" placeholder="Period, e.g. 2016 to 2020" :name="`education[${i}][period]`" x-model="row.period">
            <button type="button" class="text-xs text-red-500 hover:text-red-700" @click="rows.splice(i, 1)">Remove</button>
        </div>
    </template>
</div>

{{-- Certifications --}}
<div class="card space-y-4" x-data="{ rows: {{ \Illuminate\Support\Js::from(array_values($certifications)) }} }">
    <div class="flex items-center justify-between">
        <h3 class="font-semibold text-dark">Certifications</h3>
        <button type="button" class="btn-secondary" @click="rows.push({name:'',issuer:'',year:''})">+ Add certification</button>
    </div>
    <p class="text-sm text-muted" x-show="rows.length === 0">No certifications added yet.</p>
    <template x-for="(row, i) in rows" :key="i">
        <div class="rounded-lg border border-slate-200 p-4 space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <input type="text" class="input" placeholder="Certificate name" :name="`certifications[${i}][name]`" x-model="row.name">
                <input type="text" class="input" placeholder="Issued by" :name="`certifications[${i}][issuer]`" x-model="row.issuer">
                <input type="text" class="input" placeholder="Year" :name="`certifications[${i}][year]`" x-model="row.year">
            </div>
            <button type="button" class="text-xs text-red-500 hover:text-red-700" @click="rows.splice(i, 1)">Remove</button>
        </div>
    </template>
</div>

{{-- Contact & links --}}
<div class="card space-y-4">
    <h3 class="font-semibold text-dark">Contact &amp; links <span class="text-muted font-normal text-sm">(optional, shown publicly)</span></h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="label">Email</label>
            <input type="email" name="email" value="{{ old('email', $team->email) }}" class="input @error('email') border-red-500 @enderror">
            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $team->phone) }}" class="input">
        </div>
        <div>
            <label class="label">Website</label>
            <input type="url" name="website" value="{{ old('website', $team->website) }}" class="input @error('website') border-red-500 @enderror" placeholder="https://">
            @error('website') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label">LinkedIn URL</label>
            <input type="url" name="linkedin" value="{{ old('linkedin', $team->social_links['linkedin'] ?? '') }}" class="input @error('linkedin') border-red-500 @enderror">
        </div>
        <div>
            <label class="label">X / Twitter URL</label>
            <input type="url" name="twitter" value="{{ old('twitter', $team->social_links['twitter'] ?? '') }}" class="input @error('twitter') border-red-500 @enderror">
        </div>
        <div>
            <label class="label">GitHub URL</label>
            <input type="url" name="github" value="{{ old('github', $team->social_links['github'] ?? '') }}" class="input @error('github') border-red-500 @enderror">
        </div>
    </div>
</div>

{{-- Files --}}
<div class="card space-y-4">
    <h3 class="font-semibold text-dark">Photo &amp; CV</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            @if($team->photo)
            <img src="{{ $team->photo_url }}" alt="" class="w-20 h-20 rounded-full object-cover mb-3">
            @endif
            <label class="label">{{ $team->photo ? 'Replace photo' : 'Photo' }}</label>
            <input type="file" name="photo" accept="image/*" class="input @error('photo') border-red-500 @enderror">
            @error('photo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            @if($team->cv_file)
            <p class="text-sm mb-3"><a href="{{ $team->cv_url }}" target="_blank" class="text-primary hover:underline">View current CV (PDF)</a></p>
            <label class="flex items-center gap-2 text-sm text-muted mb-3"><input type="checkbox" name="remove_cv" value="1"> Remove current CV</label>
            @endif
            <label class="label">{{ $team->cv_file ? 'Replace CV' : 'Downloadable CV' }} <span class="text-muted font-normal">(PDF, max 10 MB)</span></label>
            <input type="file" name="cv_file" accept="application/pdf" class="input @error('cv_file') border-red-500 @enderror">
            @error('cv_file') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
    </div>
</div>
