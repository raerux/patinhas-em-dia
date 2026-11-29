<?php

namespace App\Http\Requests;

use App\Enums\TipoCuidado;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * RF-006: registro de cuidado.
 * RN-003: vinculado a um pet do próprio tutor e sem data/hora futura.
 * RN-007: peso maior que zero, em kg, até 2 casas decimais.
 */
class CuidadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $dados = [];
        // Data e hora são pré-preenchidas com o momento atual (registro rápido do painel).
        if (blank($this->realizado_em)) {
            $dados['realizado_em'] = now()->format('Y-m-d H:i');
        }
        if (is_string($this->peso_kg)) {
            $dados['peso_kg'] = str_replace(',', '.', trim($this->peso_kg));
        }
        $this->merge($dados);
    }

    public function rules(): array
    {
        return [
            'pet_id' => ['required', Rule::exists('pets', 'id')->where('user_id', $this->user()->id)],
            'tipo' => ['required', Rule::enum(TipoCuidado::class)],
            'realizado_em' => ['required', 'date', 'before_or_equal:now'],
            'observacao' => ['nullable', 'string', 'max:2000'],
            'peso_kg' => ['nullable', 'required_if:tipo,peso', 'numeric', 'gt:0', 'max:9999', 'decimal:0,2'],
            'medicamento' => ['nullable', 'required_if:tipo,medicacao', 'string', 'max:120'],
            'dose' => ['nullable', 'required_if:tipo,medicacao', 'string', 'max:60'],
        ];
    }

    public function messages(): array
    {
        return [
            'pet_id.required' => 'Escolha o pet.',
            'pet_id.exists' => 'Escolha um dos seus pets.',
            'tipo.required' => 'Escolha o tipo de cuidado.',
            'realizado_em.before_or_equal' => 'Só é possível registrar cuidados já realizados: use uma data e hora até agora.',
            'peso_kg.required_if' => 'Informe o peso em quilogramas.',
            'peso_kg.gt' => 'O peso deve ser maior que zero.',
            'medicamento.required_if' => 'Informe o nome do medicamento.',
            'dose.required_if' => 'Informe a dose administrada.',
        ];
    }

    /** Mantém só os campos que fazem sentido para o tipo escolhido. */
    public function dadosDoCuidado(): array
    {
        $dados = $this->safe()->only(['pet_id', 'tipo', 'realizado_em', 'observacao', 'peso_kg', 'medicamento', 'dose']);
        if ($dados['tipo'] !== TipoCuidado::Peso->value) {
            $dados['peso_kg'] = null;
        }
        if ($dados['tipo'] !== TipoCuidado::Medicacao->value) {
            $dados['medicamento'] = null;
            $dados['dose'] = null;
        }

        return $dados;
    }
}
