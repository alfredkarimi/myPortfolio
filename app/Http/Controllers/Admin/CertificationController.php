<?php

namespace App\Http\Controllers\Admin;

use App\Models\Certification;

class CertificationController extends ResourceController
{
    protected string $modelClass = Certification::class;

    protected string $routeName = 'admin.certifications';

    protected string $title = 'Certifications';

    protected string $singular = 'Certification';

    protected array $searchable = ['name', 'issuer'];

    protected string $orderColumn = 'sort_order';

    protected string $orderDirection = 'asc';

    protected function columns(): array
    {
        return [
            ['name' => 'name', 'label' => 'Certification'],
            ['name' => 'issuer', 'label' => 'Issuer', 'type' => 'text'],
            ['name' => 'issued_at', 'label' => 'Issued', 'type' => 'date'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Certification name', 'type' => 'text', 'rules' => ['required', 'string', 'max:160'], 'col' => 8],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'col' => 4],
            ['name' => 'issuer', 'label' => 'Issuing organisation', 'type' => 'text', 'rules' => ['required', 'string', 'max:140'], 'col' => 6],
            ['name' => 'credential_id', 'label' => 'Credential ID', 'type' => 'text', 'col' => 6],
            ['name' => 'issued_at', 'label' => 'Issue date', 'type' => 'date', 'col' => 6],
            ['name' => 'expires_at', 'label' => 'Expiry date', 'type' => 'date', 'col' => 6],
            ['name' => 'credential_url', 'label' => 'Credential URL', 'type' => 'url', 'col' => 8],
            ['name' => 'image', 'label' => 'Certificate image', 'type' => 'file', 'rules' => ['nullable', 'image', 'max:4096'], 'col' => 4],
        ];
    }
}
