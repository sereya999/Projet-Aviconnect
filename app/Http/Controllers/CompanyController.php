<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
class CompanyController extends Controller
{
    /**
     * Affiche le formulaire de demande de création d'entreprise
     */
   public function create()
{
    $user = auth()->user();

    // Si l'utilisateur a déjà une entreprise...
    if ($user->company) {
        // Cas 1 : approuvée → on redirige vers profil ou dashboard
        if ($user->company->isApproved()) {
            return redirect()->route('dashboard')
                ->with('info', 'Votre entreprise est déjà validée.');
        }

        // Cas 2 : en attente → on redirige (pas de formulaire)
        if ($user->company->isPending()) {
            return redirect()->route('user.index')
                ->with('warning', 'Votre demande d\'entreprise est en attente de validation.');
        }

        // Cas 3 : rejetée → ON LAISSE PASSER pour afficher le formulaire (pas de redirect ici !)
        if ($user->company->isRejected()) {
            // On peut ajouter un message flash pour expliquer
            return view('company.request')
                ->with('warning', 'Votre précédente demande a été refusée. Corrigez et soumettez à nouveau.');
        }
    }

    // Cas normal : pas d'entreprise → affiche le formulaire
    return view('company.request');
}

    /**
     * Enregistre la demande d'entreprise
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        // Empêcher plusieurs demandes actives
        if ($user->company && $user->company->isPending()) {
            return back()->with('warning', 'Une demande est déjà en cours de traitement.');
        }

        $validated = $request->validate([
            'name'          => 'required|string|min:3|max:120',
            'activity_type' => 'required|string|max:100',
            'logo'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'address'       => 'nullable|string|max:255',
            'phone'         => 'nullable|string|max:30',
            'website'       => 'nullable|url|max:255',
        ]);

        $data = [
            'user_id'       => $user->id,
            'name'          => $validated['name'],
            'activity_type' => $validated['activity_type'],
            'address'       => $validated['address'] ?? null,
            'phone'         => $validated['phone'] ?? null,
            'website'       => $validated['website'] ?? null,
            'status'        => 'pending',
        ];

        // Gestion du logo
        if ($request->hasFile('logo') && $request->file('logo')->isValid()) {
            $path = $request->file('logo')->store('company-logos', 'public');
            $data['logo'] = $path;
        }

        // Création (ou mise à jour si rejetée précédemment)
        if ($user->company && $user->company->isRejected()) {
            $user->company->update($data);
            $company = $user->company;
        } else {
            // Company::create($data);
            $company = Company::create($data);
        }


        // === NOUVEAU : Notification aux superadmins ===
    // Récupère tous les superadmins
    $superAdmins = \App\Models\User::where('role', 'super_admin')->get();

    foreach ($superAdmins as $superAdmin) {
        $superAdmin->notify(new \App\Notifications\NewCompanyRequestNotification($company));
    }

        return redirect()->route('user.index')
            ->with('success', 'Votre demande d\'entreprise a bien été envoyée. Vous serez informé(e) après examination.');
    }

    /**
     * Affiche la liste des demandes d'entreprises en attente (pour superadmin)
     */
    public function pending()
    {
        // Sécurité supplémentaire (bien que le middleware superadmin le fasse déjà)
        if (!auth()->user()->isSuperAdmin()) {
            abort(403);
        }

        $companies = Company::with('user')
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);

        return view('dashboard.superadmin.companies.pending', compact('companies'));
    }


   public function approve(Company $company)
{
    if (!$company->isPending()) {
        return back()->with('error', 'Cette demande a déjà été traitée.');
    }

    $company->update([
        'status'      => 'approved',
        'approved_by' => auth()->id(),
        'approved_at' => now(),
    ]);

    // Promotion en admin (tu peux commenter si tu préfères une autre logique)
    $company->user->update(['role' => 'admin']);

    // Notification
    $company->user->notify(new \App\Notifications\CompanyApprovedNotification($company));

    return back()->with('success', 'Entreprise validée → utilisateur promu admin.');
}

public function reject(Request $request, Company $company)
{
    if (!$company->isPending()) {
        return back()->with('error', 'Cette demande a déjà été traitée.');
    }

    $request->validate([
        'rejection_reason' => 'nullable|string|max:500',
    ]);

    $company->update([
        'status'           => 'rejected',
        'rejection_reason' => $request->rejection_reason ?: null,
    ]);

    // Notification
    $company->user->notify(new \App\Notifications\CompanyRejectedNotification($company));

    return back()->with('success', 'Demande refusée.');
}


/**
 * Entreprises validées
 */
public function approved()
{
    $this->authorizeSuperAdmin();

    $companies = Company::with('user')
        ->where('status', 'approved')
        ->latest()
        ->paginate(10);

    return view('dashboard.superadmin.companies.pending', [
        'companies' => $companies,
        'status' => 'approved',
    ]);
}


/**
 * Entreprises refusées
 */
public function rejected()
{
    $this->authorizeSuperAdmin();

    $companies = Company::with('user')
        ->where('status', 'rejected')
        ->latest()
        ->paginate(10);

    return view('dashboard.superadmin.companies.pending', [
        'companies' => $companies,
        'status' => 'rejected',
    ]);
}

private function authorizeSuperAdmin()
{
    if (!auth()->user() || !auth()->user()->isSuperAdmin()) {
        abort(403, 'Accès réservé aux super administrateurs.');
    }
}

}



