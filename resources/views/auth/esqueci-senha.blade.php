@extends('layouts.acesso', ['titulo' => 'Esqueci minha senha'])

@section('conteudo')
    <h1>Esqueci minha senha</h1>
    <p class="texto-suave">Informe o e-mail da sua conta. Vamos enviar um link para você criar uma nova senha.</p>

    <form class="formulario" method="POST" action="{{ route('password.email') }}" novalidate>
        @csrf
        <div class="campo">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus
                   @error('email') aria-invalid="true" aria-describedby="erro-email" @enderror>
            <x-erro campo="email" />
        </div>
        <button type="submit" class="botao botao--largo">Enviar link</button>
    </form>

    <p class="acesso__rodape"><a href="{{ route('login') }}">Voltar para o login</a></p>
@endsection
