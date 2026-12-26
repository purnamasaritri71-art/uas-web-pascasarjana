<?php

namespace App\Policies;

use App\Models\News;
use App\Models\User;

class NewsPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function view(User $user, News $news): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function update(User $user, News $news): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function delete(User $user, News $news): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }
}
