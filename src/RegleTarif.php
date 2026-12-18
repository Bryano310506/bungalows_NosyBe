<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class RegleTarif
{
    public static function remiseLongueDuree(int $nbNuits): int
    {
        if ($nbNuits >= 14) {
            return 15;
        }
        if ($nbNuits >= 7) {
            return 10;
        }
        return 0;
    }

    public static function remiseFidelite(
        string $email,
        string $jour,
        bool $aHauteSaison,
        PDO $db
    ): int {
        if ($aHauteSaison) {
            return 0;
        }

        $emailNormalise = mb_strtolower(trim($email));
        if ($emailNormalise === '') {
            return 0;
        }

        $db = Base::ouvrir();

        $requete = $db->prepare(
            'SELECT COUNT(*)
             FROM reservation
             WHERE statut = \'CONFIRMEE\'
               AND depart <= :jour
               AND LOWER(TRIM(email)) = :email'
        );
        $requete->execute([
            'jour'  => $jour,
            'email' => $emailNormalise,
        ]);

        $sejoursTermines = (int) $requete->fetchColumn();

        if ($sejoursTermines >= 5) {
            return 8;
        }
        if ($sejoursTermines >= 2) {
            return 5;
        }
        return 0;
    }

    public static function remiseFinale(
        int $sousTotal,
        int $tauxLongueDuree,
        int $tauxFidelite
    ): array {
        if ($tauxLongueDuree >= $tauxFidelite) {
            $taux = $tauxLongueDuree;
            $type = $taux > 0 ? 'longue_duree' : 'aucune';
        } else {
            $taux = $tauxFidelite;
            $type = 'fidelite';
        }

        $montant = (int) round(($sousTotal * $taux) / 100, 0, PHP_ROUND_HALF_UP);

        return [
            'type'    => $type,
            'taux'    => $taux,
            'montant' => $montant,
        ];
    }

    public static function taxeSejour(int $adultes, int $nbNuits): int
    {
        $nuitsTaxables = min(max(0, $nbNuits), 7);
        return 2000 * max(0, $adultes) * $nuitsTaxables;
    }

    public static function acompte(int $net, string $arrivee, string $jour): int
    {
        $dateArrivee = Dates::lire($arrivee);
        $dateJour = Dates::lire($jour);

        if ($dateArrivee === null || $dateJour === null) {
            return $net;
        }

        $joursAvantArrivee = (int) $dateJour->diff($dateArrivee)->format('%r%a');
        if ($joursAvantArrivee < 7) {
            return $net;
        }

        $arrondiMillier = (int) (ceil(($net * 0.30) / 1000) * 1000);
        return min($arrondiMillier, $net);
    }

}

?>