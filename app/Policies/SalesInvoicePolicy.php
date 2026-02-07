<?php

namespace App\Policies;

use App\Models\SalesInvoice;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SalesInvoicePolicy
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
    public function view(User $user, SalesInvoice $salesInvoice): bool
    {
        // All users can view all sales invoices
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
    public function update(User $user, SalesInvoice $salesInvoice): bool
    {
        // Allow if user is the creator OR has Admin/Super Admin roles
        return $user->id === $salesInvoice->created_by_user_id || 
               $user->hasRole(['Admin', 'Super Admin']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, SalesInvoice $salesInvoice): bool
    {
        // Allow if user is the creator OR has Admin/Super Admin roles
        return $user->id === $salesInvoice->created_by_user_id || 
               $user->hasRole(['Admin', 'Super Admin']);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, SalesInvoice $salesInvoice): bool
    {
        // Allow if user is the creator OR has Admin/Super Admin roles
        return $user->id === $salesInvoice->created_by_user_id || 
               $user->hasRole(['Admin', 'Super Admin']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, SalesInvoice $salesInvoice): bool
    {
        // Allow if user is the creator OR has Admin/Super Admin roles
        return $user->id === $salesInvoice->created_by_user_id || 
               $user->hasRole(['Admin', 'Super Admin']);
    }
}