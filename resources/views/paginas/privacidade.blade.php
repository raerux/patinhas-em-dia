@extends('layouts.simples', ['titulo' => 'Termo de uso e privacidade'])

@section('conteudo')
    <article class="texto-longo">
        <h1>Termo de uso e política de privacidade</h1>
        <p class="texto-suave">Versão de 14/10/2026. Projeto acadêmico desenvolvido na disciplina de Tópicos Integradores (UNAMA).</p>

        <h2>Para que serve o Patinhas em Dia</h2>
        <p>O Patinhas em Dia ajuda tutores a registrar os cuidados dos seus animais de estimação, consultar o histórico e receber lembretes. O sistema não emite diagnósticos nem recomenda medicamentos ou dosagens: as informações de saúde são registradas como você as informa, conforme orientação do médico-veterinário.</p>

        <h2>Quais dados pessoais coletamos</h2>
        <ul>
            <li>Seu nome e e-mail, usados para identificar a conta, enviar o link de redefinição de senha e, se você permitir, os lembretes por e-mail.</li>
            <li>Sua senha, guardada apenas de forma criptografada (hash), sem possibilidade de leitura.</li>
        </ul>
        <p>Os dados dos pets (nome, espécie, fotos, registros e lembretes) são usados somente para as funções do sistema.</p>

        <h2>Com quem compartilhamos</h2>
        <p>Não vendemos nem compartilhamos seus dados. O único serviço externo é o de envio de e-mail, que recebe seu nome e e-mail, o nome do pet, o título e o horário do lembrete.</p>

        <h2>Seus direitos (LGPD, Lei nº 13.709/2018)</h2>
        <ul>
            <li>Consultar e corrigir seus dados a qualquer momento em Minha conta.</li>
            <li>Desativar os lembretes por e-mail em Minha conta.</li>
            <li>Excluir a conta: seus dados pessoais e todos os pets, registros e lembretes são apagados definitivamente.</li>
        </ul>

        <h2>Segurança</h2>
        <p>O acesso exige login, cada conta vê apenas os próprios dados e, em produção, toda a comunicação usa HTTPS.</p>

        <p><a href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/') }}">Voltar</a></p>
    </article>
@endsection
