# Patinhas em Dia

Sistema web para tutores registrarem os cuidados diários dos seus pets, consultarem o histórico, gerarem um resumo em PDF para o veterinário e receberem lembretes de remédio, vacina e vermífugo.

Projeto da disciplina de **Tópicos Integradores** (UNAMA), desenvolvido em **Laravel 13 monolítico** (Blade, sem build de front-end) a partir do Documento de Requisitos de Software (DRS) do projeto.

- Autor: Israel Siqueira Miranda
- Licença: MIT

---

## Sumário

1. [Visão geral](#visão-geral)
2. [Funcionalidades](#funcionalidades)
3. [Stack e dependências](#stack-e-dependências)
4. [Requisitos para rodar](#requisitos-para-rodar)
5. [Instalação](#instalação)
6. [Configuração (.env)](#configuração-env)
7. [Arquitetura e estrutura de pastas](#arquitetura-e-estrutura-de-pastas)
8. [Modelo de dados](#modelo-de-dados)
9. [Como funcionam os lembretes](#como-funcionam-os-lembretes)
10. [Rotas e telas](#rotas-e-telas)
11. [Regras de validação](#regras-de-validação)
12. [Segurança e controle de acesso](#segurança-e-controle-de-acesso)
13. [Front-end e acessibilidade](#front-end-e-acessibilidade)
14. [Testes automatizados](#testes-automatizados)
15. [Onde cada requisito está no código](#onde-cada-requisito-está-no-código)
16. [Dados de demonstração](#dados-de-demonstração)
17. [Publicação (produção)](#publicação-produção)
18. [Convenções do projeto](#convenções-do-projeto)

---

## Visão geral

O tutor cria uma conta, cadastra seus pets e passa a registrar cada cuidado realizado (alimentação, medicação, passeio, higiene, peso, vacina, vermífugo, consulta e observação de saúde). Com isso ele tem:

- um **painel** com os pets, os lembretes do dia, os lembretes vencidos e um registro rápido de cuidado;
- um **histórico** por pet, filtrável por período e tipo;
- um **resumo em PDF** (medicação, vacina, vermífugo, peso e observações de saúde) para levar à consulta veterinária;
- **lembretes** pontuais ou recorrentes, que aparecem no painel e são enviados por e-mail no horário. Ao concluir um lembrete, o registro de cuidado correspondente é criado automaticamente.

Todo o sistema está em português: interface, URLs (`/pets/novo`, `/pets/{pet}/editar`), mensagens de validação (`lang/pt_BR`), datas por extenso e e-mails.

## Funcionalidades

| Área | O que o tutor pode fazer |
|---|---|
| Conta | Cadastrar-se (com aceite do termo de uso e da política de privacidade), entrar, sair, redefinir a senha por e-mail, editar nome/e-mail, trocar a senha, ligar/desligar os e-mails de lembrete e excluir a conta com todos os dados |
| Pets | Cadastrar, ver, editar e excluir pets (nome, espécie, raça, sexo, data de nascimento ou idade aproximada, peso, foto e observações) |
| Cuidados | Registrar, editar e excluir cuidados já realizados, com campos específicos para peso (kg) e medicação (medicamento e dose). Registros editados mostram que foram alterados |
| Histórico | Listar os registros de um pet do mais recente para o mais antigo, filtrando por período e tipos, com paginação de 20 itens |
| Resumo PDF | Baixar um PDF A4 com os registros de saúde de um período |
| Lembretes | Criar lembretes únicos, a cada N horas (1 a 24), diários, semanais ou mensais, com data de término opcional; concluir ocorrências (inclusive antes do horário); ver ativos e encerrados |

## Stack e dependências

- **PHP 8.3+** (testado também em PHP 8.5)
- **Laravel 13** (`laravel/framework ^13.17`), monolítico com Blade
- **barryvdh/laravel-dompdf ^3.1**: geração do resumo em PDF
- **laravel/tinker**
- Banco: **MySQL 8** (padrão do `.env.example`) ou **SQLite**
- Sessão, cache e fila: driver `database`
- Front-end: CSS e JS próprios em `public/`, **sem Node, sem Vite, sem build**
- Fontes: Atkinson Hyperlegible (texto) e Bricolage Grotesque (títulos), via Google Fonts, com fallback para fontes do sistema
- Dev: PHPUnit 12, Faker, Mockery, Collision, Laravel Pint

## Requisitos para rodar

- PHP 8.3 ou superior (extensões: pdo_mysql ou pdo_sqlite, mbstring, dom, gd, fileinfo)
- Composer 2
- MySQL 8 (ou SQLite, para testar sem instalar banco)

No Mac, o jeito mais simples é instalar o [Laravel Herd](https://herd.laravel.com) (já traz PHP e Composer) ou usar o Homebrew:

```bash
brew install php composer mysql
brew services start mysql
```

## Instalação

```bash
# 1. Dependências
composer install

# 2. Configuração
cp .env.example .env
php artisan key:generate

# 3. Banco de dados (MySQL)
mysql -u root -e "CREATE DATABASE patinhas_em_dia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
#    Se o seu MySQL tiver senha, preencha DB_PASSWORD no arquivo .env

# 4. Tabelas + dados de demonstração
php artisan migrate --seed

# 5. Link público para as fotos dos pets
php artisan storage:link

# 6. Subir o sistema
php artisan serve
```

Acesse **http://localhost:8000**.

Usuário de demonstração (criado pelo `--seed`): **tutor@exemplo.com** / **senha123**

Atalho: `composer setup` faz instalação, cópia do `.env`, chave, `storage:link` e migrations de uma vez (sem o seed).

### Usar SQLite em vez de MySQL

No `.env`, troque `DB_CONNECTION=mysql` por `DB_CONNECTION=sqlite` e comente as linhas `DB_HOST` até `DB_PASSWORD`. Depois:

```bash
touch database/database.sqlite
php artisan migrate --seed
```

> O ambiente local atual deste projeto já está em SQLite (`database/database.sqlite`, ignorado pelo Git) e com o link `public/storage` criado.

### Agendador dos lembretes

Os lembretes do dia e os atrasados aparecem no painel sempre que você abre o sistema. Para que os **e-mails** saiam no horário, deixe o agendador rodando em outro terminal:

```bash
php artisan schedule:work
```

Ele executa `php artisan lembretes:processar` a cada minuto, sem sobreposição (atraso máximo de 5 minutos, RNF-009).

## Configuração (.env)

Principais variáveis (ver `.env.example`):

| Variável | Valor padrão | Observação |
|---|---|---|
| `APP_NAME` | `"Patinhas em Dia"` | |
| `APP_URL` | `http://localhost:8000` | Em produção, usar `https://` |
| `APP_TIMEZONE` | `America/Sao_Paulo` | Todos os horários de lembrete usam este fuso |
| `APP_LOCALE` / `APP_FAKER_LOCALE` | `pt_BR` | Traduções em `lang/pt_BR*` |
| `DB_CONNECTION` | `mysql` | Ou `sqlite` |
| `DB_DATABASE` | `patinhas_em_dia` | |
| `SESSION_DRIVER` / `SESSION_LIFETIME` | `database` / `120` | Sessão expira após 120 min sem atividade (RNF-003) |
| `QUEUE_CONNECTION` / `CACHE_STORE` | `database` | |
| `BCRYPT_ROUNDS` | `12` | |
| `MAIL_MAILER` | `log` | Grava os e-mails em `storage/logs/laravel.log` |
| `MAIL_FROM_ADDRESS` | `nao-responda@patinhasemdia.local` | |

### E-mail

Com `MAIL_MAILER=log` (padrão), os e-mails não são enviados de verdade: ficam gravados em `storage/logs/laravel.log`, o que é ótimo para demonstração. Para enviar de verdade, configure um SMTP no `.env` (por exemplo, [Mailtrap](https://mailtrap.io) para testes):

```
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=seu_usuario
MAIL_PASSWORD=sua_senha
```

O mesmo vale para o link de **redefinição de senha** (RF-003).

## Arquitetura e estrutura de pastas

Aplicação MVC clássica do Laravel. Controllers finos, validação em Form Requests, autorização em Policies e a lógica dos lembretes isolada em um Service.

```
app/
├── Console/Commands/ProcessarLembretes.php   # comando lembretes:processar (agendado a cada minuto)
├── Enums/
│   ├── TipoCuidado.php     # 9 tipos de cuidado + quais entram no resumo PDF
│   └── Recorrencia.php     # unica, horas, diaria, semanal, mensal
├── Http/
│   ├── Controllers/
│   │   ├── Auth/           # LoginController, RegisterController, PasswordResetController
│   │   ├── PainelController.php      # invokable: tela inicial do tutor
│   │   ├── PetController.php         # resource
│   │   ├── CuidadoController.php
│   │   ├── HistoricoController.php   # histórico filtrado + resumo PDF
│   │   ├── LembreteController.php    # resource + concluir ocorrência / concluir próxima
│   │   └── ContaController.php       # dados, senha, preferência de e-mail, exclusão
│   ├── Middleware/ForcarHttps.php    # redireciona HTTP→HTTPS em produção
│   └── Requests/           # PetRequest, CuidadoRequest, LembreteRequest
├── Models/                 # User, Pet, Cuidado, Lembrete, Ocorrencia
├── Notifications/LembreteNotification.php    # e-mail de cada ocorrência
├── Policies/               # PetPolicy, CuidadoPolicy, LembretePolicy, OcorrenciaPolicy
├── Providers/AppServiceProvider.php          # locale, HTTPS, regra de senha, verbos PT, e-mail de reset
└── Services/LembreteService.php              # toda a regra de negócio dos lembretes

bootstrap/app.php           # rotas, trustProxies('*'), ForcarHttps, redirecionamentos guest/auth
routes/web.php              # todas as rotas HTTP
routes/console.php          # agendamento de lembretes:processar

database/
├── migrations/             # users, cache, jobs, pets, lembretes (+ lembrete_ocorrencias), cuidados
├── factories/              # User, Pet, Cuidado, Lembrete
└── seeders/DatabaseSeeder.php                # dados de demonstração

resources/views/
├── layouts/                # app (logado), acesso (login/cadastro), simples (páginas avulsas)
├── partials/               # head, avisos (flash), agenda (lembretes), registro (card de cuidado), paginacao
├── components/             # <x-avatar>, <x-erro>, <x-icone>
├── auth/                   # login, cadastro, esqueci-senha, redefinir-senha
├── painel.blade.php
├── pets/                   # index, show, form
├── cuidados/               # form, _carimbos (seleção do tipo), _extras (campos de peso/medicação)
├── historico/              # index, resumo-pdf
├── lembretes/              # index, form
├── conta/edit.blade.php
├── paginas/privacidade.blade.php
└── errors/                 # 403, 404, 419, 500 personalizadas

public/css/app.css          # todo o estilo (design tokens em :root)
public/js/app.js            # campos condicionais e confirmação de exclusão (sem dependências)
lang/pt_BR/, lang/pt_BR.json  # traduções de validação, auth, senhas e paginação
tests/Feature/              # 44 testes de funcionalidade
```

## Modelo de dados

```
users 1───N pets 1───N cuidados
               │            ▲ (lembrete_id, opcional)
               1            │
               N            │
           lembretes 1───N lembrete_ocorrencias ──(cuidado_id)──┘
```

| Tabela | Campos principais | Observações |
|---|---|---|
| `users` | `name`, `email` (único), `password` (bcrypt), `notificar_email` (padrão `true`), `termos_aceitos_em` | E-mail sempre salvo em minúsculas e sem espaços |
| `pets` | `user_id`, `nome` (80), `especie` (30), `raca`, `sexo` (`macho`/`femea`), `data_nascimento`, `idade_aproximada`, `peso_kg` (6,2), `foto_path`, `observacoes` | Espécies: Cão, Gato, Ave, Roedor, Réptil, Peixe, Outro. Cascata ao excluir o usuário |
| `cuidados` | `pet_id`, `lembrete_id` (nullable, `nullOnDelete`), `tipo`, `realizado_em`, `observacao`, `peso_kg`, `medicamento`, `dose` | Índice em (`pet_id`, `realizado_em`). Cascata ao excluir o pet |
| `lembretes` | `pet_id`, `titulo`, `tipo`, `primeira_ocorrencia`, `recorrencia`, `intervalo_horas`, `termina_em`, `proxima_ocorrencia` (índice), `ativo` | `proxima_ocorrencia` é o "ponteiro" da agenda. Cascata ao excluir o pet |
| `lembrete_ocorrencias` | `lembrete_id`, `previsto_para`, `concluida_em`, `notificada_em`, `cuidado_id` | Único em (`lembrete_id`, `previsto_para`). Modelo `Ocorrencia` |
| `sessions`, `cache`, `jobs`, `password_reset_tokens` | padrão do Laravel | |

**Tipos de cuidado** (`App\Enums\TipoCuidado`): `alimentacao`, `medicacao`, `passeio`, `higiene`, `peso`, `vacina`, `vermifugo`, `consulta`, `observacao`. Entram no resumo PDF: medicação, vacina, vermífugo, peso e observação.

**Recorrências** (`App\Enums\Recorrencia`): `unica` (Uma vez), `horas` (A cada N horas), `diaria`, `semanal`, `mensal`.

Métodos úteis nos models: `Pet::idadeTexto()`, `pesoTexto()`, `fotoUrl()`, `inicial()`; `Cuidado::detalhe()` e `foiAlterado()` (RF-007); `Lembrete::descricaoRecorrencia()`; `User::primeiroNome()`.

## Como funcionam os lembretes

Toda a regra fica em `app/Services/LembreteService.php`.

1. **Criação**: o lembrete nasce com `proxima_ocorrencia = primeira_ocorrencia` e `ativo = true`. A primeira ocorrência precisa estar no futuro (RN-004).
2. **Geração de ocorrências** (`gerarOcorrencias`): para cada lembrete ativo cuja `proxima_ocorrencia` já chegou, cria as linhas em `lembrete_ocorrencias` (com `firstOrCreate`, para não duplicar) e avança o ponteiro. Ocorrências com mais de 7 dias são puladas sem serem criadas. Quando não há próxima data, o lembrete fica `ativo = false`. Roda pelo agendador **e também sempre que o painel ou a tela de lembretes é aberta**, então o painel funciona mesmo sem o agendador.
3. **Cálculo da próxima data** (`proximaApos`): soma N horas, 1 dia, 1 semana ou 1 mês. No mensal, os meses são contados a partir da primeira ocorrência com `addMonthsNoOverflow`, para o dia não "escorregar" (31 → 28 → 31...). Se a próxima data passar do fim do dia de `termina_em`, o lembrete encerra.
4. **Envio de e-mail** (`notificarPendentes`): para cada ocorrência não notificada e não concluída que já venceu, envia `LembreteNotification` se o tutor estiver com `notificar_email` ligado **e** a ocorrência for de no máximo 30 minutos atrás (evita uma enxurrada de e-mails antigos se o agendador ficou parado). Em todos os casos marca `notificada_em`.
5. **Conclusão** (`concluir`): cria um registro em `cuidados` com o tipo do lembrete e a observação "Registrado pelo lembrete ... (previsto para ...)", e marca a ocorrência como concluída (RF-012). É idempotente.
6. **Concluir antes do horário** (`concluirProxima`): conclui a próxima ocorrência prevista (ex.: remédio dado 10 minutos antes) e já avança o ponteiro.
7. **Painel** (`pendenciasDoPainel`): retorna as ocorrências **vencidas** não concluídas dos últimos 7 dias (RN-005) e os lembretes que ainda vencem **hoje**.
8. **Edição**: se a primeira ocorrência mudar, a programação recomeça a partir dela. Se o novo término for antes da próxima ocorrência, o lembrete se encerra.

## Rotas e telas

Rotas de visitante (middleware `guest`; um tutor logado que abre essas telas vai para o painel):

| Método | URL | Nome | O quê |
|---|---|---|---|
| GET | `/` | | Redireciona para painel ou login |
| GET | `/privacidade` | `privacidade` | Política de privacidade (pública) |
| GET/POST | `/cadastro` | `register` | Criar conta |
| GET/POST | `/login` | `login` | Entrar |
| GET/POST | `/esqueci-a-senha` | `password.request` / `password.email` | Pedir link de redefinição |
| GET | `/redefinir-senha/{token}` | `password.reset` | Formulário de nova senha |
| POST | `/redefinir-senha` | `password.update` | Salvar nova senha |

Rotas autenticadas (middleware `auth`; um visitante vai para o login):

| Método | URL | Nome | O quê |
|---|---|---|---|
| POST | `/logout` | `logout` | Sair |
| GET | `/painel` | `painel` | Painel do tutor |
| resource | `/pets`, `/pets/novo`, `/pets/{pet}`, `/pets/{pet}/editar` | `pets.*` | CRUD de pets |
| GET | `/pets/{pet}/historico` | `pets.historico` | Histórico com filtros `de`, `ate`, `tipos[]` |
| GET | `/pets/{pet}/resumo.pdf?de=&ate=` | `pets.resumo` | Download do resumo PDF |
| GET | `/cuidados/novo?pet=&tipo=` | `cuidados.create` | Novo registro (pré-preenchível) |
| POST | `/cuidados` | `cuidados.store` | Salvar (com `origem=painel` volta ao painel) |
| GET/PUT/DELETE | `/cuidados/{cuidado}[/editar]` | `cuidados.edit/update/destroy` | Editar/excluir registro |
| resource (sem show) | `/lembretes`, `/lembretes/novo`, `/lembretes/{lembrete}/editar` | `lembretes.*` | CRUD de lembretes |
| POST | `/lembretes/{lembrete}/concluir` | `lembretes.concluir` | Concluir a próxima ocorrência antes do horário |
| POST | `/ocorrencias/{ocorrencia}/concluir` | `ocorrencias.concluir` | Concluir uma ocorrência vencida |
| GET/PUT/DELETE | `/conta` | `conta.edit/update/destroy` | Minha conta / excluir conta |
| PUT | `/conta/senha` | `conta.senha` | Trocar senha |
| GET | `/up` | | Health check do Laravel |

Sem pets cadastrados, as telas de novo cuidado e novo lembrete redirecionam para o cadastro de pet.

## Regras de validação

| Onde | Regra |
|---|---|
| Senha (RNF-002) | Mínimo 8 caracteres, com pelo menos uma letra e um número (`Password::defaults` no `AppServiceProvider`); sempre gravada como hash |
| Cadastro (RF-001) | Nome até 120, e-mail único ("E-mail já cadastrado."), senha confirmada, aceite obrigatório dos termos |
| Login (RF-002, RNF-005) | Mensagem genérica "E-mail ou senha inválidos."; após 5 falhas para o mesmo e-mail, bloqueia por 15 minutos |
| Redefinição (RF-003) | Link válido por 60 minutos e de uso único; a resposta é igual para e-mails cadastrados ou não |
| Pet (RF-004, RN-007, RN-008) | Nome e espécie obrigatórios; nascimento não pode ser futuro; peso > 0, até 9999, máx. 2 casas (aceita vírgula); foto JPG/PNG até 5 MB |
| Exclusão de pet (RF-005) | Exige marcar a caixa de confirmação; apaga foto, registros e lembretes (RN-006) |
| Cuidado (RF-006, RN-003, RN-007) | Pet precisa ser do próprio tutor; data/hora não pode ser futura (vazia = agora); peso obrigatório no tipo peso; medicamento e dose obrigatórios na medicação; campos de outro tipo são descartados |
| Lembrete (RF-010, RN-004) | Primeira ocorrência no futuro (na edição, só se for alterada); intervalo de 1 a 24 h no tipo "horas"; término ≥ dia da primeira ocorrência; lembrete único não tem término |
| Histórico / PDF | `ate` ≥ `de`; o PDF exige as duas datas |
| Exclusão de conta (RF-013, RN-010) | Exige a senha atual; remove pets, fotos, registros e lembretes |
| Troca de senha | Exige a senha atual |

## Segurança e controle de acesso

- **Autenticação**: sessão no banco, expira após 120 minutos sem atividade; sessão regenerada no login e invalidada no logout.
- **Autorização** (RN-001, RNF-003): cada Policy tem a habilidade `gerenciar` e só libera o dono do pet. Para qualquer outra conta a resposta é **404** (`denyAsNotFound`), sem revelar que o recurso existe. As listas só consultam dados do usuário logado.
- **HTTPS** (RNF-004): em produção, `ForcarHttps` redireciona com 301 e o `AppServiceProvider` força `https` nas URLs geradas. `trustProxies(at: '*')` para hospedagens atrás de proxy.
- **CSRF** padrão do Laravel em todos os formulários (página 419 personalizada).
- **Privacidade**: o e-mail de lembrete leva apenas nome do tutor, nome do pet, título e horário (DRS 5.2); há página de política de privacidade e aceite registrado em `termos_aceitos_em`.

## Front-end e acessibilidade

- Blade puro, sem framework JS e sem etapa de build. Tudo funciona sem JavaScript.
- `public/js/app.js` faz só duas coisas: mostra/esconde campos dependentes via `data-depende="campo:valor1,valor2"` (ex.: campos de peso/medicação, intervalo de horas) e pede confirmação em formulários com `data-confirmar="..."`.
- `public/css/app.css` define os design tokens em `:root`: fundo `#F2F5F1`, tinta `#1D2B3A`, verde "pinho" `#24594F` (cor principal), amarelo "sol" `#F4C542` (destaque) e vermelho de alerta `#B42318`; raios de 8/14/22 px; largura máxima de 1080 px.
- Fontes escolhidas pela legibilidade (Atkinson Hyperlegible) e caráter (Bricolage Grotesque).
- Componentes Blade: `<x-avatar>` (foto ou inicial do pet), `<x-erro>` (mensagem de validação do campo), `<x-icone>`.
- Páginas de erro próprias para 403, 404, 419 e 500.

## Testes automatizados

```bash
php artisan test      # ou: composer test
```

São **44 testes de funcionalidade (234 asserções)**, nomeados pelos critérios de aceite e requisitos do DRS (ex.: `test_ca_004_2_email_enviado_com_atraso_maximo_de_5_minutos`). Eles rodam em um banco SQLite em memória, sem mexer nos seus dados. Última execução: todos passando.

| Arquivo | Testes | O que verifica |
|---|---|---|
| `tests/Feature/AutenticacaoTest.php` | 10 | US-001, RF-001 a RF-003, RNF-002, RNF-005 |
| `tests/Feature/PetTest.php` | 6 | US-002, RF-004, RF-005, RN-006, RN-008 |
| `tests/Feature/CuidadoTest.php` | 7 | US-003, RF-006, RF-007, RN-003, RN-007 |
| `tests/Feature/LembreteTest.php` | 10 | US-004, RF-010 a RF-012, RNF-009, RN-004, RN-005 |
| `tests/Feature/HistoricoTest.php` | 4 | US-005, RF-008, RF-009 |
| `tests/Feature/AcessoTest.php` | 4 | US-006, RNF-003, RN-001 |
| `tests/Feature/ContaTest.php` | 3 | RF-013, RN-010 |

## Onde cada requisito está no código

| Requisito | Implementação |
|---|---|
| RF-001 Cadastrar conta | `app/Http/Controllers/Auth/RegisterController.php` |
| RF-002 Autenticar / RNF-005 Limite de tentativas | `app/Http/Controllers/Auth/LoginController.php` |
| RF-003 Redefinir senha | `app/Http/Controllers/Auth/PasswordResetController.php`, e-mail em `app/Providers/AppServiceProvider.php` |
| RF-004 / RF-005 Pets | `app/Http/Controllers/PetController.php`, `app/Http/Requests/PetRequest.php` |
| RF-006 / RF-007 Registros de cuidado | `app/Http/Controllers/CuidadoController.php`, `app/Http/Requests/CuidadoRequest.php` |
| RF-008 / RF-009 Histórico e resumo PDF | `app/Http/Controllers/HistoricoController.php`, `resources/views/historico/resumo-pdf.blade.php` |
| RF-010 a RF-012 Lembretes | `app/Http/Controllers/LembreteController.php`, `app/Services/LembreteService.php`, `app/Console/Commands/ProcessarLembretes.php` |
| RF-013 Excluir conta | `app/Http/Controllers/ContaController.php` |
| RNF-002 Senhas (hash bcrypt, mín. 8, letra e número) | `app/Models/User.php`, `AppServiceProvider` (`Password::defaults`) |
| RNF-003 Controle de acesso | `routes/web.php` (middleware `auth`), `app/Policies/*` |
| RNF-004 HTTPS em produção | `app/Http/Middleware/ForcarHttps.php`, `AppServiceProvider` |
| RNF-006 a RNF-008 Usabilidade, telas e acessibilidade | `resources/views/*`, `public/css/app.css` |
| RNF-009 Atraso máximo de 5 min nos avisos | `routes/console.php` (a cada minuto), `LembreteService::notificarPendentes` |
| RN-001 a RN-010 Regras de negócio | validações em `app/Http/Requests/*` e regras em `app/Services/LembreteService.php` |

## Dados de demonstração

`php artisan migrate --seed` (ou `php artisan db:seed`) cria:

- **Tutor**: Israel Siqueira Miranda — `tutor@exemplo.com` / `senha123`
- **Thor**: cão SRD, macho, ~4 anos, 14,2 kg, alergia a frango
- **Luna**: gata siamesa, fêmea, "2 anos" (idade aproximada), 3,85 kg
- **10 registros** de cuidado espalhados nas últimas semanas (ração, passeio, Apoquel, pesagens, vacina V10, vermífugo, consulta, observação etc.)
- **3 lembretes**: Apoquel a cada 12 h começando em 40 minutos (até daqui a 10 dias), "Ração úmida" diária da Luna já vencida há 2 horas (aparece como vencida no painel) e vermífugo mensal do Thor daqui a 25 dias

As datas são relativas ao momento do seed, então rode o seed de novo para "renovar" a demonstração (`php artisan migrate:fresh --seed`).

## Publicação (produção)

1. No `.env`: `APP_ENV=production`, `APP_DEBUG=false` e `APP_URL` com `https://`.
2. `composer install --no-dev --optimize-autoloader` e `php artisan migrate --force`.
3. `php artisan storage:link` para as fotos dos pets.
4. Configure um SMTP real em `MAIL_*`.
5. Agende no cron do servidor: `* * * * * cd /caminho/do/projeto && php artisan schedule:run >> /dev/null 2>&1`
6. Em produção, o sistema redireciona todo acesso HTTP para HTTPS (RNF-004).

As fontes (Atkinson Hyperlegible e Bricolage Grotesque) são carregadas do Google Fonts. Sem internet, o sistema usa as fontes do próprio computador.

## Convenções do projeto

- **Nomes em português** no domínio: models, colunas, métodos, rotas, views e mensagens (`Cuidado`, `realizado_em`, `pendenciasDoPainel`, `/esqueci-a-senha`). Partes herdadas do Laravel (`users.name`, `password`) seguem em inglês.
- **Rastreabilidade com o DRS**: comentários e nomes de testes citam o requisito (RF, RNF, RN, US, CA) que implementam.
- **Lógica de negócio fora do controller**: validação em Form Requests (com `prepareForValidation` para aceitar vírgula no peso e preencher a data atual), regras de lembrete no `LembreteService`, autorização nas Policies (`Gate::authorize('gerenciar', ...)`).
- **Exclusões em cascata no banco**; fotos removidas no evento `deleting` do `Pet`.
- Formatação: Laravel Pint (`vendor/bin/pint`) e `.editorconfig`.
