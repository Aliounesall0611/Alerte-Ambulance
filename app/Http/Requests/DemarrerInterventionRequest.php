<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DemarrerInterventionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can(
            'start',
            $this->route('intervention')
        ) ?? false;
    }

    public function rules(): array
    {
        return [];
    }
}