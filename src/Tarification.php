<?php
declare(strict_types=1);

namespace Bungalows;

final class Tarification
{

    public static function estHauteSaison(string $nuit): bool
    {
        $date = Dates::lire($nuit);

        if ($date === null) {
            return false;
        }

        $jourAnnee = $date->format('m-d');

        return (
            ($jourAnnee >= '07-15' && $jourAnnee <= '09-15')
            || $jourAnnee >= '12-15'
            || $jourAnnee <= '01-05'
        );
    }
}