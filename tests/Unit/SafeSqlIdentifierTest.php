<?php

use App\Support\SafeSqlIdentifier;
use Illuminate\Support\Facades\DB;

uses(Tests\TestCase::class);

it('échappe une colonne explicitement autorisée', function () {
    $wrapped = SafeSqlIdentifier::column(
        DB::connection(),
        'date_heure',
        ['date_heure', 'affectee_at']
    );

    expect($wrapped)
        ->toBe('"date_heure"');
});

it('rejette un identifiant SQL injecté', function () {
    SafeSqlIdentifier::column(
        DB::connection(),
        'date_heure); DROP TABLE users; --',
        ['date_heure', 'affectee_at']
    );
})->throws(
    \InvalidArgumentException::class,
    'Identifiant SQL non autorisé.'
);

it('conserve les valeurs de recherche dans les bindings PDO', function () {
    $payload = "%' OR 1=1; DROP TABLE users; --";

    $query = DB::table('users')
        ->whereRaw(
            'LOWER(email) LIKE ?',
            ['%'.strtolower($payload).'%']
        );

    expect($query->toSql())
        ->not->toContain($payload)
        ->and($query->getBindings())
        ->toHaveCount(1)
        ->and($query->getBindings()[0])
        ->toContain('drop table users');
});

it('interdit les exécutions SQL non préparées dans le code applicatif', function () {
    $root = dirname(__DIR__, 2).DIRECTORY_SEPARATOR.'app';
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($root)
    );

    foreach ($iterator as $file) {
        if (!$file->isFile() || $file->getExtension() !== 'php') {
            continue;
        }

        $contents = file_get_contents($file->getPathname());

        expect($contents)
            ->not->toContain('DB::unprepared(');
    }
});
