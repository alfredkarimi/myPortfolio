<?php

namespace App\Http\Controllers\Admin;

use App\Models\PostCategory;

class PostCategoryController extends ResourceController
{
    protected string $modelClass = PostCategory::class;

    protected string $routeName = 'admin.post-categories';

    protected string $title = 'Blog Categories';

    protected string $singular = 'Blog category';

    protected array $searchable = ['name'];

    protected string $orderColumn = 'name';

    protected string $orderDirection = 'asc';

    protected function columns(): array
    {
        return [
            ['name' => 'name', 'label' => 'Category'],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Category name', 'type' => 'text', 'rules' => ['required', 'string', 'max:80'], 'col' => 8],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'help' => 'Leave empty to generate automatically.', 'col' => 4],
        ];
    }
}
