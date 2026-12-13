<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $activeCategory = $request->string('category')->toString();

        $projects = Project::query()
            ->published()
            ->with('category')
            ->when($activeCategory, fn ($query) => $query->whereHas('category', fn ($q) => $q->where('slug', $activeCategory)))
            ->orderBy('sort_order')
            ->paginate(9)
            ->withQueryString();

        return view('pages.projects.index', compact('projects', 'categories', 'activeCategory'));
    }

    public function show(Project $project): View
    {
        abort_unless($project->is_published, 404);

        $project->load(['category', 'images']);

        $related = Project::query()
            ->published()
            ->whereKeyNot($project->id)
            ->when($project->category_id, fn ($q) => $q->where('category_id', $project->category_id))
            ->take(3)
            ->get();

        if ($related->count() < 3) {
            $related = $related->merge(
                Project::query()->published()->whereKeyNot($project->id)->take(3)->get()
            )->unique('id')->take(3);
        }

        return view('pages.projects.show', compact('project', 'related'));
    }
}
