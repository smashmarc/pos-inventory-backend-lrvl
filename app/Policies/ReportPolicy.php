<?php

namespace App\Policies;

use App\Models\User;
use App\Support\Abilities;

class ReportPolicy extends Policy
{
    public function view(User $user): bool
    {
        return $user->can(Abilities::REPORT_VIEW);
    }

    public function export(User $user): bool
    {
        return $user->can(Abilities::REPORT_EXPORT);
    }
}
