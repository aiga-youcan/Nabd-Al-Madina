<?php

namespace App\Policies;

use App\Models\Signalement;
use App\Models\User;

class SignalementPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Signalement $signalement): bool
    {
        return $user->role === 'agent' || $signalement->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->role === 'citizen' || $user->role === 'agent';
    }

    public function update(User $user, Signalement $signalement): bool
    {
        if ($user->role === 'agent') {
            return true;
        }

        return $signalement->user_id === $user->id;
    }

    public function updateStatus(User $user, Signalement $signalement): bool
    {
        return $user->role === 'agent';
    }

    public function delete(User $user, Signalement $signalement): bool
    {
        return $user->role === 'agent' || $signalement->user_id === $user->id;
    }
}
