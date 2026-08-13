<?php

namespace App\Services;

use App\Models\Alerte;
use App\Models\Etudiant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AlerteService
{
    public function __construct(
        protected DispatchService $dispatchService,
        protected NotificationService $notificationService,
        protected AuditService $auditService
    ) {
    }

    public function creer(
        User $demandeur,
        array $data
    ): Alerte {
        return DB::transaction(function () use (
            $demandeur,
            $data
        ) {
            $victime = $this->determinerVictime(
                $demandeur,
                $data
            );

            if ($demandeur->isEtudiant()) {
                $nombreAlertesActives =
                    Alerte::query()
                        ->where(
                            'demandeur_user_id',
                            $demandeur->id
                        )
                        ->enCours()
                        ->count();

                if ($nombreAlertesActives >= 2) {
                    throw new RuntimeException(
                        'Vous avez déjà plusieurs alertes actives.'
                    );
                }
            }

            $alerte = Alerte::create([
                'reference' =>
                    $this->genererReference(),

                'demandeur_user_id' =>
                    $demandeur->id,

                /*
                 * Compatibilité V1.
                 */
                'etudiant_id' =>
                    $victime?->id
                    ?? $demandeur->etudiant?->id,

                'victime_etudiant_id' =>
                    $victime?->id,

                'victime_type' =>
                    $data['victime_type']
                    ?? ($victime ? 'etudiant' : 'autre'),

                'victime_nom' =>
                    $data['victime_nom']
                    ?? $victime?->nom,

                'victime_prenom' =>
                    $data['victime_prenom']
                    ?? $victime?->prenom,

                'type_urgence' =>
                    $data['type_urgence']
                    ?? 'autre',

                'description_etat' =>
                    $data['description_etat'],

                'premiers_soins' =>
                    $data['premiers_soins']
                    ?? null,

                'localisation' =>
                    $data['localisation'],

                'latitude' =>
                    $data['latitude'],

                'longitude' =>
                    $data['longitude'],

                'precision_gps' =>
                    $data['precision_gps']
                    ?? null,

                'niveau_signale' =>
                    $data['niveau_signale']
                    ?? 'normale',

                /*
                 * Compatibilité V1.
                 */
                'niveau_urgence' =>
                    $data['niveau_signale']
                    ?? 'normale',

                'telephone_contact' =>
                    $data['telephone_contact']
                    ?? $demandeur->telephone,

                'point_rdv' =>
                    $data['point_rdv']
                    ?? null,

                /*
                 * Encore statut V1 pendant la transition.
                 */
                'statut' =>
                    'envoyee',

                'date_heure' =>
                    now(),
            ]);

            $this->auditService->enregistrer(
                action: 'alerte_creee',
                entityType: 'alerte',
                entityId: $alerte->id,
                newValues: [
                    'reference' => $alerte->reference,
                    'demandeur_user_id' =>
                        $demandeur->id,
                    'niveau_signale' =>
                        $alerte->niveau_signale,
                ],
                user: $demandeur
            );

            /*
             * Le dispatch est exécuté immédiatement.
             *
             * Plus tard, on pourra l'envoyer dans une Queue.
             */
            $intervention =
                $this->dispatchService
                    ->dispatcher($alerte);

            if (!$intervention) {
                /*
                 * Il n'y a pas de colonne statut V2 exploitable
                 * pour l'instant. On conserve simplement l'alerte.
                 *
                 * Le futur moteur pourra la re-dispatcher.
                 */
            }

            return $alerte->refresh();
        });
    }

    protected function determinerVictime(
        User $demandeur,
        array $data
    ): ?Etudiant {
        if (!empty($data['victime_etudiant_id'])) {
            return Etudiant::findOrFail(
                $data['victime_etudiant_id']
            );
        }

        if ($demandeur->isEtudiant()) {
            return $demandeur->etudiant;
        }

        return null;
    }

    protected function genererReference(): string
    {
        do {
            $reference =
                'ALT-' .
                now()->format('Ymd') .
                '-' .
                strtoupper(
                    substr(
                        bin2hex(random_bytes(4)),
                        0,
                        8
                    )
                );
        } while (
            Alerte::where(
                'reference',
                $reference
            )->exists()
        );

        return $reference;
    }
}