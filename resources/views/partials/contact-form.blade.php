@if(session('status'))
    <div class="alert alert-success mb-6" role="status">
        <x-icon name="check-circle" class="mt-0.5 h-4 w-4 flex-shrink-0" />
        <span>{{ session('status') }}</span>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-error mb-6" role="alert">
        <x-icon name="close" class="mt-0.5 h-4 w-4 flex-shrink-0" />
        <span>Please check the highlighted fields and try again.</span>
    </div>
@endif

<form method="POST" action="{{ route('contact.store') }}" class="space-y-5" novalidate>
    @csrf

    <div class="absolute -left-[9999px] h-px w-px overflow-hidden" aria-hidden="true">
        <label for="website">Website</label>
        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="name" class="field-label">Your name</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" class="input" placeholder="Jane Doe" autocomplete="name" required>
            @error('name') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="email" class="field-label">Email address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" class="input" placeholder="jane@company.com" autocomplete="email" required>
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="phone" class="field-label">Phone <span class="font-normal text-[var(--muted)]">(optional)</span></label>
            <input id="phone" name="phone" type="text" value="{{ old('phone') }}" class="input" placeholder="+254 700 000 000" autocomplete="tel">
            @error('phone') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="subject" class="field-label">Subject</label>
            <input id="subject" name="subject" type="text" value="{{ old('subject') }}" class="input" placeholder="A new platform, a redesign, a rescue…" required>
            @error('subject') <p class="field-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="message" class="field-label">Tell me about the project</label>
        <textarea id="message" name="message" class="textarea" placeholder="What are you building, what does success look like, and when would you like to start?" required>{{ old('message') }}</textarea>
        @error('message') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-col gap-3 pt-1 sm:flex-row sm:items-center sm:justify-between">
        <p class="form-note">Usually a reply within one business day. No spam, ever.</p>
        <button type="submit" class="btn btn-primary">
            Send message <x-icon name="arrow-right" class="h-4 w-4" />
        </button>
    </div>
</form>
