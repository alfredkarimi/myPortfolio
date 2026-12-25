<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends ResourceController
{
    protected string $modelClass = Project::class;

    protected string $routeName = 'admin.projects';

    protected string $title = 'Projects';

    protected string $singular = 'Project';

    protected array $searchable = ['title', 'client'];

    protected array $with = ['category'];

    protected string $orderColumn = 'sort_order';

    protected string $orderDirection = 'asc';

    protected function columns(): array
    {
        return [
            ['name' => 'image', 'label' => 'Cover', 'type' => 'image'],
            ['name' => 'title', 'label' => 'Project'],
            ['name' => 'category.name', 'label' => 'Category', 'type' => 'text'],
            ['name' => 'is_featured', 'label' => 'Featured', 'type' => 'boolean'],
            ['name' => 'is_published', 'label' => 'Published', 'type' => 'boolean'],
            ['name' => 'sort_order', 'label' => 'Order', 'type' => 'text'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Project title', 'type' => 'text', 'rules' => ['required', 'string', 'max:180'], 'col' => 8],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'col' => 4],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'help' => 'Leave empty to generate automatically.', 'col' => 6],
            ['name' => 'category_id', 'label' => 'Category', 'type' => 'select', 'options' => Category::query()->orderBy('name')->pluck('name', 'id')->all(), 'col' => 6],
            ['name' => 'short_description', 'label' => 'Short description', 'type' => 'textarea', 'rules' => ['required', 'string', 'max:255'], 'col' => 12],
            ['name' => 'description', 'label' => 'Full description', 'type' => 'textarea', 'col' => 12, 'rows' => 6],
            ['name' => 'problem', 'label' => 'The problem', 'type' => 'textarea', 'col' => 6, 'rows' => 4],
            ['name' => 'solution', 'label' => 'The solution', 'type' => 'textarea', 'col' => 6, 'rows' => 4],
            ['name' => 'features', 'label' => 'Key features', 'type' => 'textarea', 'help' => 'One feature per line.', 'col' => 12, 'rows' => 5],
            ['name' => 'technologies', 'label' => 'Technologies / languages used', 'type' => 'text', 'help' => 'Optional. Comma separated (add only when you want to show them).', 'col' => 12],
            ['name' => 'image', 'label' => 'Cover image', 'type' => 'file', 'rules' => ['nullable', 'image', 'max:4096'], 'col' => 6],
            ['name' => 'gallery', 'label' => 'Add gallery images', 'type' => 'files', 'rules' => ['nullable', 'array'], 'col' => 6],
            ['name' => 'client', 'label' => 'Client', 'type' => 'text', 'col' => 6],
            ['name' => 'completed_at', 'label' => 'Completed', 'type' => 'date', 'col' => 6],
            ['name' => 'live_url', 'label' => 'Live URL', 'type' => 'url', 'col' => 6],
            ['name' => 'github_url', 'label' => 'Repository URL', 'type' => 'url', 'col' => 6],
            ['name' => 'is_featured', 'label' => 'Feature on homepage', 'type' => 'checkbox', 'col' => 6],
            ['name' => 'is_published', 'label' => 'Published', 'type' => 'checkbox', 'col' => 6],
        ];
    }

    protected function rules(?Model $record = null): array
    {
        return parent::rules($record) + [
            'gallery.*' => ['image', 'max:4096'],
        ];
    }

    protected function afterSave(Model $record, Request $request, array $data): void
    {
        $remove = collect($request->input('remove_gallery', []))
            ->map(fn ($id) => (int) $id)
            ->filter();

        if ($remove->isNotEmpty()) {
            foreach ($record->images()->whereKey($remove->all())->get() as $image) {
                Storage::disk('public')->delete($image->path);
                $image->delete();
            }
        }

        if ($request->hasFile('gallery')) {
            $order = (int) $record->images()->max('sort_order');

            foreach ($request->file('gallery') as $file) {
                if (! $file->isValid()) {
                    continue;
                }

                $record->images()->create([
                    'path' => $file->store($this->uploadDirectory().'/gallery', 'public'),
                    'sort_order' => ++$order,
                ]);
            }
        }
    }
}
