<?php

namespace App\Services;

use App\Models\Ambulance;
use App\Models\Intervention;
use App\Models\PositionAmbulance;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class PositionAmbulanceService
{
    /**
     * Enregistre une nouvelle position GPS pour une ambulance.
     */
    public function enregistrer(
        Ambulance $ambulance,
        float $latitude,
        float $longitude,
        ?float $precisionGps = null,
        ?float $vitesse = null,
        ?float $direction = null,
        ?Intervention $intervention = null
    ): PositionAmbulance {
        /*
        |--------------------------------------------------------------------------
        | 1. Valider les coordonnées
        |--------------------------------------------------------------------------
        */

        $this->validerCoordonnees(
            $latitude,
            $longitude
        );

        /*
        |--------------------------------------------------------------------------
        | 2. Valider les autres données GPS
        |--------------------------------------------------------------------------
        */

        if (
            $precisionGps !== null
            && $precisionGps < 0
        ) {
            throw new InvalidArgumentException(
                'La précision GPS ne peut pas être négative.'
            );
        }

        if (
            $vitesse !== null
            && $vitesse < 0
        ) {
            throw new InvalidArgumentException(
                'La vitesse ne peut pas être négative.'
            );
        }

        if (
            $direction !== null
            && (
                $direction < 0
                || $direction > 360
            )
        ) {
            throw new InvalidArgumentException(
                'La direction doit être comprise entre 0 et 360 degrés.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 3. Trouver automatiquement l'intervention active
        |--------------------------------------------------------------------------
        |
        | Si aucune intervention n'est fournie explicitement,
        | on cherche l'intervention active de l'ambulance.
        |
        */

        if (!$intervention) {
            $intervention = $ambulance
                ->interventions()
                ->actives()
                ->latest('affectee_at')
                ->first();
        }

        /*
        |--------------------------------------------------------------------------
        | 4. Vérifier que l'intervention appartient à cette ambulance
        |--------------------------------------------------------------------------
        */

        if (
            $intervention
            &&
            (int) $intervention->ambulance_id
            !==
            (int) $ambulance->id
        ) {
            throw new RuntimeException(
                'Cette intervention n’appartient pas à cette ambulance.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 5. Transaction
        |--------------------------------------------------------------------------
        */

        return DB::transaction(
            function () use (
                $ambulance,
                $latitude,
                $longitude,
                $precisionGps,
                $vitesse,
                $direction,
                $intervention
            ) {
                /*
                |--------------------------------------------------------------------------
                | Verrouiller l'ambulance
                |--------------------------------------------------------------------------
                */

                $ambulanceVerrouillee =
                    Ambulance::query()
                        ->lockForUpdate()
                        ->findOrFail(
                            $ambulance->id
                        );

                $maintenant = now();

                /*
                |--------------------------------------------------------------------------
                | 6. Créer l'historique GPS
                |--------------------------------------------------------------------------
                */

                $position =
                    PositionAmbulance::create([
                        'ambulance_id' =>
                            $ambulanceVerrouillee->id,

                        'intervention_id' =>
                            $intervention?->id,

                        'latitude' =>
                            $latitude,

                        'longitude' =>
                            $longitude,

                        'precision_gps' =>
                            $precisionGps,

                        'vitesse' =>
                            $vitesse,

                        'direction' =>
                            $direction,

                        'recorded_at' =>
                            $maintenant,
                    ]);

                /*
                |--------------------------------------------------------------------------
                | 7. Mettre à jour la dernière position connue
                |--------------------------------------------------------------------------
                */

                $ambulanceVerrouillee
                    ->update([
                        'latitude' =>
                            $latitude,

                        'longitude' =>
                            $longitude,

                        'position_updated_at' =>
                            $maintenant,
                    ]);

                return $position;
            }
        );
    }

    /**
     * Enregistre une position à partir d'un tableau de données.
     */
    public function enregistrerDepuisTableau(
        Ambulance $ambulance,
        array $data
    ): PositionAmbulance {
        return $this->enregistrer(
            ambulance:
                $ambulance,

            latitude:
                (float) $data['latitude'],

            longitude:
                (float) $data['longitude'],

            precisionGps:
                isset($data['precision_gps'])
                    ? (float) $data['precision_gps']
                    : null,

            vitesse:
                isset($data['vitesse'])
                    ? (float) $data['vitesse']
                    : null,

            direction:
                isset($data['direction'])
                    ? (float) $data['direction']
                    : null
        );
    }

    /**
     * Retourne la dernière position enregistrée
     * dans l'historique.
     */
    public function dernierePosition(
        Ambulance $ambulance
    ): ?PositionAmbulance {
        return $ambulance
            ->positions()
            ->recentes()
            ->first();
    }

    /**
     * Vérifie si la dernière position connue
     * de l'ambulance est suffisamment récente.
     */
    public function positionEstRecente(
        Ambulance $ambulance,
        int $minutes = 5
    ): bool {
        if (
            !$ambulance->position_updated_at
        ) {
            return false;
        }

        return $ambulance
            ->position_updated_at
            ->gte(
                now()->subMinutes(
                    $minutes
                )
            );
    }

    /**
     * Vérifie qu'une latitude et une longitude
     * sont valides.
     */
    protected function validerCoordonnees(
        float $latitude,
        float $longitude
    ): void {
        if (
            $latitude < -90
            || $latitude > 90
        ) {
            throw new InvalidArgumentException(
                'La latitude doit être comprise entre -90 et 90.'
            );
        }

        if (
            $longitude < -180
            || $longitude > 180
        ) {
            throw new InvalidArgumentException(
                'La longitude doit être comprise entre -180 et 180.'
            );
        }
    }
}
