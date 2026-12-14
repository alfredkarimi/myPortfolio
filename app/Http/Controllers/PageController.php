<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $profile = Profile::current();

        $stats = [
            'projects' => Project::query()->published()->count(),
            'skills' => Skill::query()->active()->count(),
            'clients' => Testimonial::query()->published()->count(),
            'years' => $profile->years_experience,
        ];

        return view('pages.home', [
            'stats' => $stats,
            'profile' => $profile,
            'featuredProjects' => Experience::query()->orderBy('sort_order')->take(2)->get(),
            'services' => Service::query()->active()->take(3)->get(),
        ]);
    }

    public function about(): View
    {
        $profile = Profile::current();

        return view('pages.about', [
            'profile' => $profile,
            'services' => Service::query()->active()->get(),
            'testimonials' => Testimonial::query()->published()->get(),
            'stats' => [
                'projects' => Project::query()->published()->count(),
                'skills' => Skill::query()->active()->count(),
                'clients' => Testimonial::query()->published()->count(),
                'years' => $profile->years_experience,
            ],
        ]);
    }

    public function skills(): View
    {
        return view('pages.skills', [
            'profile' => Profile::current(),
            'skills' => Skill::query()->active()->get()->groupBy('category'),
        ]);
    }

    public function experience(): View
    {
        return view('pages.experience', [
            'profile' => Profile::current(),
            'experiences' => Experience::query()->orderBy('sort_order')->get(),
            'educations' => Education::query()->orderBy('sort_order')->get(),
            'certifications' => Certification::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function privacy(): View
    {
        return view('pages.legal', [
            'title' => 'Privacy Policy',
            'intro' => 'Your privacy matters. This page explains what information this portfolio collects and how it is handled.',
        ]);
    }

    public function terms(): View
    {
        return view('pages.legal', [
            'title' => 'Terms of Service',
            'intro' => 'These terms describe the acceptable use of this portfolio website and its content.',
        ]);
    }

    public function resume(): View
    {
        return view('pages.resume', [
            'profile' => Profile::current(),
            'experiences' => Experience::query()->orderBy('sort_order')->get(),
            'educations' => Education::query()->orderBy('sort_order')->get(),
            'certifications' => Certification::query()->orderBy('sort_order')->get(),
            'skills' => Skill::query()->active()->get()->groupBy('category'),
        ]);
    }
}
