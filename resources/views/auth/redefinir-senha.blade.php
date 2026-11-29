@extends('layouts.acesso', ['titulo' => 'Nova senha'])

@section('conteudo')
    <h1>Criar nova senha</h1>

    <form class="formulario" method="POST" action="{{ route('password.update') }}" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="campo">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" required
                   @error('email') aria-invalid="true" aria-describedby="erro-email" @enderror>
            <x-erro campo="email" />
        </div>
        <div class="campo">
            <label for="password">Nova senha</label>
            <input id="password" name="password" type="password" autocomplete="new-password" required autofocus
                   aria-describedby="ajuda-senha @error('password') erro-password @enderror"
                   @error('password') aria-invalid="true" @enderror>
            <p class="campo__ajuda" id="ajuda-senha">Mínimo de 8 caracteres, com pelo menos uma letra e um número.</p>
            <x-erro campo="password" />
        </div>
        <div class="campo">
            <label for="password_confirmation">Confirme a nova senha</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
        </div>
        <button type="submit" class="botao botao--largo">Salvar nova senha</button>
    </form>
@endsection
