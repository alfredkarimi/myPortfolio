<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Tag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $category = $request->string('category')->toString();
        $tag = $request->string('tag')->toString();

        $posts = Post::query()
            ->published()
            ->with(['category', 'author', 'tags'])
            ->when($search, fn ($q) => $q->where(fn ($query) => $query
                ->where('title', 'like', "%{$search}%")
                ->orWhere('excerpt', 'like', "%{$search}%")))
            ->when($category, fn ($q) => $q->whereHas('category', fn ($query) => $query->where('slug', $category)))
            ->when($tag, fn ($q) => $q->whereHas('tags', fn ($query) => $query->where('slug', $tag)))
            ->paginate(6)
            ->withQueryString();

        return view('pages.blog.index', [
            'posts' => $posts,
            'categories' => PostCategory::query()->orderBy('name')->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
            'search' => $search,
            'activeCategory' => $category,
            'activeTag' => $tag,
        ]);
    }

    public function show(Post $post): View
    {
        abort_unless($post->is_published, 404);

        abort_if($post->published_at?->isFuture(), 404);

        $post->load(['category', 'author', 'tags']);

        $related = Post::query()
            ->published()
            ->whereKeyNot($post->id)
            ->when($post->post_category_id, fn ($q) => $q->where('post_category_id', $post->post_category_id))
            ->take(2)
            ->get();

        $previous = Post::query()->published()->where('published_at', '<', $post->published_at)->latest('published_at')->first();
        $next = Post::query()->published()->where('published_at', '>', $post->published_at)->oldest('published_at')->first();

        return view('pages.blog.show', compact('post', 'related', 'previous', 'next'));
    }
}
