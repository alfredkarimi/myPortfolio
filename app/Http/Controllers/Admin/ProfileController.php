<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('admin.profile.edit', [
            'profile' => Profile::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $profile = Profile::current();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'about' => ['nullable', 'string', 'max:4000'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'location' => ['nullable', 'string', 'max:120'],
            'availability' => ['nullable', 'string', 'max:120'],
            'years_experience' => ['required', 'integer', 'min:0', 'max:80'],
            'avatar_path' => ['nullable', 'image', 'max:4096'],
            'resume_path' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:8192'],
        ]);

        if ($request->hasFile('avatar_path')) {
            if ($profile->avatar_path && ! str_starts_with($profile->avatar_path, 'images/')) {
                Storage::disk('public')->delete($profile->avatar_path);
            }
            $data['avatar_path'] = $request->file('avatar_path')->store('uploads/profile', 'public');
        } else {
            unset($data['avatar_path']);
        }

        if ($request->hasFile('resume_path')) {
            if ($profile->resume_path && ! str_starts_with($profile->resume_path, 'images/')) {
                Storage::disk('public')->delete($profile->resume_path);
            }

            $data['resume_path'] = $request->file('resume_path')->store('uploads/profile', 'public');
        } else {
            unset($data['resume_path']);
        }

        $profile->fill($data)->save();
        Profile::flush();

        return back()->with('status', 'Profile updated successfully.');
    }
}
