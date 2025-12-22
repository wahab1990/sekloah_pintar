<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [
            'yayasan',
            'admin_lembaga',
        ]);
    }

    public function view(User $user, User $model): bool
    {
        if ($user->role === 'yayasan') return true;

        return $user->role === 'admin_lembaga'
            && $user->lembaga_id === $model->lembaga_id;
    }

    public function create(User $user): bool
    {
        return $user->role === 'yayasan';
    }

    public function update(User $user, User $model): bool
    {
        if ($user->role === 'yayasan') return true;

        return $user->role === 'admin_lembaga'
            && $user->lembaga_id === $model->lembaga_id;
    }

    public function delete(User $user, User $model): bool
    {
        if ($model->role === 'yayasan') return false;

        return $user->role === 'yayasan';
    }
}
