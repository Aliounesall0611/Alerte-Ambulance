<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArriverInterventionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can(
            'arrive',
            $this->route('intervention')
        ) ?? false;
    }

    public function rules(): array
    {
        return [];
    }
}