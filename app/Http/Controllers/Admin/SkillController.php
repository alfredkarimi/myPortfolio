<?php

namespace App\Http\Controllers\Admin;

use App\Models\Skill;

class SkillController extends ResourceController
{
    protected string $modelClass = Skill::class;

    protected string $routeName = 'admin.skills';

    protected string $title = 'Skills';

    protected string $singular = 'Skill';

    protected array $searchable = ['name', 'category'];

    protected string $orderColumn = 'sort_order';

    protected string $orderDirection = 'asc';

    protected function columns(): array
    {
        return [
            ['name' => 'name', 'label' => 'Skill'],
            ['name' => 'category', 'label' => 'Category', 'type' => 'text'],
            ['name' => 'proficiency', 'label' => 'Proficiency', 'type' => 'text'],
            ['name' => 'years_experience', 'label' => 'Years', 'type' => 'text'],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Skill name', 'type' => 'text', 'rules' => ['required', 'string', 'max:80'], 'col' => 8],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'col' => 4],
            ['name' => 'category', 'label' => 'Category', 'type' => 'select', 'options' => [
                'Backend' => 'Backend',
                'Frontend' => 'Frontend',
                'DevOps & Tools' => 'DevOps & Tools',
                'Design' => 'Design',
            ], 'col' => 6],
            ['name' => 'icon', 'label' => 'Icon key', 'type' => 'text', 'help' => 'e.g. laravel, php, api, database, cloud.', 'col' => 6],
            ['name' => 'proficiency', 'label' => 'Proficiency (%)', 'type' => 'number', 'rules' => ['required', 'integer', 'min:0', 'max:100'], 'col' => 6],
            ['name' => 'years_experience', 'label' => 'Years of experience', 'type' => 'number', 'col' => 6],
            ['name' => 'is_active', 'label' => 'Visible on site', 'type' => 'checkbox', 'col' => 12],
        ];
    }
}
