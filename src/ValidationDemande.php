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
            } else {
                $nuits = Dates::ecartJours(
                    $demande['arrivee'],
                    $demande['depart']
                );

                if ($nuits > 30) {
                    $erreurs[] = "Un séjour ne peut pas dépasser 30 nuits.";
                }

                $listeNuits = Dates::nuits(
                    $demande['arrivee'],
                    $demande['depart']
                );

                $minimum = Tarification::minimumNuits($listeNuits);

                if ($nuits < $minimum) {
                    $erreurs[] = "La durée minimale pour cette période est de $minimum nuits.";
                }
            }
        }

        $adultes = $demande['adultes'];
        $enfants = $demande['enfants'];

        if ($adultes < 1) {
            $erreurs[] = "Il faut au moins un adulte.";
        }

        if ($enfants < 0) {
            $erreurs[] = "Le nombre d'enfants ne peut pas être négatif.";
        }

        if ($adultes >= 0 && $enfants >= 0) {
            $placesNecessaires = $adultes + (int) ceil($enfants / 2);

            if ($placesNecessaires > $capacite) {
                $erreurs[] = "La capacité du bungalow est dépassée.";
            }
        }

        return [
            'erreurs' => $erreurs
        ];
    }
}