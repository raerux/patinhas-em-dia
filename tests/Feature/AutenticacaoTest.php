<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/**
 * US-001 — Criar conta e acessar o sistema (RF-001, RF-002, RF-003, RNF-002, RNF-005).
 */
class AutenticacaoTest extends TestCase
{
    use RefreshDatabase;

    private function dadosCadastro(array $extra = []): array
    {
        return array_merge([
            'name' => 'Israel Siqueira Miranda',
            'email' => 'israel@exemplo.com',
            'password' => 'senha123',
            'password_confirmation' => 'senha123',
            'termos' => '1',
        ], $extra);
    }

    public function test_ca_001_1_visitante_cria_conta_e_vai_para_o_painel(): void
    {
        $resposta = $this->post('/cadastro', $this->dadosCadastro());

        $resposta->assertRedirect(route('painel'));
        $this->assertAuthenticated();
        $user = User::firstWhere('email', 'israel@exemplo.com');
        $this->assertNotNull($user->termos_aceitos_em);
    }

    public function test_ca_001_2_email_ja_cadastrado_nao_cria_outra_conta(): void
    {
        User::factory()->create(['email' => 'israel@exemplo.com']);

        $this->post('/cadastro', $this->dadosCadastro(['email' => 'Israel@Exemplo.com']))
            ->assertSessionHasErrors(['email' => 'E-mail já cadastrado.']);

        $this->assertSame(1, User::count());
        $this->assertGuest();
    }

    public function test_cadastro_exige_aceite_do_termo_e_da_politica(): void
    {
        $this->post('/cadastro', $this->dadosCadastro(['termos' => null]))->assertSessionHasErrors('termos');
        $this->assertSame(0, User::count());
    }

    public function test_rnf_002_senha_fora_da_regra_e_rejeitada_e_senha_valida_vira_hash(): void
    {
        foreach (['abc12', 'somenteletras', '12345678'] as $senha) {
            $this->post('/cadastro', $this->dadosCadastro(['password' => $senha, 'password_confirmation' => $senha]))
                ->assertSessionHasErrors('password');
        }
        $this->assertSame(0, User::count());

        $this->post('/cadastro', $this->dadosCadastro());
        $user = User::first();
        $this->assertNotSame('senha123', $user->getRawOriginal('password'));
        $this->assertTrue(Hash::check('senha123', $user->password));
        $this->assertStringStartsWith('$2y$', $user->getRawOriginal('password'));
    }

    public function test_ca_001_3_senha_incorreta_nega_acesso_com_mensagem_generica(): void
    {
        $user = User::factory()->create(['password' => 'senha123']);

        $this->post('/login', ['email' => $user->email, 'password' => 'errada999'])
            ->assertSessionHasErrors(['login' => 'E-mail ou senha inválidos.']);
        $this->post('/login', ['email' => 'naoexiste@exemplo.com', 'password' => 'errada999'])
            ->assertSessionHasErrors(['login' => 'E-mail ou senha inválidos.']);

        $this->assertGuest();
    }

    public function test_rf_002_login_e_logout(): void
    {
        $user = User::factory()->create(['password' => 'senha123']);

        $this->post('/login', ['email' => $user->email, 'password' => 'senha123'])->assertRedirect(route('painel'));
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_rnf_005_bloqueia_por_15_minutos_apos_5_tentativas_sem_sucesso(): void
    {
        $user = User::factory()->create(['password' => 'senha123']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'errada999']);
        }

        // Mesmo com a senha certa, a sexta tentativa é bloqueada e informa o tempo de espera.
        $this->post('/login', ['email' => $user->email, 'password' => 'senha123'])
            ->assertSessionHasErrors(['login' => 'Muitas tentativas sem sucesso. Tente novamente em 15 minutos.']);
        $this->assertGuest();

        $this->travel(16)->minutes();
        $this->post('/login', ['email' => $user->email, 'password' => 'senha123'])->assertRedirect(route('painel'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_rf_003_link_de_redefinicao_vale_60_minutos_e_uma_unica_vez(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'israel@exemplo.com', 'password' => 'senha123']);

        $this->post('/esqueci-a-senha', ['email' => 'israel@exemplo.com'])->assertSessionHas('status');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function ($notificacao) use (&$token) {
            $token = $notificacao->token;

            return true;
        });

        $dados = ['token' => $token, 'email' => 'israel@exemplo.com', 'password' => 'novaSenha1', 'password_confirmation' => 'novaSenha1'];
        $this->post('/redefinir-senha', $dados)->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('novaSenha1', $user->fresh()->password));

        // Uso único: o mesmo link não funciona de novo.
        $this->post('/redefinir-senha', array_merge($dados, ['password' => 'outra1234', 'password_confirmation' => 'outra1234']))
            ->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check('novaSenha1', $user->fresh()->password));
    }

    public function test_rf_003_link_expira_depois_de_60_minutos(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'israel@exemplo.com']);
        $this->post('/esqueci-a-senha', ['email' => 'israel@exemplo.com']);

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function ($n) use (&$token) {
            $token = $n->token;

            return true;
        });

        $this->travel(61)->minutes();
        $this->post('/redefinir-senha', [
            'token' => $token, 'email' => 'israel@exemplo.com',
            'password' => 'novaSenha1', 'password_confirmation' => 'novaSenha1',
        ])->assertSessionHasErrors('email');
    }

    public function test_pedido_de_redefinicao_nao_revela_se_o_email_existe(): void
    {
        Notification::fake();
        $this->post('/esqueci-a-senha', ['email' => 'ninguem@exemplo.com'])->assertSessionHas('status');
        Notification::assertNothingSent();
    }
}
