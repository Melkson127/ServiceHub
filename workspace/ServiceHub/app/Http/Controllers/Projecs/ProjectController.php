<?php

namespace App\Http\Controllers\Projects;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Company;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProjectRequest;
use Inertia\Inertia;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only('search', 'company_id');

        $projects = Project::query()
            ->with('company:id,name')
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($filters['company_id'] ?? null, function ($query, $companyId) {
                $query->where('company_id', $companyId);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $companies = Company::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        return Inertia::render('project/Index', [
            'projects' => $projects,
            'companies' => $companies,
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        $companies = Company::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        return Inertia::render('project/Create', [
            'companies' => $companies,
        ]);
    }

    public function store(StoreProjectRequest $request)
    {
        Project::create($request->validated());
        return redirect()->route('project.index')->with('success', 'Projeto cadastrado com sucesso!');
    }
    public function update(StoreProjectRequest $request)
    {
        $project = Project::findOrFail($request->id);
        $project->update($request->validated());
        return redirect()->route('project.index')->with('success', 'Projeto atualizado com sucesso!');
    }

    public function destroy(Request $request)
    {
        $project = Project::findOrFail($request->id);
        $project->delete();
        return redirect()->route('project.index')->with('success', 'Projeto excluído com sucesso!');
    }
}
