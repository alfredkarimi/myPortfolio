<?php

namespace App\Http\Controllers\Admin;

use App\Models\Education;

class EducationController extends ResourceController
{
    protected string $modelClass = Education::class;

    protected string $routeName = 'admin.educations';

    protected string $title = 'Education';

    protected string $singular = 'Education entry';

    protected array $searchable = ['institution', 'degree'];

    protected string $orderColumn = 'sort_order';

    protected string $orderDirection = 'asc';

    protected function columns(): array
    {
        return [
            ['name' => 'institution', 'label' => 'Institution'],
            ['name' => 'degree', 'label' => 'Qualification', 'type' => 'text'],
            ['name' => 'end_date', 'label' => 'Completed', 'type' => 'date'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'institution', 'label' => 'Institution', 'type' => 'text', 'rules' => ['required', 'string', 'max:140'], 'col' => 8],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'col' => 4],
            ['name' => 'degree', 'label' => 'Qualification', 'type' => 'select', 'options' => ['Diploma' => 'Diploma', 'Certificate' => 'Certificate', 'Degree' => 'Degree', 'Online Certification' => 'Online Certification'], 'rules' => ['required', 'string', 'max:140'], 'col' => 6],
            ['name' => 'field', 'label' => 'Field of study', 'type' => 'text', 'col' => 6],
            ['name' => 'start_date', 'label' => 'Start date', 'type' => 'date', 'col' => 6],
            ['name' => 'end_date', 'label' => 'End date', 'type' => 'date', 'col' => 6],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'col' => 12, 'rows' => 4],
        ];
    }
}
