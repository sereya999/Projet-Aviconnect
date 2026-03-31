<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;

class CompanyDirectoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Company::query()
            ->where('status', 'approved')
            ->with('user')                                 // optionnel
            ->latest('approved_at');

        // Recherche par nom
        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        // Filtre par secteur (activity_type)
        if ($sector = $request->input('sector')) {
            $query->where('activity_type', $sector);
        }

        $companies = $query->paginate(12);

        // Récupérer les secteurs distincts (uniquement ceux des entreprises approuvées)
        $sectors = Company::where('status', 'approved')
            ->select('activity_type')
            ->distinct()
            ->orderBy('activity_type')
            ->pluck('activity_type')
            ->mapWithKeys(fn($type) => [$type => $type]);   // clé = valeur pour simplicité

        return view('company.index', compact('companies', 'sectors'));
    }

    // Bonus : page de détail d'une entreprise
    public function show(Company $company)
    {
        if ($company->status !== 'approved') {
            abort(404);
        }

        $company->loadCount(['products']);
        // $company->load('products.reviews', 'products.category'); // selon tes besoins

        return view('company.show', compact('company'));
    }
}