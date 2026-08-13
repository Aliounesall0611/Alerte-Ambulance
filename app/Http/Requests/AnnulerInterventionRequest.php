<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AnnulerInterventionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can(
            'cancel',
            $this->route('intervention')
        ) ?? false;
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
}