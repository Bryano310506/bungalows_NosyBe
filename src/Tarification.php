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

    public static function pourcentageSaison(string $nuit): int
    {
        $date = Dates::lire($nuit);

        if ($date === null) {
            return 100;
        }

        $jourAnnee = $date->format('m-d');

        if (self::estHauteSaison($nuit)) {
            return 150;
        }

        if (
            ($jourAnnee >= '05-01' && $jourAnnee <= '07-14')
            || ($jourAnnee >= '09-16' && $jourAnnee <= '11-30')
        ) {
            return 120;
        }

        return 100;
    }

    public static function prixNuit(int $prixBase, string $nuit): int
    {
        $date = Dates::lire($nuit);

        if ($date === null) {
            return 0;
        }

        $pourcentageSaison = self::pourcentageSaison($nuit);

        $pourcentageWeekend = in_array((int) $date->format('N'), [5, 6])
            ? 120
            : 100;

        $prix = $prixBase * $pourcentageSaison * $pourcentageWeekend / 10000;

        return (int) round($prix, 0, PHP_ROUND_HALF_UP);
    }

     public static function calculer(
        int $prixBase,
        string $arrivee,
        string $depart
    ): array {
        $detail = [];
        $sousTotal = 0;

        $nuits = Dates::nuits($arrivee, $depart);

        foreach ($nuits as $nuit) {
            $prix = self::prixNuit($prixBase, $nuit);

            $detail[] = [$nuit, $prix];
            $sousTotal += $prix;
        }

        return [
            'detail' => $detail,
            'sous_total' => $sousTotal,
            'nombre_nuits' => count($nuits)
        ];
    }

        public static function minimumNuits(array $nuits): int
    {
        $hauteSaison = false;
        $periodeNoel = false;

        foreach ($nuits as $nuit) {
            $date = Dates::lire($nuit);

            if ($date === null) {
                continue;
            }

            $jourAnnee = $date->format('m-d');

            if (self::estHauteSaison($nuit)) {
                $hauteSaison = true;
            }

            if ($jourAnnee >= '12-24' || $jourAnnee <= '01-01') {
                $periodeNoel = true;
            }
        }

        if ($periodeNoel) {
            return 5;
        }

        if ($hauteSaison) {
            return 3;
        }

        return 1;
    }
}