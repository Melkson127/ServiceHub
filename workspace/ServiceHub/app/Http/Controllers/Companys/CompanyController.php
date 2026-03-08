<?php

namespace App\Http\Controllers\Companys;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCompanyRequest;
use Inertia\Inertia;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only('search');
        $length = $request->length;
        $length = is_numeric($length) ? (int) $length : 10;
        $companies = Company::query()
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate($length)
            ->withQueryString();
        return Inertia::render('company/Index', [
            'companies' => $companies,
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        return Inertia::render('company/Create');
    }

    public function store(StoreCompanyRequest $request)
    {
        Company::create($request->validated());
        return redirect()->route('company.create')->with('success', 'Companhia cadastrada com sucesso!');
    }

    public function update(StoreCompanyRequest $request)
    {
        $company = Company::findOrFail($request->id);
        $company->update($request->validated());
        return redirect()->route('company.index')->with('success', 'Companhia atualizada com sucesso!');
    }

    public function destroy(Request $request)
    {
        $company = Company::findOrFail($request->id);
        $company->delete();
        return redirect()->route('company.index')->with('success', 'Companhia excluída com sucesso!');
    }
}
