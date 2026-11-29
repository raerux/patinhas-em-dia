<?php

namespace App\Policies;

use App\Models\Lembrete;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class LembretePolicy
{
    public function gerenciar(User $user, Lembrete $lembrete): Response
    {
        return $user->id === $lembrete->pet->user_id ? Response::allow() : Response::denyAsNotFound();
    }
}
