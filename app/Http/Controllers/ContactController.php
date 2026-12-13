<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessageMail;
use App\Models\ContactMessage;
use App\Models\Profile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('pages.contact', [
            'profile' => Profile::current(),
        ]);
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $message = ContactMessage::query()->create([
            ...collect($data)->except('website')->all(),
            'ip_address' => $request->ip(),
        ]);

        $recipient = Profile::current()->email ?? config('mail.from.address');

        if ($recipient) {
            try {
                Mail::to($recipient)->send(new ContactMessageMail($message));
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return redirect()
            ->route('contact.show')
            ->with('status', 'Thank you — your message is on its way. I will reply within one business day.');
    }
}
