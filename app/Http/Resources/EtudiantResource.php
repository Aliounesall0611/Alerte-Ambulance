<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EtudiantResource extends JsonResource
{
    public function toArray(
        Request $request
    ): array {
        $viewer =
            $request->user();

        $isAdmin =
            $viewer?->isAdmin()
            ?? false;

        $isOwner =
            $viewer
            &&
            (int) $viewer->id
            ===
            (int) $this->user_id;

        $canSeePrivateData =
            $isAdmin
            ||
            $isOwner;

        return [
            'id' =>
                $this->id,

            'nom' =>
                $this->nom,

            'prenom' =>
                $this->prenom,

            'code_permanent' =>
                $this->when(
                    $canSeePrivateData,
                    $this->code_permanent
                ),

            'classe' =>
                $this->classe,

            'filiere' =>
                $this->filiere,

            'date_naissance' =>
                $this->when(
                    $canSeePrivateData,
                    $this->date_naissance
                        ?->toDateString()
                ),

            'lieu_naissance' =>
                $this->when(
                    $canSeePrivateData,
                    $this->lieu_naissance
                ),

            'adresse' =>
                $this->when(
                    $canSeePrivateData,
                    $this->adresse
                ),

            'contact_urgence' =>
                $this->when(
                    $canSeePrivateData,
                    $this->contact_urgence
                ),

            /*
             * Les colonnes email / téléphone du profil
             * métier sont conservées pour compatibilité.
             */
            'email' =>
                $this->when(
                    $canSeePrivateData,
                    $this->email
                ),

            'telephone' =>
                $this->when(
                    $canSeePrivateData,
                    $this->telephone
                ),

            'user' =>
                UserResource::make(
                    $this->whenLoaded(
                        'user'
                    )
                ),

            'created_at' =>
                $this->when(
                    $isAdmin,
                    $this->created_at
                        ?->toIso8601String()
                ),

            'updated_at' =>
                $this->when(
                    $isAdmin,
                    $this->updated_at
                        ?->toIso8601String()
                ),
        ];
    }
}