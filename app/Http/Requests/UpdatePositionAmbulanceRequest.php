<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePositionAmbulanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        $ambulance = $this->route('ambulance');

        return $this->user()
            && $ambulance
            && $this->user()->can(
                'updatePosition',
                $ambulance
            );
    }

    public function rules(): array
    {
        return [
            'latitude' => [
                'required',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'required',
                'numeric',
                'between:-180,180',
            ],

            'precision_gps' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'vitesse' => [
                'nullable',
                'numeric',
                'min:0',
                'max:300',
            ],

            'direction' => [
                'nullable',
                'numeric',
                'between:0,360',
            ],

            'intervention_id' => [
                'nullable',
                'integer',
                'exists:interventions,id',
            ],
        ];
    }
}