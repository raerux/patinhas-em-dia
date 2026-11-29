@extends('layouts.app', ['titulo' => 'Minha conta'])

@section('conteudo')
    <div class="cabecalho-pagina"><h1>Minha conta</h1></div>

    <section class="bloco" aria-labelledby="titulo-dados">
        <h2 id="titulo-dados">Dados e notificações</h2>
        <form class="formulario formulario--duas" method="POST" action="{{ route('conta.update') }}" novalidate>
            @csrf @method('PUT')
            <div class="campo">
                <label for="name">Nome</label>
                <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}" autocomplete="name"
                       @error('name') aria-invalid="true" aria-describedby="erro-name" @enderror>
                <x-erro campo="name" />
            </div>
            <div class="campo">
                <label for="email">E-mail</label>
                <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}" autocomplete="email"
                       @error('email') aria-invalid="true" aria-describedby="erro-email" @enderror>
                <x-erro campo="email" />
            </div>
            <label class="caixa campo--inteiro">
                <input type="checkbox" name="notificar_email" value="1" @checked(old('notificar_email', $user->notificar_email))>
                <span>Receber os lembretes também por e-mail, no horário de cada aviso.</span>
            </label>
            <div class="acoes-form campo--inteiro"><button type="submit" class="botao">Salvar dados</button></div>
        </form>
    </section>

    <section class="bloco" aria-labelledby="titulo-senha">
        <h2 id="titulo-senha">Alterar senha</h2>
        <form class="formulario formulario--duas" method="POST" action="{{ route('conta.senha') }}" novalidate>
            @csrf @method('PUT')
            <div class="campo campo--inteiro">
                <label for="senha_atual">Senha atual</label>
                <input id="senha_atual" name="senha_atual" type="password" autocomplete="current-password" required
                       @error('senha_atual', 'senha') aria-invalid="true" aria-describedby="erro-senha_atual" @enderror>
                <x-erro campo="senha_atual" bag="senha" />
            </div>
            <div class="campo">
                <label for="password">Nova senha</label>
                <input id="password" name="password" type="password" autocomplete="new-password" required
                       aria-describedby="ajuda-senha @error('password', 'senha') erro-password @enderror"
                       @error('password', 'senha') aria-invalid="true" @enderror>
                <p class="campo__ajuda" id="ajuda-senha">Mínimo de 8 caracteres, com pelo menos uma letra e um número.</p>
                <x-erro campo="password" bag="senha" />
            </div>
            <div class="campo">
                <label for="password_confirmation">Confirme a nova senha</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
            </div>
            <div class="acoes-form campo--inteiro"><button type="submit" class="botao botao--secundario">Alterar senha</button></div>
        </form>
    </section>

    <section class="bloco zona-perigo" aria-labelledby="titulo-excluir-conta">
        <h2 id="titulo-excluir-conta">Excluir conta</h2>
        <p>Apaga definitivamente seus dados pessoais, todos os pets, registros e lembretes. Não é possível desfazer.</p>
        <form class="formulario" method="POST" action="{{ route('conta.destroy') }}" novalidate
              data-confirmar="Excluir sua conta e todos os dados? Esta ação não pode ser desfeita.">
            @csrf @method('DELETE')
            <div class="campo" style="max-width:420px">
                <label for="senha_exclusao">Digite sua senha para confirmar</label>
                <input id="senha_exclusao" name="senha_exclusao" type="password" autocomplete="current-password" required
                       @error('senha_exclusao', 'exclusao') aria-invalid="true" aria-describedby="erro-senha_exclusao" @enderror>
                <x-erro campo="senha_exclusao" bag="exclusao" />
            </div>
            <div><button type="submit" class="botao botao--perigo">Excluir minha conta</button></div>
        </form>
    </section>
@endsection
