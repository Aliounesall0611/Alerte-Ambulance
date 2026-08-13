<?php

namespace App\Services;

use App\Models\Ambulance;
use App\Models\Intervention;
use App\Models\PositionAmbulance;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class TrackingService
{
    public function __construct(
        protected AuditService $auditService
    ) {
    }

    public function mettreAJourPosition(
        Ambulance $ambulance,
        float $latitude,
        float $longitude,
        ?float $precisionGps = null,
        ?float $vitesse = null,
        ?float $direction = null,
        ?Intervention $intervention = null,
        ?User $user = null
    ): PositionAmbulance {
        $this->validerCoordonnees(
            $latitude,
            $longitude
        );

        if (
            $intervention
            && $intervention->ambulance_id
                !== $ambulance->id
        ) {
            throw new RuntimeException(
                'Cette intervention n’appartient pas à cette ambulance.'
            );
        }

        return DB::transaction(function () use (
            $ambulance,
            $latitude,
            $longitude,
            $precisionGps,
            $vitesse,
            $direction,
            $intervention,
            $user
        ) {
            $position = PositionAmbulance::create([
                'ambulance_id' =>
                    $ambulance->id,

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
                    now(),
            ]);

            $ambulance->update([
                'latitude' =>
                    $latitude,

                'longitude' =>
                    $longitude,

                'position_updated_at' =>
                    now(),
            ]);

            return $position;
        });
    }

    public function dernierePosition(
        Ambulance $ambulance
    ): ?PositionAmbulance {
        return $ambulance
            ->positions()
            ->latest('recorded_at')
            ->first();
    }

    protected function validerCoordonnees(
        float $latitude,
        float $longitude
    ): void {
        if (
            $latitude < -90
            || $latitude > 90
        ) {
            throw new RuntimeException(
                'Latitude invalide.'
            );
        }

        if (
            $longitude < -180
            || $longitude > 180
        ) {
            throw new RuntimeException(
                'Longitude invalide.'
            );
        }
    }
}