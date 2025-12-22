<?php

namespace App\Policies;

use App\Models\User;
use App\Models\SiswaPpdb;

class SiswaPpdbPolicy
{
    public function viewAny(User $user)
    {
        return $user->isAdminLembaga() || $user->isYayasan();
    }

    public function view(User $user, SiswaPpdb $siswa)
    {
        if ($user->isYayasan()) return true;
        return $user->lembaga_id === $siswa->lembaga_id;
    }

    public function update(User $user, SiswaPpdb $siswa)
    {
        return $this->view($user, $siswa);
    }
}
