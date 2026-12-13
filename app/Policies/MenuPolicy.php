<?php
namespace App\Policies;

use App\Models\{Menu, User};

class MenuPolicy
{
    public function create(User $u): bool { return $u->isAdmin() || $u->isSeller(); }

    public function update(User $u, Menu $m): bool
    {
        return $u->isAdmin() || ($u->isSeller() && $m->user_id === $u->id);
    }

    public function delete(User $u, Menu $m): bool { return $this->update($u, $m); }
}