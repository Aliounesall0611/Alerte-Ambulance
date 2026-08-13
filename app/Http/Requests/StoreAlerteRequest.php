<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAlerteRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user
            && $user->is_active
            && (
                $user->isEtudiant()
                || $user->isAdmin()
            );
    }

    public function rules(): array
    {
        return [
            'victime_etudiant_id' => [
                'nullable',
                'integer',
                'exists:etudiants,id',
            ],

            'victime_type' => [
                'nullable',
                'string',
                Rule::in([
                    'soi_meme',
                    'autre_etudiant',
                    'autre',
                ]),
            ],

            'victime_nom' => [
                'nullable',
                'string',
                'max:150',
            ],

            'victime_prenom' => [
                'nullable',
                'string',
                'max:150',
            ],

            'type_urgence' => [
                'required',
                'string',
                Rule::in([
                    'malaise',
                    'accident',
                    'traumatisme',
                    'difficulte_respiratoire',
                    'perte_connaissance',
                    'douleur',
                    'saignement',
                    'convulsion',
                    'autre',
                ]),
            ],

            'description_etat' => [
                'required',
                'string',
                'min:5',
                'max:2000',
            ],

            'premiers_soins' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'niveau_signale' => [
                'required',
                Rule::in([
                    'normale',
                    'elevee',
                    'critique',
                ]),
            ],

            'localisation' => [
                'required',
                'string',
                'max:255',
            ],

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

            'telephone_contact' => [
                'nullable',
                'string',
                'max:20',
            ],

            'point_rdv' => [
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'type_urgence.required' =>
                'Veuillez sélectionner le type d’urgence.',

            'description_etat.required' =>
                'Veuillez décrire l’état de la victime.',

            'niveau_signale.required' =>
                'Veuillez indiquer le niveau d’urgence.',

            'localisation.required' =>
                'La localisation est obligatoire.',

            'latitude.required' =>
                'La position GPS est obligatoire.',

            'longitude.required' =>
                'La position GPS est obligatoire.',

            'latitude.between' =>
                'La latitude fournie est invalide.',

            'longitude.between' =>
                'La longitude fournie est invalide.',

            'victime_etudiant_id.exists' =>
                'L’étudiant sélectionné n’existe pas.',
        ];
    }
}