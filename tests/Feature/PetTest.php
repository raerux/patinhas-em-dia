<?php

namespace Tests\Feature;

use App\Models\Cuidado;
use App\Models\Lembrete;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * US-002 — Cadastrar pets (RF-004, RF-005, RN-006, RN-008).
 */
class PetTest extends TestCase
{
    use RefreshDatabase;

    public function test_ca_002_1_pet_com_nome_e_especie_aparece_no_painel(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/pets', ['nome' => 'Thor', 'especie' => 'Cão'])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('pets', ['user_id' => $user->id, 'nome' => 'Thor', 'especie' => 'Cão']);
        $this->actingAs($user)->get('/painel')->assertOk()->assertSee('Thor');
    }

    public function test_ca_002_2_sem_nome_ou_especie_o_pet_nao_e_salvo(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/pets', ['nome' => '', 'especie' => ''])
            ->assertSessionHasErrors(['nome', 'especie']);

        $this->assertSame(0, Pet::count());
    }

    public function test_ca_002_3_foto_fora_do_formato_ou_acima_de_5mb_e_rejeitada(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->post('/pets', [
            'nome' => 'Thor', 'especie' => 'Cão',
            'foto' => UploadedFile::fake()->create('carteira.pdf', 200, 'application/pdf'),
        ])->assertSessionHasErrors(['foto' => 'A foto deve estar no formato JPG ou PNG.']);

        $this->actingAs($user)->post('/pets', [
            'nome' => 'Thor', 'especie' => 'Cão',
            'foto' => UploadedFile::fake()->image('thor.png')->size(6000),
        ])->assertSessionHasErrors(['foto' => 'A foto deve ter no máximo 5 MB.']);

        $this->assertSame(0, Pet::count());
    }

    public function test_foto_valida_e_salva_e_campos_opcionais_sao_aceitos(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->post('/pets', [
            'nome' => 'Luna', 'especie' => 'Gato', 'raca' => 'Siamês', 'sexo' => 'femea',
            'idade_aproximada' => '2 anos', 'peso_kg' => '3,85', 'observacoes' => 'Alergia a frango',
            'foto' => UploadedFile::fake()->image('luna.jpg')->size(800),
        ])->assertSessionHasNoErrors();

        $pet = Pet::first();
        $this->assertSame('3.85', (string) $pet->peso_kg);
        Storage::disk('public')->assertExists($pet->foto_path);
    }

    public function test_rf_005_editar_dados_do_pet(): void
    {
        $pet = Pet::factory()->create(['nome' => 'Thor']);

        $this->actingAs($pet->user)->put("/pets/{$pet->id}", ['nome' => 'Thor Jr.', 'especie' => 'Cão'])
            ->assertRedirect(route('pets.show', $pet));

        $this->assertSame('Thor Jr.', $pet->fresh()->nome);
    }

    public function test_rf_005_exclusao_exige_confirmacao_e_rn_006_remove_registros_e_lembretes(): void
    {
        Storage::fake('public');
        $pet = Pet::factory()->create(['foto_path' => UploadedFile::fake()->image('a.png')->store('pets', 'public')]);
        Cuidado::factory()->for($pet)->count(3)->create();
        Lembrete::factory()->for($pet)->create();

        $this->actingAs($pet->user)->delete("/pets/{$pet->id}")->assertSessionHasErrors('confirmar');
        $this->assertModelExists($pet);

        $this->actingAs($pet->user)->delete("/pets/{$pet->id}", ['confirmar' => '1'])->assertRedirect(route('pets.index'));

        $this->assertModelMissing($pet);
        $this->assertSame(0, Cuidado::count());
        $this->assertSame(0, Lembrete::count());
        Storage::disk('public')->assertMissing($pet->foto_path);
    }
}
