<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProductPolicy
{

/***
 * Autoriser tous les admins à créer un produit
 */

public function create(User $user): bool{
    return $user->isAdmin();
}
    /**
     * voir la liste des produits
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Voir un produit (utile pour les détails)
     */
    public function view(User $user, Product $product): bool
    {
        return $user->id === $product->user_id;
    }

    
    /**
     * Modifier un produit
     */
    public function update(User $user, Product $product): bool
    {
        return $user->id === $product->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Product $product): bool
    {
        return $user->id === $product->user_id;
    }


    // Optionnel : si tu veux autoriser un super-admin à tout faire
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isSuperAdmin()) { // si tu as un rôle super-admin
            return true;
        }
        
        return null; // sinon on continue avec les méthodes ci-dessus
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Product $product): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Product $product): bool
    {
        return false;
    }
}
