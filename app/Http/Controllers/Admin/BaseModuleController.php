<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

abstract class BaseModuleController extends Controller
{
    protected string $model;
    protected string $view;
    protected string $route;
    protected array $rules = [];
    protected array $searchFields = [];
    protected array $with = [];
    protected int $perPage = 15;

    protected function query()
    {
        $class = $this->model;
        return $class::query()->with($this->with);
    }

    protected function findRecord($id)
    {
        $class = $this->model;
        return $class::findOrFail($id);
    }

    protected function rules(?int $id = null): array
    {
        $rules = $this->rules;
        foreach ($rules as $field => &$fieldRules) {
            if (!is_array($fieldRules)) $fieldRules = [$fieldRules];
            foreach ($fieldRules as &$rule) {
                if ($rule instanceof \Closure) $rule = $rule($id);
            }
        }
        return $rules;
    }

    protected function prepareData(Request $request, array $data, $record = null): array
    {
        return $data;
    }

    protected function viewData($record = null): array
    {
        return [];
    }

    public function index(Request $request)
    {
        $query = $this->query();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                foreach ($this->searchFields as $index => $field) {
                    $method = $index === 0 ? 'where' : 'orWhere';
                    $q->{$method}($field, 'like', "%{$search}%");
                }
            });
        }

        foreach (['status', 'role', 'batch_id', 'student_id', 'staff_id', 'payment_status', 'payment_type', 'exam_id', 'leave_type'] as $filter) {
            if ($request->filled($filter)) $query->where($filter, $request->input($filter));
        }

        $records = $query->latest('id')->paginate($this->perPage)->withQueryString();

        return view($this->view.'.index', array_merge(['records' => $records], $this->viewData()));
    }

    public function create()
    {
        return view($this->view.'.create', $this->viewData());
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data = $this->prepareData($request, $data);

        $class = $this->model;
        $class::create($data);

        return redirect()->route($this->route.'.index')->with('success', 'Record created successfully.');
    }

    public function show($id)
    {
        $record = $this->findRecord($id);
        if ($this->with) $record->load($this->with);

        return view($this->view.'.show', array_merge(['record' => $record], $this->viewData($record)));
    }

    public function edit($id)
    {
        $record = $this->findRecord($id);

        return view($this->view.'.edit', array_merge(['record' => $record], $this->viewData($record)));
    }

    public function update(Request $request, $id)
    {
        $record = $this->findRecord($id);
        $data = $request->validate($this->rules((int) $record->id));
        $data = $this->prepareData($request, $data, $record);
        $record->update($data);

        return redirect()->route($this->route.'.index')->with('success', 'Record updated successfully.');
    }

    public function destroy($id)
    {
        $record = $this->findRecord($id);
        $record->delete();

        return redirect()->route($this->route.'.index')->with('success', 'Record deleted successfully.');
    }
}
