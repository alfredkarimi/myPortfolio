<?php

namespace App\Http\Controllers\Admin;

use App\Models\SocialLink;

class SocialLinkController extends ResourceController
{
    protected string $modelClass = SocialLink::class;

    protected string $routeName = 'admin.social-links';

    protected string $title = 'Social Links';

    protected string $singular = 'Social link';

    protected array $searchable = ['name', 'url'];

    protected string $orderColumn = 'sort_order';

    protected string $orderDirection = 'asc';

    protected function columns(): array
    {
        return [
            ['name' => 'name', 'label' => 'Platform'],
            ['name' => 'url', 'label' => 'URL', 'type' => 'text'],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
            ['name' => 'sort_order', 'label' => 'Order', 'type' => 'text'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Platform name', 'type' => 'text', 'rules' => ['required', 'string', 'max:80'], 'col' => 8],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'col' => 4],
            ['name' => 'url', 'label' => 'URL', 'type' => 'text', 'rules' => ['required', 'string', 'max:255'], 'col' => 8],
            ['name' => 'icon', 'label' => 'Icon', 'type' => 'select', 'options' => [
                'github' => 'GitHub',
                'linkedin' => 'LinkedIn',
                'x' => 'X / Twitter',
                'instagram' => 'Instagram',
                'youtube' => 'YouTube',
                'mail' => 'Email',
                'link' => 'Generic link',
            ], 'col' => 4],
            ['name' => 'is_active', 'label' => 'Visible on site', 'type' => 'checkbox', 'col' => 12],
        ];
    }
}
