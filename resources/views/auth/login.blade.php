@extends('layouts.acesso', ['titulo' => 'Entrar'])

@section('conteudo')
    <h1>Entrar</h1>
    <p class="texto-suave">Acesse a rotina de cuidados dos seus pets.</p>

    @error('login')
        <div class="aviso aviso--erro" role="alert"><p>{{ $message }}</p></div>
    @enderror

    <form class="formulario" method="POST" action="{{ route('login') }}" novalidate>
        @csrf
        <div class="campo">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus
                   @error('email') aria-invalid="true" aria-describedby="erro-email" @enderror>
            <x-erro campo="email" />
        </div>
        <div class="campo">
            <label for="password">Senha</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required
                   @error('password') aria-invalid="true" aria-describedby="erro-password" @enderror>
            <x-erro campo="password" />
        </div>
        <label class="caixa"><input type="checkbox" name="lembrar" value="1"> Manter conectado neste dispositivo</label>
        <button type="submit" class="botao botao--largo">Entrar</button>
    </form>

    <p class="acesso__rodape">
        <a href="{{ route('password.request') }}">Esqueci minha senha</a><br>
        Ainda não tem conta? <a href="{{ route('register') }}">Criar conta</a>
    </p>
@endsection
