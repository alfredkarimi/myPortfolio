<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => Setting::query()->pluck('value', 'key')->all(),
            'groups' => [
                'Identity' => [
                    'owner_name' => ['label' => 'Full name', 'type' => 'text'],
                    'owner_email' => ['label' => 'Contact email', 'type' => 'email'],
                    'owner_phone' => ['label' => 'Phone', 'type' => 'text'],
                    'location' => ['label' => 'Location', 'type' => 'text'],
                    'availability' => ['label' => 'Availability badge', 'type' => 'text'],
                ],
                'Hero & CTA' => [
                    'hero_badge' => ['label' => 'Hero badge', 'type' => 'text'],
                    'hero_heading' => ['label' => 'Hero heading', 'type' => 'textarea'],
                    'cta_heading' => ['label' => 'CTA heading', 'type' => 'text'],
                    'cta_text' => ['label' => 'CTA text', 'type' => 'textarea'],
                ],
                'Footer & SEO' => [
                    'footer_text' => ['label' => 'Footer description', 'type' => 'textarea'],
                    'seo_description' => ['label' => 'Default meta description', 'type' => 'textarea'],
                    'seo_keywords' => ['label' => 'Default keywords', 'type' => 'text'],
                ],
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $keys = [
            'owner_name', 'owner_email', 'owner_phone', 'location', 'availability',
            'hero_badge', 'hero_heading', 'cta_heading', 'cta_text',
            'footer_text', 'seo_description', 'seo_keywords',
        ];

        $data = $request->validate([
            'owner_name' => ['required', 'string', 'max:120'],
            'owner_email' => ['required', 'email', 'max:180'],
            'owner_phone' => ['nullable', 'string', 'max:40'],
            'location' => ['nullable', 'string', 'max:120'],
            'availability' => ['nullable', 'string', 'max:120'],
            'hero_badge' => ['nullable', 'string', 'max:120'],
            'hero_heading' => ['nullable', 'string', 'max:255'],
            'cta_heading' => ['nullable', 'string', 'max:255'],
            'cta_text' => ['nullable', 'string', 'max:500'],
            'footer_text' => ['nullable', 'string', 'max:500'],
            'seo_description' => ['nullable', 'string', 'max:300'],
            'seo_keywords' => ['nullable', 'string', 'max:300'],
        ]);

        foreach ($keys as $key) {
            Setting::set($key, $data[$key] ?? null);
        }

        return back()->with('status', 'Site settings updated.');
    }
}
