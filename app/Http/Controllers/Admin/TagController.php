<?php

namespace App\Http\Controllers\Admin;

use App\Models\Tag;

class TagController extends ResourceController
{
    protected string $modelClass = Tag::class;

    protected string $routeName = 'admin.tags';

    protected string $title = 'Tags';

    protected string $singular = 'Tag';

    protected array $searchable = ['name'];

    protected string $orderColumn = 'name';

    protected string $orderDirection = 'asc';

    protected function columns(): array
    {
        return [
            ['name' => 'name', 'label' => 'Tag'],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Tag name', 'type' => 'text', 'rules' => ['required', 'string', 'max:60'], 'col' => 8],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'help' => 'Leave empty to generate automatically.', 'col' => 4],
        ];
    }
}
