<?php

namespace App\Policies;

use App\Models\Pet;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * RN-001 / RNF-003: só o tutor dono acessa o pet. Para outras contas a resposta
 * é "não encontrado", sem revelar que o recurso existe.
 */
class PetPolicy
{
    public function gerenciar(User $user, Pet $pet): Response
    {
        return $user->id === $pet->user_id ? Response::allow() : Response::denyAsNotFound();
    }
}
