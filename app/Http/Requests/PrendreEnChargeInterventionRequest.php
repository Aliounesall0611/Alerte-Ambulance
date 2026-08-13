<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PrendreEnChargeInterventionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can(
            'takeCharge',
            $this->route('intervention')
        ) ?? false;
    }

    public function rules(): array
    {
        return [];
    }
}