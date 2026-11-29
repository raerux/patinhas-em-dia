@extends('layouts.acesso', ['titulo' => 'Criar conta'])

@section('conteudo')
    <h1>Criar conta</h1>
    <p class="texto-suave">Leva um minuto. Depois é só cadastrar seus pets.</p>

    <form class="formulario" method="POST" action="{{ route('register') }}" novalidate>
        @csrf
        <div class="campo">
            <label for="name">Nome</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required autofocus
                   @error('name') aria-invalid="true" aria-describedby="erro-name" @enderror>
            <x-erro campo="name" />
        </div>
        <div class="campo">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required
                   @error('email') aria-invalid="true" aria-describedby="erro-email" @enderror>
            <x-erro campo="email" />
        </div>
        <div class="campo">
            <label for="password">Senha</label>
            <input id="password" name="password" type="password" autocomplete="new-password" required
                   aria-describedby="ajuda-senha @error('password') erro-password @enderror"
                   @error('password') aria-invalid="true" @enderror>
            <p class="campo__ajuda" id="ajuda-senha">Mínimo de 8 caracteres, com pelo menos uma letra e um número.</p>
            <x-erro campo="password" />
        </div>
        <div class="campo">
            <label for="password_confirmation">Confirme a senha</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
        </div>
        <div class="campo">
            <label class="caixa">
                <input type="checkbox" name="termos" value="1" @checked(old('termos')) required
                       @error('termos') aria-invalid="true" aria-describedby="erro-termos" @enderror>
                <span>Li e aceito o <a href="{{ route('privacidade') }}" target="_blank">termo de uso e a política de privacidade</a>.</span>
            </label>
            <x-erro campo="termos" />
        </div>
        <button type="submit" class="botao botao--largo">Criar conta</button>
    </form>

    <p class="acesso__rodape">Já tem conta? <a href="{{ route('login') }}">Entrar</a></p>
@endsection
