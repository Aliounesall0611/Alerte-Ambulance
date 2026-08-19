<?php

namespace App\Support;

use Illuminate\Database\ConnectionInterface;
use InvalidArgumentException;

/**
 * Protège les identifiants SQL qui ne peuvent pas utiliser les bindings PDO.
 *
 * Les valeurs métier doivent toujours être transmises avec les méthodes
 * paramétrées d'Eloquent / Query Builder. Cette classe ne concerne que les
 * noms de colonnes nécessaires aux expressions SQL internes.
 */
final class SafeSqlIdentifier
{
    /**
     * Valide un nom de colonne contre une liste blanche puis l'échappe avec
     * la grammaire propre au moteur SQL actif.
     *
     * @param  array<int, string>  $allowed
     */
    public static function column(
        ConnectionInterface $connection,
        string $column,
        array $allowed
    ): string {
        if (!in_array($column, $allowed, true)) {
            throw new InvalidArgumentException(
                'Identifiant SQL non autorisé.'
            );
        }

        return $connection
            ->getQueryGrammar()
            ->wrap($column);
    }
}
