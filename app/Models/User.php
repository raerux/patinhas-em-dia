<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'notificar_email', 'termos_aceitos_em'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'termos_aceitos_em' => 'datetime',
            'notificar_email' => 'boolean',
            // RNF-002: a senha é sempre gravada como hash (bcrypt).
            'password' => 'hashed',
        ];
    }

    public function pets(): HasMany
    {
        return $this->hasMany(Pet::class)->orderBy('nome');
    }

    public function cuidados(): HasManyThrough
    {
        return $this->hasManyThrough(Cuidado::class, Pet::class);
    }

    public function lembretes(): HasManyThrough
    {
        return $this->hasManyThrough(Lembrete::class, Pet::class);
    }

    public function primeiroNome(): string
    {
        return explode(' ', trim($this->name))[0];
    }
}
