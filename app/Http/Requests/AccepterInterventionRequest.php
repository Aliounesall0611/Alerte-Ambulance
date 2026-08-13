<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AccepterInterventionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $intervention = $this->route('intervention');

        return $this->user()
            && $intervention
            && $this->user()->can(
                'accept',
                $intervention
            );
    }

    public function rules(): array
    {
        return [];
    }
}