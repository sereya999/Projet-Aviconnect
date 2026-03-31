<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CategoryPolicy
{
    use HandlesAuthorization;

    /**
     * Détermine si l'utilisateur peut voir la liste des catégories
     * (tous les admins peuvent voir leur propre liste)
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isSuperAdmin();
    }

    /**
     * Détermine si l'utilisateur peut voir UNE catégorie particulière
     */
    public function view(User $user, Category $category): bool
    {
        return $user->id === $category->user_id;
    }

    /**
     * Détermine si l'utilisateur peut créer une catégorie
     * (tous les admins peuvent créer)
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isSuperAdmin();
    }

    /**
     * Détermine si l'utilisateur peut modifier une catégorie
     */
    public function update(User $user, Category $category): bool
    {
        return $user->id === $category->user_id;
    }

    /**
     * Détermine si l'utilisateur peut supprimer une catégorie
     */
    public function delete(User $user, Category $category): bool
    {
        // Seul le propriétaire peut supprimer
        // ET seulement si aucune produit n'est associé
        return $user->id === $category->user_id 
            && $category->products()->count() === 0;
    }

    /**
     * Optionnel : superadmin peut tout faire (bypass)
     */
    public function before(User $user, string $ability): ?bool
    {
        // Si c'est un superadmin → il peut tout faire, sans vérifier les autres méthodes
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Sinon → on continue avec les règles ci-dessus
        return null;
    }

    // Les méthodes restore et forceDelete ne sont pas utilisées dans ton cas
    // Tu peux les laisser retourner false ou les supprimer
    public function restore(User $user, Category $category): bool
    {
        return false;
    }

    public function forceDelete(User $user, Category $category): bool
    {
        return false;
    }
}