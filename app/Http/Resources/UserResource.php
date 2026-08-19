<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(
        Request $request
    ): array {
        $viewer =
            $request->user();

        $isSelf =
            $viewer
            &&
            (int) $viewer->id
            ===
            (int) $this->id;

        $isAdmin =
            $viewer?->isAdmin()
            ?? false;

        return [
            /*
            |--------------------------------------------------------------------------
            | IDENTITÉ PUBLIQUE INTERNE
            |--------------------------------------------------------------------------
            */

            'id' =>
                $this->id,

            'name' =>
                $this->name,

            'role' =>
                $this->role,

            /*
            |--------------------------------------------------------------------------
            | DONNÉES PERSONNELLES
            |--------------------------------------------------------------------------
            |
            | L'e-mail et le téléphone ne sont retournés que :
            |
            | - au propriétaire du compte ;
            | - à un administrateur.
            |
            */

            'email' =>
                $this->when(
                    $isSelf || $isAdmin,
                    $this->email
                ),

            'telephone' =>
                $this->when(
                    $isSelf || $isAdmin,
                    $this->telephone
                ),

            /*
            |--------------------------------------------------------------------------
            | ÉTAT DU COMPTE
            |--------------------------------------------------------------------------
            */

            'is_active' =>
                $this->when(
                    $isSelf || $isAdmin,
                    (bool) $this->is_active
                ),

            'last_login_at' =>
                $this->when(
                    $isSelf || $isAdmin,
                    $this->last_login_at
                        ?->toIso8601String()
                ),

            /*
            |--------------------------------------------------------------------------
            | PHOTO
            |--------------------------------------------------------------------------
            */

            'photo_url' =>
                $this->photo_url,

            /*
            |--------------------------------------------------------------------------
            | PROFIL ÉTUDIANT
            |--------------------------------------------------------------------------
            */

            'etudiant' =>
                $this->whenLoaded(
                    'etudiant',
                    function () use (
                        $isSelf,
                        $isAdmin
                    ) {
                        if (
                            !$isSelf
                            &&
                            !$isAdmin
                        ) {
                            return null;
                        }

                        if (!$this->etudiant) {
                            return null;
                        }

                        return [
                            'id' =>
                                $this
                                    ->etudiant
                                    ->id,

                            'nom' =>
                                $this
                                    ->etudiant
                                    ->nom,

                            'prenom' =>
                                $this
                                    ->etudiant
                                    ->prenom,

                            'code_permanent' =>
                                $this
                                    ->etudiant
                                    ->code_permanent,

                            'classe' =>
                                $this
                                    ->etudiant
                                    ->classe,

                            'filiere' =>
                                $this
                                    ->etudiant
                                    ->filiere,
                        ];
                    }
                ),

            'created_at' =>
                $this->when(
                    $isSelf || $isAdmin,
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