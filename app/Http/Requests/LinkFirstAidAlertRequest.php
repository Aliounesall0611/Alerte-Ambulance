<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LinkFirstAidAlertRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isEtudiant();
    }

    public function rules(): array
    {
        return ['alerte_id' => ['required', 'integer', 'exists:alertes,id']];
    }
}
