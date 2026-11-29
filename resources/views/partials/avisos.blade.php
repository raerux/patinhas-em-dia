@if (session('status'))
    <div class="aviso" role="status">
        <x-icone nome="check" />
        <p>{{ session('status') }}</p>
    </div>
@endif
@if ($errors->has('lembrete'))
    <div class="aviso aviso--erro" role="alert"><p>{{ $errors->first('lembrete') }}</p></div>
@endif
