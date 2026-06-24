<?php

namespace App\Policies;

use App\Models\User;

class WmsPolicy
{
    public function manageMaster(User $user): bool
    {
        return $user->hasRole('super_admin');
    }

    public function manageTransactions(User $user): bool
    {
        return $user->hasRole(['super_admin', 'admin_gudang']);
    }

    public function approve(User $user): bool
    {
        return $user->hasRole(['super_admin', 'supervisor_gudang']);
    }

    public function viewReports(User $user): bool
    {
        return $user->hasRole(['super_admin', 'supervisor_gudang']);
    }
}
