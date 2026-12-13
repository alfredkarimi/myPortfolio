@extends('layouts.public')

@section('title', $title.' — '.$profile->name)
@section('description', $intro)

@section('content')
<section class="section">
    <div class="container-wide">
        <div class="mx-auto max-w-3xl page-enter" data-reveal>
            <a href="{{ route('home') }}" class="link-arrow"><x-icon name="arrow-left" class="h-3.5 w-3.5" /> Back home</a>
            <h1 class="section-title mt-5">{{ $title }}</h1>
            <p class="section-lead">{{ $intro }}</p>

            <div class="prose-portfolio mt-8">
                @if($title === 'Privacy Policy')
                    <h2>Information collected</h2>
                    <p>This portfolio only collects information you choose to share through the contact form: your name, email address, optional phone number, subject and message. Basic technical details such as your IP address are recorded with the message to protect against spam.</p>
                    <h2>How information is used</h2>
                    <p>Your details are used solely to respond to your enquiry and, where relevant, to discuss a potential project. They are never sold or shared with third parties for marketing.</p>
                    <h2>Storage and retention</h2>
                    <p>Messages are stored securely in a private database. They are retained only as long as needed to manage the conversation and are deleted on request.</p>
                    <h2>Cookies and analytics</h2>
                    <p>This site stores a small theme preference in your browser’s local storage. No invasive tracking or advertising cookies are used.</p>
                    <h2>Your rights</h2>
                    <p>You may request access to, correction of, or deletion of your information at any time by emailing <a href="mailto:{{ $profile->email }}">{{ $profile->email }}</a>.</p>
                @else
                    <h2>Use of this website</h2>
                    <p>This website presents the professional portfolio and services of {{ $profile->name }}. By browsing it you agree to use it lawfully and respectfully.</p>
                    <h2>Intellectual property</h2>
                    <p>All content, design and code presented here remain the property of {{ $profile->name }} unless otherwise stated. Project work displayed may belong to respective clients and is shown with permission.</p>
                    <h2>Engagements</h2>
                    <p>Information on this site is for general guidance and does not form a binding offer. Project engagements are governed by separate written agreements.</p>
                    <h2>Limitation of liability</h2>
                    <p>While every effort is made to keep information accurate, the site is provided as-is without warranties. For questions, contact <a href="mailto:{{ $profile->email }}">{{ $profile->email }}</a>.</p>
                @endif

                <p class="mt-8 text-xs text-[var(--muted)]">Last updated {{ now()->format('F j, Y') }}.</p>
            </div>
        </div>
    </div>
</section>
@endsection
