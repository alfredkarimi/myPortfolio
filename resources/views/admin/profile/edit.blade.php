@extends('layouts.admin')

@section('title', 'Profile')
@section('heading', 'Profile')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <div>
        <p class="eyebrow">Identity</p>
        <p class="mt-2 font-display text-xl font-bold tracking-tight">Public profile</p>
        <p class="mt-1 text-sm text-[var(--muted)]">This information appears across the hero, about section, résumé and footer.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-error">
            <x-icon name="close" class="mt-0.5 h-4 w-4 flex-shrink-0" />
            <div>
                <p class="font-semibold">Please fix the following:</p>
                <ul class="mt-1 list-disc pl-4 text-xs">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="admin-card p-6 sm:p-8">
        @csrf
        @method('PUT')

        <div class="flex flex-wrap items-center gap-5 border-b border-[var(--line)] pb-6">
            <img src="{{ $profile->avatar() }}" alt="{{ $profile->name }}" class="h-20 w-20 rounded-2xl object-cover ring-1 ring-[var(--line-strong)]">
            <div class="flex-1">
                <label for="avatar_path" class="field-label">Profile photograph</label>
                <input id="avatar_path" name="avatar_path" type="file" accept="image/*" class="input !py-2.5 text-xs">
                <p class="mt-1.5 text-[0.7rem] text-[var(--muted)]">JPG, PNG or WebP up to 4MB. Recommended square crop.</p>
                @error('avatar_path')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="field-label">Full name</label>
                <input id="name" name="name" type="text" value="{{ old('name', $profile->name) }}" class="input" required>
                @error('name')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="title" class="field-label">Professional title</label>
                <input id="title" name="title" type="text" value="{{ old('title', $profile->title) }}" class="input" required>
                @error('title')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label for="tagline" class="field-label">Tagline</label>
                <input id="tagline" name="tagline" type="text" value="{{ old('tagline', $profile->tagline) }}" class="input">
                @error('tagline')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label for="bio" class="field-label">Short bio (hero)</label>
                <textarea id="bio" name="bio" rows="3" class="textarea">{{ old('bio', $profile->bio) }}</textarea>
                @error('bio')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label for="about" class="field-label">About (long form)</label>
                <textarea id="about" name="about" rows="6" class="textarea">{{ old('about', $profile->about) }}</textarea>
                @error('about')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="email" class="field-label">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $profile->email) }}" class="input" required>
                @error('email')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="phone" class="field-label">Phone</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $profile->phone) }}" class="input">
                @error('phone')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="location" class="field-label">Location</label>
                <input id="location" name="location" type="text" value="{{ old('location', $profile->location) }}" class="input">
                @error('location')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="availability" class="field-label">Availability</label>
                <input id="availability" name="availability" type="text" value="{{ old('availability', $profile->availability) }}" class="input">
                @error('availability')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="years_experience" class="field-label">Years of experience</label>
                <input id="years_experience" name="years_experience" type="number" min="0" max="80" value="{{ old('years_experience', $profile->years_experience) }}" class="input">
                @error('years_experience')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="resume_path" class="field-label">Résumé file (PDF)</label>
                <input id="resume_path" name="resume_path" type="file" accept=".pdf,.doc,.docx" class="input !py-2.5 text-xs">
                @if($profile->resume())
                    <a href="{{ $profile->resume() }}" target="_blank" class="link-arrow mt-2 text-[0.68rem]">View current résumé <x-icon name="arrow-up-right" class="h-3 w-3" /></a>
                @endif
                @error('resume_path')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mt-8 flex justify-end border-t border-[var(--line)] pt-6">
            <button type="submit" class="btn btn-primary">Save profile <x-icon name="check" class="h-4 w-4" /></button>
        </div>
    </form>
</div>
@endsection
