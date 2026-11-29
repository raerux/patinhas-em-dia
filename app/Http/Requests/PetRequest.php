<?php

namespace App\Http\Requests;

use App\Models\Pet;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * RF-004: nome e espécie obrigatórios; demais campos opcionais.
 * RN-007: peso em kg, maior que zero, até 2 casas decimais.
 * RN-008: foto JPG ou PNG com no máximo 5 MB.
 */
class PetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->peso_kg)) {
            $this->merge(['peso_kg' => str_replace(',', '.', trim($this->peso_kg))]);
        }
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:80'],
            'especie' => ['required', Rule::in(Pet::ESPECIES)],
            'raca' => ['nullable', 'string', 'max:80'],
            'sexo' => ['nullable', Rule::in(array_keys(Pet::SEXOS))],
            'data_nascimento' => ['nullable', 'date', 'before_or_equal:today'],
            'idade_aproximada' => ['nullable', 'string', 'max:40'],
            'peso_kg' => ['nullable', 'numeric', 'gt:0', 'max:9999', 'decimal:0,2'],
            'foto' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
            'remover_foto' => ['nullable', 'boolean'],
            'observacoes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'data_nascimento.before_or_equal' => 'A data de nascimento não pode estar no futuro.',
            'foto.mimes' => 'A foto deve estar no formato JPG ou PNG.',
            'foto.max' => 'A foto deve ter no máximo 5 MB.',
            'foto.uploaded' => 'Não foi possível enviar a foto. Ela deve ser JPG ou PNG e ter no máximo 5 MB.',
            'peso_kg.gt' => 'O peso deve ser maior que zero.',
        ];
    }
}
