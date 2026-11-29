<?php

namespace Tests\Feature;

use App\Models\Cuidado;
use App\Models\Lembrete;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Minha conta: preferências, senha e exclusão (RF-013, RN-010).
 */
class ContaTest extends TestCase
{
    use RefreshDatabase;

    public function test_rf_013_exclusao_exige_senha_e_rn_010_remove_todos_os_dados(): void
    {
        $user = User::factory()->create(['password' => 'senha123']);
        $pet = Pet::factory()->for($user)->create();
        Cuidado::factory()->for($pet)->count(2)->create();
        Lembrete::factory()->for($pet)->create();

        $this->actingAs($user)->delete('/conta', ['senha_exclusao' => 'errada999'])
            ->assertSessionHasErrorsIn('exclusao', 'senha_exclusao');
        $this->assertModelExists($user);

        $this->actingAs($user)->delete('/conta', ['senha_exclusao' => 'senha123'])->assertRedirect(route('login'));

        $this->assertGuest();
        $this->assertModelMissing($user);
        $this->assertSame(0, Pet::count());
        $this->assertSame(0, Cuidado::count());
        $this->assertSame(0, Lembrete::count());
    }

    public function test_tutor_desativa_lembretes_por_email(): void
    {
        $user = User::factory()->create(['notificar_email' => true]);

        $this->actingAs($user)->put('/conta', ['name' => $user->name, 'email' => $user->email])
            ->assertSessionHasNoErrors();

        $this->assertFalse($user->fresh()->notificar_email);
    }

    public function test_alterar_senha_exige_a_senha_atual(): void
    {
        $user = User::factory()->create(['password' => 'senha123']);

        $this->actingAs($user)->put('/conta/senha', [
            'senha_atual' => 'errada999', 'password' => 'nova12345', 'password_confirmation' => 'nova12345',
        ])->assertSessionHasErrorsIn('senha', 'senha_atual');

        $this->actingAs($user)->put('/conta/senha', [
            'senha_atual' => 'senha123', 'password' => 'nova12345', 'password_confirmation' => 'nova12345',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('nova12345', $user->fresh()->password));
    }
}
