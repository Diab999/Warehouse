<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CustomerPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Allow if user has 'User' role (Sales Panel) or Admin/Super Admin roles
        return $user->hasRole(['User', 'Admin', 'Super Admin']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Customer $customer): bool
    {
        // All users can view all customers
        return $user->hasRole(['User', 'Admin', 'Super Admin']);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Allow if user has 'User' role (Sales Panel) or Admin/Super Admin roles
        return $user->hasRole(['User', 'Admin', 'Super Admin']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Customer $customer): bool
    {
        // Allow if user is the creator OR has Admin/Super Admin roles
        return $user->id === $customer->created_by_user_id || 
               $user->hasRole(['Admin', 'Super Admin']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Customer $customer): bool
    {
        // Allow if user is the creator OR has Admin/Super Admin roles
        return $user->id === $customer->created_by_user_id || 
               $user->hasRole(['Admin', 'Super Admin']);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Customer $customer): bool
    {
        // Allow if user is the creator OR has Admin/Super Admin roles
        return $user->id === $customer->created_by_user_id || 
               $user->hasRole(['Admin', 'Super Admin']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Customer $customer): bool
    {
        // Allow if user is the creator OR has Admin/Super Admin roles
        return $user->id === $customer->created_by_user_id || 
               $user->hasRole(['Admin', 'Super Admin']);
    }
}
