<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;

class CategoryController extends ResourceController
{
    protected string $modelClass = Category::class;

    protected string $routeName = 'admin.categories';

    protected string $title = 'Project Categories';

    protected string $singular = 'Category';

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
