<?php

namespace App\Http\Controllers\Admin;

use App\Models\Service;

class ServiceController extends ResourceController
{
    protected string $modelClass = Service::class;

    protected string $routeName = 'admin.services';

    protected string $title = 'Services';

    protected string $singular = 'Service';

    protected array $searchable = ['title', 'description'];

    protected string $orderColumn = 'sort_order';

    protected string $orderDirection = 'asc';

    protected function columns(): array
    {
        return [
            ['name' => 'title', 'label' => 'Service'],
            ['name' => 'starting_price', 'label' => 'Starting price', 'type' => 'text'],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
            ['name' => 'sort_order', 'label' => 'Order', 'type' => 'text'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Service title', 'type' => 'text', 'rules' => ['required', 'string', 'max:120'], 'col' => 8],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'col' => 4],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'help' => 'Leave empty to generate automatically.', 'col' => 6],
            ['name' => 'icon', 'label' => 'Icon key', 'type' => 'text', 'help' => 'e.g. code, api, cart, layout, shield, gauge.', 'col' => 6],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rules' => ['required', 'string'], 'col' => 12, 'rows' => 4],
            ['name' => 'features', 'label' => 'Features', 'type' => 'textarea', 'help' => 'One feature per line.', 'col' => 12, 'rows' => 5],
            ['name' => 'starting_price', 'label' => 'Starting price', 'type' => 'text', 'col' => 4],
            ['name' => 'cta_label', 'label' => 'CTA label', 'type' => 'text', 'col' => 4],
            ['name' => 'cta_url', 'label' => 'CTA URL', 'type' => 'text', 'col' => 4],
            ['name' => 'is_active', 'label' => 'Visible on site', 'type' => 'checkbox', 'col' => 12],
        ];
    }
}
