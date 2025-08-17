<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VendorEarning;
use Illuminate\Auth\Access\Response;

class VendorEarningPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isVendor() || $user->isFinance();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, VendorEarning $vendorEarning): bool
    {
        if ($user->isAdmin() || $user->isFinance()) {
            return true;
        }

        if ($user->isVendor()) {
            return $vendorEarning->user_id === $user->id;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, VendorEarning $vendorEarning): bool
    {
        return $user->isAdmin() || $user->isFinance();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, VendorEarning $vendorEarning): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can process payouts.
     */
    public function processPayout(User $user): bool
    {
        return $user->isAdmin() || $user->isFinance();
    }

    /**
     * Determine whether the user can view financial reports.
     */
    public function viewReports(User $user): bool
    {
        return $user->isAdmin() || $user->isFinance();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, VendorEarning $vendorEarning): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, VendorEarning $vendorEarning): bool
    {
        return $user->isAdmin();
    }
}
