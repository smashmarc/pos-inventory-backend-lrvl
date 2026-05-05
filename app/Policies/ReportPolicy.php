<?php

namespace App\Policies;

use App\Models\User;

class ReportPolicy extends Policy
{
    public function view(User $user): bool
    {
        return $user->can('report.view');
    }

    public function export(User $user): bool
    {
        return $user->can('report.export');
    }
}
