<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Post;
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
            'featuredProjects' => Project::query()->published()->with('category')->orderBy('sort_order')->take(6)->get(),
            'categories' => Category::query()->orderBy('name')->get(),
            'skills' => Skill::query()->active()->get()->groupBy('category'),
            'services' => Service::query()->active()->get(),
            'experiences' => Experience::query()->orderBy('sort_order')->get(),
            'educations' => Education::query()->orderBy('sort_order')->get(),
            'certifications' => Certification::query()->orderBy('sort_order')->get(),
            'testimonials' => Testimonial::query()->published()->get(),
            'posts' => Post::query()->published()->with(['category', 'author', 'tags'])->take(3)->get(),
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
