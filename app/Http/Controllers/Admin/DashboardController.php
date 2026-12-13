<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Experience;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            ['label' => 'Total projects', 'value' => Project::query()->count(), 'icon' => 'folder'],
            ['label' => 'Published projects', 'value' => Project::query()->published()->count(), 'icon' => 'check'],
            ['label' => 'Blog posts', 'value' => Post::query()->count(), 'icon' => 'pen'],
            ['label' => 'Unread messages', 'value' => ContactMessage::query()->unread()->count(), 'icon' => 'mail'],
            ['label' => 'Skills', 'value' => Skill::query()->count(), 'icon' => 'spark'],
            ['label' => 'Testimonials', 'value' => Testimonial::query()->count(), 'icon' => 'quote'],
            ['label' => 'Experience entries', 'value' => Experience::query()->count(), 'icon' => 'briefcase'],
            ['label' => 'Services', 'value' => Service::query()->count(), 'icon' => 'grid'],
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentMessages' => ContactMessage::query()->latest()->take(5)->get(),
            'recentProjects' => Project::query()->with('category')->latest()->take(5)->get(),
            'recentPosts' => Post::query()->with('category')->latest()->take(4)->get(),
        ]);
    }
}
