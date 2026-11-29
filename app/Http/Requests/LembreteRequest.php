<?php

namespace App\Http\Requests;

use App\Enums\Recorrencia;
use App\Enums\TipoCuidado;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

/**
 * RF-010: lembretes.
 * RN-004: primeira ocorrência no futuro; término (se houver) a partir do dia da primeira ocorrência.
 */
class LembreteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $lembrete = $this->route('lembrete');
        $primeira = $this->input('primeira_ocorrencia');

        // Na edição, só exige data futura se a primeira ocorrência for alterada.
        $mudouPrimeira = ! $lembrete
            || ! $primeira
            || strtotime((string) $primeira) === false
            || Carbon::parse($primeira)->format('Y-m-d H:i') !== $lembrete->primeira_ocorrencia->format('Y-m-d H:i');

        $regrasTermino = ['nullable', 'date'];
        if ($primeira && strtotime((string) $primeira) !== false) {
            $regrasTermino[] = 'after_or_equal:' . Carbon::parse($primeira)->toDateString();
        }

        return [
            'pet_id' => ['required', Rule::exists('pets', 'id')->where('user_id', $this->user()->id)],
            'titulo' => ['required', 'string', 'max:120'],
            'tipo' => ['required', Rule::enum(TipoCuidado::class)],
            'primeira_ocorrencia' => array_merge(['required', 'date'], $mudouPrimeira ? ['after:now'] : []),
            'recorrencia' => ['required', Rule::enum(Recorrencia::class)],
            'intervalo_horas' => ['nullable', 'required_if:recorrencia,horas', 'integer', 'between:1,24'],
            'termina_em' => $regrasTermino,
        ];
    }

    public function messages(): array
    {
        return [
            'pet_id.required' => 'Escolha o pet.',
            'pet_id.exists' => 'Escolha um dos seus pets.',
            'primeira_ocorrencia.after' => 'A primeira ocorrência deve ser depois do momento atual.',
            'intervalo_horas.required_if' => 'Informe o intervalo, de 1 a 24 horas.',
            'termina_em.after_or_equal' => 'A data de término deve ser igual ou posterior ao dia da primeira ocorrência.',
        ];
    }

    public function dadosDoLembrete(): array
    {
        $dados = $this->safe()->only(['pet_id', 'titulo', 'tipo', 'primeira_ocorrencia', 'recorrencia', 'intervalo_horas', 'termina_em']);

        if ($dados['recorrencia'] !== Recorrencia::Horas->value) {
            $dados['intervalo_horas'] = null;
        }
        if ($dados['recorrencia'] === Recorrencia::Unica->value) {
            $dados['termina_em'] = null;
        }

        return $dados;
    }
}
