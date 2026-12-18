<?php
declare(strict_types=1);

namespace Bungalows;

final class Annulation
{
    public static function pourcentagePenalite(
        string $arrivee,
        string $dateAnnulation
    ): int {

        $dateArrivee = Dates::lire($arrivee);
        $dateJour = Dates::lire($dateAnnulation);

        if ($dateArrivee === null || $dateJour === null) {
            throw new \InvalidArgumentException("Date invalide.");
        }

        $joursAvant = Dates::ecartJours(
            $dateAnnulation,
            $arrivee
        );

        $hauteSaison = Tarification::estHauteSaison($arrivee);

        if ($hauteSaison) {

            if ($joursAvant >= 28) {
                return 0;
            }

            if ($joursAvant >= 14) {
                return 30;
            }

            if ($joursAvant >= 4) {
                return 70;
            }

            return 100;
        }

        if ($joursAvant >= 14) {
            return 0;
        }

        if ($joursAvant >= 7) {
            return 30;
        }

        if ($joursAvant >= 2) {
            return 70;
        }

        return 100;
    }
}