<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VaultEntry;
use Illuminate\Auth\Access\Response;


class VaultEntryPolicy
{
    /**
     * Determine whether the user can view the vault entry.
     */
    public function view(User $user, VaultEntry $vaultEntry): bool
    {
        return $user->id === $vaultEntry->user_id;
    }

    /**
     * Determine whether the user can update the vault entry.
     */
    public function update(User $user, VaultEntry $vaultEntry): bool
    {
        return $user->id === $vaultEntry->user_id;
    }

    /**
     * Determine whether the user can delete the vault entry.
     */
    public function delete(User $user, VaultEntry $vaultEntry): bool
    {
        return $user->id === $vaultEntry->user_id;
    }
}
