<?php

namespace App\Policies;

use App\Models\Ocorrencia;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class OcorrenciaPolicy
{
    public function gerenciar(User $user, Ocorrencia $ocorrencia): Response
    {
        return $user->id === $ocorrencia->lembrete->pet->user_id ? Response::allow() : Response::denyAsNotFound();
    }
}
