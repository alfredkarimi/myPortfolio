@extends('layouts.admin')

@section('title', ($mode === 'create' ? 'Create' : 'Edit').' '.$meta['singular'])
@section('heading', ($mode === 'create' ? 'Create' : 'Edit').' '.$meta['singular'])

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route($meta['route'].'.index') }}" class="link-arrow"><x-icon name="arrow-left" class="h-3.5 w-3.5" /> Back to {{ $meta['title'] }}</a>
        @if($mode === 'edit')
            <span class="pill">ID #{{ $record->getKey() }}</span>
        @endif
    </div>

    @if($errors->any())
        <div class="alert alert-error" role="alert">
            <x-icon name="close" class="mt-0.5 h-4 w-4 flex-shrink-0" />
            <div>
                <p class="font-semibold">Please fix the following:</p>
                <ul class="mt-1 list-disc pl-4 text-xs">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ $mode === 'create' ? route($meta['route'].'.store') : route($meta['route'].'.update', $record) }}" enctype="multipart/form-data" class="admin-card p-6 sm:p-8">
        @csrf
        @if($mode === 'edit')
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 gap-5 md:grid-cols-12">
            @foreach($fields as $field)
                @php
                    $name = $field['name'];
                    $type = $field['type'];
                    $col = $field['col'] ?? 12;
                    $colClass = match ($col) {
                        4 => 'md:col-span-4',
                        6 => 'md:col-span-6',
                        8 => 'md:col-span-8',
                        3 => 'md:col-span-3',
                        default => 'md:col-span-12',
                    };
                    $value = old($name, $record->{$name} ?? null);
                    if ($type === 'date' && $value) {
                        $value = \Illuminate\Support\Carbon::parse($value)->format('Y-m-d');
                    }
                    if ($type === 'datetime-local' && $value) {
                        $value = \Illuminate\Support\Carbon::parse($value)->format('Y-m-d\TH:i');
                    }
                    if ($type === 'tags') {
                        $value = old($name, $record->exists && method_exists($record, 'tags') ? $record->tags->pluck('name')->implode(', ') : '');
                    }
                @endphp
                <div class="{{ $colClass }}">
                    @if($type === 'checkbox')
                        @php
                            $checked = old($name, $record->{$name} ?? false);
                        @endphp
                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-[var(--line)] bg-[var(--surface-muted)] px-4 py-3.5">
                            <input type="hidden" name="{{ $name }}" value="0">
                            <input type="checkbox" name="{{ $name }}" value="1" class="h-4 w-4 rounded border-[var(--line-strong)] text-[var(--primary)]" @checked($checked)>
                            <span class="text-sm font-medium">{{ $field['label'] }}</span>
                        </label>
                    @else
                        <label for="{{ $name }}" class="field-label">{{ $field['label'] }}@if(in_array('required', (array) ($field['rules'] ?? []))) <span class="text-rose-400">*</span>@endif</label>

                        @if($type === 'textarea')
                            <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $field['rows'] ?? 4 }}" class="textarea">{{ $value }}</textarea>
                        @elseif($type === 'select')
                            <select id="{{ $name }}" name="{{ $name }}" class="select">
                                <option value="">— Select —</option>
                                @foreach(($field['options'] ?? []) as $optionValue => $optionLabel)
                                    <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ $optionLabel }}</option>
                                @endforeach
                            </select>
                        @elseif($type === 'file')
                            <input id="{{ $name }}" name="{{ $name }}" type="file" class="input !py-2.5 text-xs" @if(in_array($name, ['image', 'avatar'])) accept="image/*" @endif>
                            @if($record->exists)
                                @php $existing = method_exists($record, 'imageUrl') ? $record->imageUrl($name) : null; @endphp
                                @if($existing)
                                    <a href="{{ $existing }}" target="_blank" class="link-arrow mt-2 text-[0.68rem]">View current file <x-icon name="arrow-up-right" class="h-3 w-3" /></a>
                                @endif
                            @endif
                        @elseif($type === 'files')
                            <input id="{{ $name }}" name="{{ $name }}[]" type="file" class="input !py-2.5 text-xs" multiple accept="image/*">
                            @if($record->exists && method_exists($record, 'images') && $record->images->isNotEmpty())
                                <div class="mt-3 flex flex-wrap gap-2">
                                    @foreach($record->images as $image)
                                        <label class="group relative cursor-pointer overflow-hidden rounded-lg border border-[var(--line)]">
                                            <img src="{{ $image->imageUrl('path') }}" alt="" class="h-16 w-24 object-cover transition group-hover:opacity-50">
                                            <span class="absolute inset-x-0 bottom-0 flex items-center justify-center gap-1 bg-black/60 py-1 text-[0.58rem] font-medium text-white opacity-0 transition group-hover:opacity-100">
                                                <input type="checkbox" name="remove_gallery[]" value="{{ $image->id }}" class="h-3 w-3 rounded"> Remove
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                                <p class="mt-1.5 text-[0.7rem] text-[var(--muted)]">Tick an image and save to remove it.</p>
                            @endif
                        @elseif($type === 'tags')
                            <input id="{{ $name }}" name="{{ $name }}" type="text" value="{{ $value }}" class="input" placeholder="Laravel, APIs, Testing">
                        @else
                            <input
                                id="{{ $name }}"
                                name="{{ $name }}"
                                type="{{ in_array($type, ['email', 'url', 'number', 'date', 'datetime-local']) ? $type : 'text' }}"
                                value="{{ $value }}"
                                class="input"
                                @if($type === 'number') step="1" @endif
                            >
                        @endif

                        @if(! empty($field['help']))
                            <p class="mt-1.5 text-[0.7rem] text-[var(--muted)]">{{ $field['help'] }}</p>
                        @endif
                        @error($name)
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    @endif
                </div>
            @endforeach
        </div>

        <div class="mt-8 flex flex-wrap items-center justify-between gap-3 border-t border-[var(--line)] pt-6">
            <a href="{{ route($meta['route'].'.index') }}" class="btn btn-secondary btn-sm">Cancel</a>
            <button type="submit" class="btn btn-primary">
                {{ $mode === 'create' ? 'Create' : 'Save changes' }} <x-icon name="check" class="h-4 w-4" />
            </button>
        </div>
    </form>
</div>
@endsection
