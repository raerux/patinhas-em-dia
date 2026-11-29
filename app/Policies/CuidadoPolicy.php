<?php

namespace App\Policies;

use App\Models\Cuidado;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CuidadoPolicy
{
    public function gerenciar(User $user, Cuidado $cuidado): Response
    {
        return $user->id === $cuidado->pet->user_id ? Response::allow() : Response::denyAsNotFound();
    }
}
