<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CommencerTransportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can(
            'transport',
            $this->route('intervention')
        ) ?? false;
    }

    public function rules(): array
    {
        return [
            'destination' => [
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }
}