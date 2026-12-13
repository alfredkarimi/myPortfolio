<?php

namespace App\Http\Controllers\Admin;

use App\Models\Testimonial;

class TestimonialController extends ResourceController
{
    protected string $modelClass = Testimonial::class;

    protected string $routeName = 'admin.testimonials';

    protected string $title = 'Testimonials';

    protected string $singular = 'Testimonial';

    protected array $searchable = ['client_name', 'company'];

    protected string $orderColumn = 'sort_order';

    protected string $orderDirection = 'asc';

    protected function columns(): array
    {
        return [
            ['name' => 'client_name', 'label' => 'Client'],
            ['name' => 'company', 'label' => 'Company', 'type' => 'text'],
            ['name' => 'rating', 'label' => 'Rating', 'type' => 'text'],
            ['name' => 'is_published', 'label' => 'Published', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'client_name', 'label' => 'Client name', 'type' => 'text', 'rules' => ['required', 'string', 'max:120'], 'col' => 6],
            ['name' => 'client_position', 'label' => 'Client position', 'type' => 'text', 'col' => 6],
            ['name' => 'company', 'label' => 'Company', 'type' => 'text', 'col' => 6],
            ['name' => 'rating', 'label' => 'Rating (1-5)', 'type' => 'number', 'rules' => ['required', 'integer', 'min:1', 'max:5'], 'col' => 3],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'col' => 3],
            ['name' => 'quote', 'label' => 'Testimonial', 'type' => 'textarea', 'rules' => ['required', 'string'], 'col' => 12, 'rows' => 4],
            ['name' => 'avatar', 'label' => 'Avatar', 'type' => 'file', 'rules' => ['nullable', 'image', 'max:2048'], 'col' => 6],
            ['name' => 'is_published', 'label' => 'Published', 'type' => 'checkbox', 'col' => 6],
        ];
    }
}
