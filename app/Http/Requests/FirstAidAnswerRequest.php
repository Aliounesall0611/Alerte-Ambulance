<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FirstAidAnswerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isEtudiant();
    }

    public function rules(): array
    {
        return [
            'answer' => ['required', 'string', 'max:80', Rule::in(array_keys(config('first_aid.answers', [])))],
        ];
    }
}
