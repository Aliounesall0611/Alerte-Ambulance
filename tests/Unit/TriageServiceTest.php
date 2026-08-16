<?php

namespace Tests\Unit;

use App\Models\EvaluationTriage;
use App\Services\TriageService;
use Illuminate\Http\Request;
use PHPUnit\Framework\TestCase;

class TriageServiceTest extends TestCase
{
    protected TriageService $triageService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->triageService =
            new TriageService();
    }

    /*
    |--------------------------------------------------------------------------
    | SITUATION NORMALE
    |--------------------------------------------------------------------------
    */

    public function test_situation_normale_donne_priorite_normale(): void
    {
        $resultat =
            $this->evaluer([
                'triage_conscience' =>
                    EvaluationTriage::CONSCIENCE_NORMALE,

                'triage_respiration' =>
                    EvaluationTriage::RESPIRATION_NORMALE,

                'triage_saignement_abondant' =>
                    0,

                'triage_douleur_intense' =>
                    0,

                'triage_traumatisme_majeur' =>
                    0,
            ]);

        $this->assertSame(
            EvaluationTriage::NIVEAU_NORMAL,
            $resultat['niveau_calcule']
        );

        $this->assertSame(
            EvaluationTriage::VERSION_ALGORITHME,
            $resultat['version_algorithme']
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RESPIRATION DIFFICILE
    |--------------------------------------------------------------------------
    */

    public function test_respiration_difficile_donne_priorite_elevee(): void
    {
        $resultat =
            $this->evaluer([
                'triage_conscience' =>
                    EvaluationTriage::CONSCIENCE_NORMALE,

                'triage_respiration' =>
                    EvaluationTriage::RESPIRATION_DIFFICILE,

                'triage_saignement_abondant' =>
                    0,

                'triage_douleur_intense' =>
                    0,

                'triage_traumatisme_majeur' =>
                    0,
            ]);

        $this->assertSame(
            EvaluationTriage::NIVEAU_ELEVE,
            $resultat['niveau_calcule']
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CONSCIENCE ALTÉRÉE
    |--------------------------------------------------------------------------
    */

    public function test_conscience_alteree_donne_priorite_elevee(): void
    {
        $resultat =
            $this->evaluer([
                'triage_conscience' =>
                    EvaluationTriage::CONSCIENCE_ALTEREE,

                'triage_respiration' =>
                    EvaluationTriage::RESPIRATION_NORMALE,

                'triage_saignement_abondant' =>
                    0,

                'triage_douleur_intense' =>
                    0,

                'triage_traumatisme_majeur' =>
                    0,
            ]);

        $this->assertSame(
            EvaluationTriage::NIVEAU_ELEVE,
            $resultat['niveau_calcule']
        );
    }

    /*
    |--------------------------------------------------------------------------
    | INCONSCIENCE
    |--------------------------------------------------------------------------
    */

    public function test_inconscience_donne_priorite_critique(): void
    {
        $resultat =
            $this->evaluer([
                'triage_conscience' =>
                    EvaluationTriage::CONSCIENCE_INCONSCIENTE,

                'triage_respiration' =>
                    EvaluationTriage::RESPIRATION_NORMALE,

                'triage_saignement_abondant' =>
                    0,

                'triage_douleur_intense' =>
                    0,

                'triage_traumatisme_majeur' =>
                    0,
            ]);

        $this->assertSame(
            EvaluationTriage::NIVEAU_CRITIQUE,
            $resultat['niveau_calcule']
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RESPIRATION ABSENTE / ANORMALE
    |--------------------------------------------------------------------------
    */

    public function test_respiration_absente_ou_anormale_donne_priorite_critique(): void
    {
        $resultat =
            $this->evaluer([
                'triage_conscience' =>
                    EvaluationTriage::CONSCIENCE_NORMALE,

                'triage_respiration' =>
                    EvaluationTriage::RESPIRATION_ABSENTE_OU_ANORMALE,

                'triage_saignement_abondant' =>
                    0,

                'triage_douleur_intense' =>
                    0,

                'triage_traumatisme_majeur' =>
                    0,
            ]);

        $this->assertSame(
            EvaluationTriage::NIVEAU_CRITIQUE,
            $resultat['niveau_calcule']
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SAIGNEMENT ABONDANT
    |--------------------------------------------------------------------------
    */

    public function test_saignement_abondant_donne_priorite_critique(): void
    {
        $resultat =
            $this->evaluer([
                'triage_conscience' =>
                    EvaluationTriage::CONSCIENCE_NORMALE,

                'triage_respiration' =>
                    EvaluationTriage::RESPIRATION_NORMALE,

                'triage_saignement_abondant' =>
                    1,

                'triage_douleur_intense' =>
                    0,

                'triage_traumatisme_majeur' =>
                    0,
            ]);

        $this->assertSame(
            EvaluationTriage::NIVEAU_CRITIQUE,
            $resultat['niveau_calcule']
        );

        $this->assertTrue(
            $resultat['saignement_abondant']
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DOULEUR INTENSE
    |--------------------------------------------------------------------------
    */

    public function test_douleur_intense_donne_priorite_elevee(): void
    {
        $resultat =
            $this->evaluer([
                'triage_conscience' =>
                    EvaluationTriage::CONSCIENCE_NORMALE,

                'triage_respiration' =>
                    EvaluationTriage::RESPIRATION_NORMALE,

                'triage_saignement_abondant' =>
                    0,

                'triage_douleur_intense' =>
                    1,

                'triage_traumatisme_majeur' =>
                    0,
            ]);

        $this->assertSame(
            EvaluationTriage::NIVEAU_ELEVE,
            $resultat['niveau_calcule']
        );

        $this->assertTrue(
            $resultat['douleur_intense']
        );
    }

    /*
    |--------------------------------------------------------------------------
    | TRAUMATISME MAJEUR
    |--------------------------------------------------------------------------
    */

    public function test_traumatisme_majeur_donne_priorite_elevee(): void
    {
        $resultat =
            $this->evaluer([
                'triage_conscience' =>
                    EvaluationTriage::CONSCIENCE_NORMALE,

                'triage_respiration' =>
                    EvaluationTriage::RESPIRATION_NORMALE,

                'triage_saignement_abondant' =>
                    0,

                'triage_douleur_intense' =>
                    0,

                'triage_traumatisme_majeur' =>
                    1,
            ]);

        $this->assertSame(
            EvaluationTriage::NIVEAU_ELEVE,
            $resultat['niveau_calcule']
        );

        $this->assertTrue(
            $resultat['traumatisme_majeur']
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LE CRITIQUE DOMINE L'ÉLEVÉ
    |--------------------------------------------------------------------------
    |
    | Exemple :
    |
    | - douleur intense       => élevée
    | - saignement abondant   => critique
    |
    | Le résultat global doit rester critique.
    |
    */

    public function test_un_critere_critique_domine_les_criteres_eleves(): void
    {
        $resultat =
            $this->evaluer([
                'triage_conscience' =>
                    EvaluationTriage::CONSCIENCE_ALTEREE,

                'triage_respiration' =>
                    EvaluationTriage::RESPIRATION_DIFFICILE,

                'triage_saignement_abondant' =>
                    1,

                'triage_douleur_intense' =>
                    1,

                'triage_traumatisme_majeur' =>
                    1,
            ]);

        $this->assertSame(
            EvaluationTriage::NIVEAU_CRITIQUE,
            $resultat['niveau_calcule']
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STRUCTURE DE SORTIE
    |--------------------------------------------------------------------------
    */

    public function test_le_service_retourne_toutes_les_observations_et_la_version(): void
    {
        $resultat =
            $this->evaluer([
                'triage_conscience' =>
                    EvaluationTriage::CONSCIENCE_NORMALE,

                'triage_respiration' =>
                    EvaluationTriage::RESPIRATION_DIFFICILE,

                'triage_saignement_abondant' =>
                    0,

                'triage_douleur_intense' =>
                    1,

                'triage_traumatisme_majeur' =>
                    0,
            ]);

        $this->assertArrayHasKey(
            'conscience',
            $resultat
        );

        $this->assertArrayHasKey(
            'respiration',
            $resultat
        );

        $this->assertArrayHasKey(
            'saignement_abondant',
            $resultat
        );

        $this->assertArrayHasKey(
            'douleur_intense',
            $resultat
        );

        $this->assertArrayHasKey(
            'traumatisme_majeur',
            $resultat
        );

        $this->assertArrayHasKey(
            'niveau_calcule',
            $resultat
        );

        $this->assertArrayHasKey(
            'version_algorithme',
            $resultat
        );

        $this->assertSame(
            EvaluationTriage::CONSCIENCE_NORMALE,
            $resultat['conscience']
        );

        $this->assertSame(
            EvaluationTriage::RESPIRATION_DIFFICILE,
            $resultat['respiration']
        );

        $this->assertTrue(
            $resultat['douleur_intense']
        );

        $this->assertSame(
            EvaluationTriage::VERSION_ALGORITHME,
            $resultat['version_algorithme']
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER
    |--------------------------------------------------------------------------
    */

    private function evaluer(
        array $donnees
    ): array {
        $request =
            Request::create(
                '/triage-test',
                'POST',
                $donnees
            );

        return $this
            ->triageService
            ->evaluer(
                $request
            );
    }
}