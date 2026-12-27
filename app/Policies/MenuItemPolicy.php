<?php

namespace App\Policies;

use App\Models\MenuItem;
use App\Models\User;

/**
 * Navigation menu authorization (PRD §4.3, §8.4). Menu structure changes
 * are settings-level actions reserved for administrators.
 */
class MenuItemPolicy
{
    public function update(User $user, MenuItem $menuItem): bool
    {
        return $user->hasPermission('settings.manage')
            || $user->hasPermission('settings.edit');
    }

    public function delete(User $user, MenuItem $menuItem): bool
    {
        return $user->hasPermission('settings.manage')
            || $user->hasPermission('settings.edit');
    }
}
