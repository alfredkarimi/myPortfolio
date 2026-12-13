<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends ResourceController
{
    protected string $modelClass = Post::class;

    protected string $routeName = 'admin.posts';

    protected string $title = 'Blog Posts';

    protected string $singular = 'Post';

    protected array $searchable = ['title', 'excerpt'];

    protected array $with = ['category'];

    protected string $orderColumn = 'created_at';

    protected function columns(): array
    {
        return [
            ['name' => 'image', 'label' => 'Cover', 'type' => 'image'],
            ['name' => 'title', 'label' => 'Title'],
            ['name' => 'category.name', 'label' => 'Category', 'type' => 'text'],
            ['name' => 'is_published', 'label' => 'Published', 'type' => 'boolean'],
            ['name' => 'published_at', 'label' => 'Date', 'type' => 'date'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Post title', 'type' => 'text', 'rules' => ['required', 'string', 'max:180'], 'col' => 8],
            ['name' => 'reading_time', 'label' => 'Reading time (min)', 'type' => 'number', 'col' => 4],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'help' => 'Leave empty to generate automatically.', 'col' => 6],
            ['name' => 'post_category_id', 'label' => 'Category', 'type' => 'select', 'options' => PostCategory::query()->orderBy('name')->pluck('name', 'id')->all(), 'col' => 6],
            ['name' => 'excerpt', 'label' => 'Excerpt', 'type' => 'textarea', 'col' => 12, 'rows' => 3],
            ['name' => 'content', 'label' => 'Content (HTML supported)', 'type' => 'textarea', 'rules' => ['required', 'string'], 'col' => 12, 'rows' => 14],
            ['name' => 'image', 'label' => 'Cover image', 'type' => 'file', 'rules' => ['nullable', 'image', 'max:4096'], 'col' => 6],
            ['name' => 'tags', 'label' => 'Tags', 'type' => 'tags', 'help' => 'Comma separated, e.g. Laravel, APIs, Testing.', 'col' => 6],
            ['name' => 'published_at', 'label' => 'Publish date', 'type' => 'datetime-local', 'col' => 6],
            ['name' => 'is_published', 'label' => 'Published', 'type' => 'checkbox', 'col' => 3],
            ['name' => 'seo_title', 'label' => 'SEO title', 'type' => 'text', 'col' => 6],
            ['name' => 'seo_description', 'label' => 'SEO description', 'type' => 'textarea', 'col' => 6, 'rows' => 3],
            ['name' => 'seo_keywords', 'label' => 'SEO keywords', 'type' => 'text', 'col' => 12],
        ];
    }

    protected function transformData(array $data, Request $request, ?Model $record = null): array
    {
        $data['user_id'] = $request->user()->id;

        if (! empty($data['is_published']) && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        return $data;
    }

    protected function afterSave(Model $record, Request $request, array $data): void
    {
        $names = collect(explode(',', (string) $request->input('tags')))
            ->map(fn ($tag) => trim($tag))
            ->filter()
            ->unique()
            ->values();

        $ids = $names->map(function (string $name) {
            return Tag::query()->firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name],
            )->id;
        });

        $record->tags()->sync($ids);
    }
}
