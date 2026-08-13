<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TerminerInterventionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can(
            'complete',
            $this->route('intervention')
        ) ?? false;
    }

    public function rules(): array
    {
        return [];
    }
}