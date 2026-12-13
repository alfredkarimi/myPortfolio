@extends('layouts.admin')

@section('title', 'Site settings')
@section('heading', 'Site settings')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <div>
        <p class="eyebrow">Configuration</p>
        <p class="mt-2 font-display text-xl font-bold tracking-tight">Global site settings</p>
        <p class="mt-1 text-sm text-[var(--muted)]">These values power the hero, call-to-action, footer and SEO defaults.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-error">
            <x-icon name="close" class="mt-0.5 h-4 w-4 flex-shrink-0" />
            <span>Please check the fields below.</span>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        @foreach($groups as $group => $fields)
            <div class="admin-card p-6 sm:p-8">
                <h2 class="font-display text-sm font-bold">{{ $group }}</h2>
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    @foreach($fields as $key => $field)
                        <div class="{{ $field['type'] === 'textarea' ? 'sm:col-span-2' : '' }}">
                            <label for="{{ $key }}" class="field-label">{{ $field['label'] }}</label>
                            @if($field['type'] === 'textarea')
                                <textarea id="{{ $key }}" name="{{ $key }}" rows="3" class="textarea">{{ old($key, $settings[$key] ?? '') }}</textarea>
                            @else
                                <input id="{{ $key }}" name="{{ $key }}" type="{{ $field['type'] }}" value="{{ old($key, $settings[$key] ?? '') }}" class="input">
                            @endif
                            @error($key)<p class="field-error">{{ $message }}</p>@enderror
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="flex justify-end">
            <button type="submit" class="btn btn-primary">Save settings <x-icon name="check" class="h-4 w-4" /></button>
        </div>
    </form>
</div>
@endsection
