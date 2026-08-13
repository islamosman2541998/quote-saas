<?php

namespace App\Policies;

use App\Models\CompanySetting;
use App\Models\User;

class SettingPolicy
{
    public function view(User $user, CompanySetting $companySetting): bool
    {
        return $user->can('settings.view') && $user->company_id === $companySetting->company_id;
    }

    public function update(User $user, CompanySetting $companySetting): bool
    {
        return $user->can('settings.edit') && $user->company_id === $companySetting->company_id;
    }
}
