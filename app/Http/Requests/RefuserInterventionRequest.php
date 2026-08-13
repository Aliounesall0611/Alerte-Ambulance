<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RefuserInterventionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $intervention = $this->route('intervention');

        return $this->user()
            && $intervention
            && $this->user()->can(
                'refuse',
                $intervention
            );
    }

    public function rules(): array
    {
        return [
            'motif' => [
                'required',
                'string',
                'min:3',
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'motif.required' =>
                'Le motif du refus est obligatoire.',
        ];
    }
}