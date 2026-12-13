<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

abstract class ResourceController extends Controller
{
    protected string $modelClass;

    protected string $routeName;

    protected string $title;

    protected string $singular;

    protected array $searchable = [];

    protected array $with = [];

    protected string $orderColumn = 'id';

    protected string $orderDirection = 'desc';

    protected int $perPage = 10;

    abstract protected function fields(): array;

    protected function columns(): array
    {
        return [];
    }

    protected function rules(?Model $record = null): array
    {
        $rules = [];

        foreach ($this->fields() as $field) {
            $name = $field['name'];

            if ($name === 'slug') {
                $rules[$name] = ['nullable', 'string', 'max:255', Rule::unique((new $this->modelClass)->getTable())->ignore($record?->getKey())];

                continue;
            }

            if (isset($field['rules'])) {
                $rules[$name] = $field['rules'];

                continue;
            }

            if (in_array($field['type'], ['file', 'files', 'tags'], true)) {
                continue;
            }

            $rules[$name] = match ($field['type']) {
                'checkbox' => ['boolean'],
                'number' => ['nullable', 'integer'],
                'date', 'datetime-local' => ['nullable', 'date'],
                'email' => ['nullable', 'email', 'max:255'],
                'url' => ['nullable', 'url', 'max:255'],
                'textarea' => ['nullable', 'string'],
                'select' => ['nullable', 'string', 'max:255'],
                default => ['nullable', 'string', 'max:255'],
            };
        }

        return $rules;
    }

    protected function transformData(array $data, Request $request, ?Model $record = null): array
    {
        return $data;
    }

    protected function afterSave(Model $record, Request $request, array $data): void {}

    protected function uploadDirectory(): string
    {
        return 'uploads/'.Str::slug($this->title);
    }

    public function index(Request $request): View
    {
        $query = $this->modelClass::query()->with($this->with);

        if ($search = $request->string('q')->trim()->toString()) {
            $query->where(function ($builder) use ($search) {
                foreach ($this->searchable as $column) {
                    $builder->orWhere($column, 'like', '%'.$search.'%');
                }
            });
        }

        $items = $query->orderBy($this->orderColumn, $this->orderDirection)->paginate($this->perPage)->withQueryString();

        return view('admin.resources.index', [
            'items' => $items,
            'meta' => $this->meta(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.resources.form', [
            'record' => new $this->modelClass,
            'meta' => $this->meta(),
            'fields' => $this->fields(),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->process($request, null);
        $record = $this->modelClass::query()->create($data);
        $this->afterSave($record, $request, $data);

        return redirect()->route($this->routeName.'.index')->with('status', $this->singular.' created successfully.');
    }

    public function edit($record): View
    {
        $record = $this->resolveRecord($record);

        return view('admin.resources.form', [
            'record' => $record,
            'meta' => $this->meta(),
            'fields' => $this->fields(),
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, $record): RedirectResponse
    {
        $record = $this->resolveRecord($record);

        $data = $this->process($request, $record);
        $record->update($data);
        $this->afterSave($record, $request, $data);

        return redirect()->route($this->routeName.'.index')->with('status', $this->singular.' updated successfully.');
    }

    public function destroy($record): RedirectResponse
    {
        $record = $this->resolveRecord($record);
        $record->delete();

        return redirect()->route($this->routeName.'.index')->with('status', $this->singular.' deleted.');
    }

    protected function process(Request $request, ?Model $record): array
    {
        $validated = $request->validate($this->rules($record));

        foreach ($this->fields() as $field) {
            $name = $field['name'];

            if ($field['type'] === 'checkbox') {
                $validated[$name] = $request->boolean($name);
            }

            if ($field['type'] === 'file') {
                if ($request->hasFile($name)) {
                    $previous = $record?->{$name};

                    if ($previous && ! Str::startsWith($previous, ['http://', 'https://', 'images/'])) {
                        Storage::disk('public')->delete($previous);
                    }

                    $validated[$name] = $request->file($name)->store($this->uploadDirectory(), 'public');
                } else {
                    unset($validated[$name]);
                }
            }

            if ($field['type'] === 'files') {
                unset($validated[$name]);
            }
        }

        return $this->transformData($validated, $request, $record);
    }

    protected function meta(): array
    {
        return [
            'title' => $this->title,
            'singular' => $this->singular,
            'route' => $this->routeName,
            'columns' => $this->columns(),
        ];
    }

    protected function resolveRecord($record): Model
    {
        if ($record instanceof $this->modelClass) {
            return $record;
        }

        $key = is_object($record) ? $record->getKey() : $record;

        return $this->modelClass::query()->findOrFail($key);
    }
}
