<?php

namespace App\Http\Controllers\Admin;

use App\Models\Experience;

class ExperienceController extends ResourceController
{
    protected string $modelClass = Experience::class;

    protected string $routeName = 'admin.experiences';

    protected string $title = 'Experience';

    protected string $singular = 'Experience entry';

    protected array $searchable = ['title', 'company'];

    protected string $orderColumn = 'sort_order';

    protected string $orderDirection = 'asc';

    protected function columns(): array
    {
        return [
            ['name' => 'title', 'label' => 'Role'],
            ['name' => 'company', 'label' => 'Company', 'type' => 'text'],
            ['name' => 'start_date', 'label' => 'Start', 'type' => 'date'],
            ['name' => 'is_current', 'label' => 'Current', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Job title', 'type' => 'text', 'rules' => ['required', 'string', 'max:120'], 'col' => 8],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'col' => 4],
            ['name' => 'company', 'label' => 'Company', 'type' => 'text', 'rules' => ['required', 'string', 'max:120'], 'col' => 6],
            ['name' => 'location', 'label' => 'Location', 'type' => 'text', 'col' => 6],
            ['name' => 'start_date', 'label' => 'Start date', 'type' => 'date', 'rules' => ['required', 'date'], 'col' => 4],
            ['name' => 'end_date', 'label' => 'End date', 'type' => 'date', 'col' => 4],
            ['name' => 'is_current', 'label' => 'Current position', 'type' => 'checkbox', 'col' => 4],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'col' => 12, 'rows' => 4],
            ['name' => 'technologies', 'label' => 'Technologies', 'type' => 'text', 'help' => 'Comma separated.', 'col' => 12],
        ];
    }
}
