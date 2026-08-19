<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StatisticsExcelExportService
{
    private const NAVY = '172033';
    private const RED = 'DC2626';
    private const LIGHT_RED = 'FEE2E2';
    private const SLATE = '475569';
    private const LIGHT = 'F8FAFC';
    private const BORDER = 'E2E8F0';
    private const WHITE = 'FFFFFF';

    public function build(array $stats, Carbon $generatedAt): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()
            ->setCreator(config('app.name'))
            ->setTitle('Rapport statistique des urgences ambulancières')
            ->setSubject('Indicateurs opérationnels')
            ->setDescription('Rapport généré automatiquement depuis l’application.');

        $summary = $spreadsheet->getActiveSheet();
        $summary->setTitle('Synthèse');
        $this->buildSummary($summary, $stats, $generatedAt);

        $this->buildAlerts(
            $spreadsheet->createSheet()->setTitle('Alertes'),
            $stats['alertes']
        );
        $this->buildInterventions(
            $spreadsheet->createSheet()->setTitle('Interventions'),
            $stats['interventions']
        );
        $this->buildResources(
            $spreadsheet->createSheet()->setTitle('Ressources'),
            $stats
        );
        $this->buildRankings(
            $spreadsheet->createSheet()->setTitle('Classements'),
            $stats
        );

        $spreadsheet->setActiveSheetIndex(0);

        return $spreadsheet;
    }

    private function buildSummary(
        Worksheet $sheet,
        array $stats,
        Carbon $generatedAt
    ): void {
        $this->title(
            $sheet,
            'Rapport statistique - Urgences ambulancières',
            'Généré le '.$generatedAt->format('d/m/Y à H:i'),
            'A1:H1'
        );

        $sheet->fromArray([
            ['INDICATEUR', 'VALEUR', '', 'INDICATEUR', 'VALEUR'],
            ['Alertes totales', $stats['alertes']['total'], '', 'Interventions totales', $stats['interventions']['total']],
            ['Alertes en cours', $stats['alertes']['en_cours'], '', 'Interventions actives', $stats['interventions']['actives']],
            ['Alertes critiques actives', $stats['alertes']['critiques_actives'], '', 'Interventions terminées', $stats['interventions']['terminees']],
            ['Ambulances disponibles au dispatch', $stats['ambulances']['disponibles_dispatch'], '', 'Étudiants actifs', $stats['etudiants']['actifs']],
            ['Ambulanciers en service', $stats['ambulanciers']['en_service'], '', 'Alertes aujourd’hui', $stats['alertes']['aujourdhui']],
        ], '__NULL__', 'A4');

        $this->header($sheet, 'A4:B4');
        $this->header($sheet, 'D4:E4');
        $this->metricBlock($sheet, 'A5:B9');
        $this->metricBlock($sheet, 'D5:E9');

        $sheet->setCellValue('A12', 'TEMPS MOYENS');
        $sheet->mergeCells('A12:E12');
        $this->sectionHeader($sheet, 'A12:E12');
        $times = $stats['temps_moyen'];
        $sheet->fromArray([
            ['Délai', 'Minutes'],
            ['Dispatch', $times['dispatch'] ?? null],
            ['Mission', $times['mission'] ?? null],
            ['Cycle total', $times['total'] ?? null],
            ['Interventions analysées', $times['nombre'] ?? 0],
        ], '__NULL__', 'A13');
        $this->header($sheet, 'A13:B13');
        $sheet->getStyle('B14:B16')->getNumberFormat()->setFormatCode('0.00 "min"');

        $sheet->setCellValue('A20', 'Document confidentiel - usage administratif interne.');
        $sheet->mergeCells('A20:H20');
        $sheet->getStyle('A20')->getFont()->setItalic(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color(self::SLATE));

        $sheet->getColumnDimension('A')->setWidth(34);
        $sheet->getColumnDimension('B')->setWidth(17);
        $sheet->getColumnDimension('C')->setWidth(5);
        $sheet->getColumnDimension('D')->setWidth(34);
        $sheet->getColumnDimension('E')->setWidth(17);
        $sheet->getColumnDimension('F')->setWidth(4);
        $sheet->getColumnDimension('G')->setWidth(4);
        $sheet->getColumnDimension('H')->setWidth(4);
        $this->finishSheet($sheet, 'A1:H20');
    }

    private function buildAlerts(Worksheet $sheet, array $alerts): void
    {
        $this->title($sheet, 'Analyse des alertes', 'Répartition et évolution', 'A1:H1');
        $this->writeSection($sheet, 4, 'Alertes par statut', ['Statut', 'Nombre'], $alerts['par_statut']->map(fn ($row) => [$row['label'], $row['total']])->all());
        $this->writeSection($sheet, 4, 'Alertes par niveau', ['Niveau', 'Nombre'], $alerts['par_niveau']->map(fn ($row) => [$row['label'], $row['total']])->all(), 'D');
        $this->writeSection($sheet, 17, 'Alertes par jour - 30 derniers jours', ['Date', 'Nombre'], $alerts['par_jour']->map(fn ($row) => [$row['date'], $row['total']])->all());
        $this->writeSection($sheet, 17, 'Alertes par jour de semaine', ['Jour', 'Nombre'], $alerts['par_jour_semaine']->map(fn ($row) => [$row['label'], $row['total']])->all(), 'D');
        $sheet->getColumnDimension('A')->setWidth(24);
        $sheet->getColumnDimension('B')->setWidth(14);
        $sheet->getColumnDimension('C')->setWidth(4);
        $sheet->getColumnDimension('D')->setWidth(24);
        $sheet->getColumnDimension('E')->setWidth(14);
        $this->finishSheet($sheet, 'A1:H55');
    }

    private function buildInterventions(Worksheet $sheet, array $interventions): void
    {
        $this->title($sheet, 'Analyse des interventions', 'Activité opérationnelle', 'A1:H1');
        $this->writeSection($sheet, 4, 'Indicateurs', ['Indicateur', 'Nombre'], [
            ['Total', $interventions['total']],
            ['Actives', $interventions['actives']],
            ['Terminées', $interventions['terminees']],
            ['Refusées', $interventions['refusees']],
            ['Annulées', $interventions['annulees']],
            ['Aujourd’hui', $interventions['aujourdhui']],
        ]);
        $this->writeSection($sheet, 4, 'Répartition par statut', ['Statut', 'Nombre'], $interventions['par_statut']->map(fn ($row) => [$row['label'], $row['total']])->all(), 'D');
        $this->writeSection($sheet, 17, 'Interventions par jour - 30 derniers jours', ['Date', 'Nombre'], $interventions['par_jour']->map(fn ($row) => [$row['date'], $row['total']])->all());
        foreach (['A' => 28, 'B' => 14, 'C' => 4, 'D' => 28, 'E' => 14] as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }
        $this->finishSheet($sheet, 'A1:H55');
    }

    private function buildResources(Worksheet $sheet, array $stats): void
    {
        $this->title($sheet, 'Ressources et disponibilité', 'Ambulances, étudiants et ambulanciers', 'A1:H1');
        $ambulances = $stats['ambulances'];
        $this->writeSection($sheet, 4, 'Ambulances', ['Indicateur', 'Valeur'], [
            ['Total', $ambulances['total']],
            ['Opérationnelles', $ambulances['operationnelles']],
            ['En maintenance', $ambulances['maintenance']],
            ['Hors service', $ambulances['hors_service']],
            ['Disponibles', $ambulances['disponibles']],
            ['En intervention', $ambulances['en_intervention']],
            ['Disponibles au dispatch', $ambulances['disponibles_dispatch']],
            ['Avec GPS', $ambulances['avec_gps']],
            ['Kilométrage moyen', $ambulances['kilometrage_moyen']],
            ['Kilométrage total', $ambulances['total_kilometrage']],
        ]);
        $this->writeSection($sheet, 4, 'Utilisateurs', ['Indicateur', 'Valeur'], [
            ['Étudiants', $stats['etudiants']['total']],
            ['Étudiants actifs', $stats['etudiants']['actifs']],
            ['Étudiants inactifs', $stats['etudiants']['inactifs']],
            ['Inscrits ce mois', $stats['etudiants']['inscrits_mois']],
            ['Ambulanciers', $stats['ambulanciers']['total']],
            ['Ambulanciers actifs', $stats['ambulanciers']['actifs']],
            ['Ambulanciers en service', $stats['ambulanciers']['en_service']],
        ], 'D');
        $this->writeSection($sheet, 20, 'Étudiants par classe', ['Classe', 'Nombre'], $stats['etudiants']['par_classe']->map(fn ($row) => [$row['classe'], $row['total']])->all());
        $this->writeSection($sheet, 20, 'Étudiants par filière', ['Filière', 'Nombre'], $stats['etudiants']['par_filiere']->map(fn ($row) => [$row['filiere'], $row['total']])->all(), 'D');
        foreach (['A' => 30, 'B' => 16, 'C' => 4, 'D' => 30, 'E' => 16] as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }
        $this->finishSheet($sheet, 'A1:H55');
    }

    private function buildRankings(Worksheet $sheet, array $stats): void
    {
        $this->title($sheet, 'Classements opérationnels', 'Top 10 sur l’ensemble des données', 'A1:H1');
        $this->writeSection($sheet, 4, 'Étudiants les plus concernés', ['Nom', 'Code', 'Classe', 'Alertes'], $stats['top_etudiants']->map(fn ($row) => [$row['nom'], $row['code'], $row['classe'] ?? '-', $row['total']])->all());
        $this->writeSection($sheet, 19, 'Ambulances les plus utilisées', ['Immatriculation', 'Marque / modèle', 'Interventions'], $stats['top_ambulances']->map(fn ($row) => [$row['immatriculation'], trim(($row['marque'] ?? '').' '.($row['modele'] ?? '')) ?: '-', $row['total']])->all());
        $this->writeSection($sheet, 34, 'Ambulanciers les plus actifs', ['Nom', 'Interventions', 'Terminées'], $stats['top_ambulanciers']->map(fn ($row) => [$row['nom'], $row['total'], $row['terminees']])->all());
        foreach (['A' => 32, 'B' => 23, 'C' => 20, 'D' => 14] as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }
        $this->finishSheet($sheet, 'A1:H50');
    }

    private function title(Worksheet $sheet, string $title, string $subtitle, string $range): void
    {
        $sheet->mergeCells($range);
        $sheet->setCellValue('A1', $title);
        $sheet->getStyle($range)->applyFromArray([
            'font' => ['bold' => true, 'size' => 18, 'color' => ['rgb' => self::WHITE]],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::NAVY]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(32);
        $sheet->mergeCells('A2:H2');
        $sheet->setCellValue('A2', $subtitle);
        $sheet->getStyle('A2:H2')->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color(self::SLATE))->setItalic(true);
    }

    private function writeSection(Worksheet $sheet, int $row, string $title, array $headers, array $rows, string $startColumn = 'A'): void
    {
        $startIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($startColumn);
        $endColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($startIndex + count($headers) - 1);
        $sheet->mergeCells("{$startColumn}{$row}:{$endColumn}{$row}");
        $sheet->setCellValue("{$startColumn}{$row}", $title);
        $this->sectionHeader($sheet, "{$startColumn}{$row}:{$endColumn}{$row}");
        $sheet->fromArray([$headers], '__NULL__', "{$startColumn}".($row + 1));
        $this->header($sheet, "{$startColumn}".($row + 1).":{$endColumn}".($row + 1));
        if ($rows !== []) {
            $sheet->fromArray($rows, '__NULL__', "{$startColumn}".($row + 2));
            $lastRow = $row + 1 + count($rows);
            $sheet->getStyle("{$startColumn}".($row + 2).":{$endColumn}{$lastRow}")->applyFromArray([
                'borders' => ['bottom' => ['borderStyle' => Border::BORDER_HAIR, 'color' => ['rgb' => self::BORDER]]],
            ]);
        }
    }

    private function header(Worksheet $sheet, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => self::WHITE]],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::SLATE]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
    }

    private function sectionHeader(Worksheet $sheet, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => self::RED]],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::LIGHT_RED]],
        ]);
    }

    private function metricBlock(Worksheet $sheet, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::LIGHT]],
            'borders' => ['bottom' => ['borderStyle' => Border::BORDER_HAIR, 'color' => ['rgb' => self::BORDER]]],
        ]);
        $sheet->getStyle($range)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
    }

    private function finishSheet(Worksheet $sheet, string $printArea): void
    {
        $sheet->setShowGridlines(false);
        $sheet->freezePane('A4');
        $sheet->getPageSetup()
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE)
            ->setFitToWidth(1)
            ->setFitToHeight(0)
            ->setPrintArea($printArea);
        $sheet->getPageMargins()->setTop(0.4)->setRight(0.35)->setBottom(0.5)->setLeft(0.35);
        $sheet->getHeaderFooter()
            ->setOddFooter('&L'.config('app.name').'&CConfidentiel&RPage &P / &N');
        $sheet->getStyle($sheet->calculateWorksheetDimension())
            ->getAlignment()
            ->setVertical(Alignment::VERTICAL_CENTER);
    }
}
