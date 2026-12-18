<?php
declare(strict_types=1);

namespace Bungalows;

final class ValidationDemande
{
    public static function valider(
        array $demande,
        int $capacite,
        string $jour
    ): array {

        $erreurs = [];
        $dateArrivee = Dates::lire($demande['arrivee']);
        $dateDepart = Dates::lire($demande['depart']);
        $dateJour = Dates::lire($jour);

        if ($dateJour === null) {
            $erreurs[] = "La date du jour est invalide.";
        }

        if ($dateArrivee === null) {
            $erreurs[] = "La date d'arrivée est invalide.";
        }

        if ($dateDepart === null) {
            $erreurs[] = "La date de départ est invalide.";
        }

        if (
            $dateJour !== null &&
            $dateArrivee !== null &&
            $dateArrivee < $dateJour
        ) {
            $erreurs[] = "La date d'arrivée ne peut pas être dans le passé.";
        }

        if (
            $dateArrivee !== null &&
            $dateDepart !== null
        ) {
            if ($dateDepart <= $dateArrivee) {
                $erreurs[] = "La date de départ doit être après la date d'arrivée.";
            } 
        }

        return [
            'erreurs' => $erreurs
        ];
    }
}