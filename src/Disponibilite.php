<?php
declare(strict_types=1);

namespace Bungalows;

final class Disponibilite
{
    public static function verificationDisponibilite(
        int $idBungalow,
        string $arriveeClient,
        string $departClient,
        ?int $ignorerReservationId = null,
    ): bool {
        if (Dates::lire($arriveeClient) === null || Dates::lire($departClient) === null) {
            return false;
        }
        if ($departClient <= $arriveeClient) {
            return false;
        }

        $db = Base::ouvrir();

        $requete = $db->prepare(
            'SELECT
                (
                    SELECT COUNT(*)
                    FROM reservation
                    WHERE id_bungalow = :id_bungalow
                      AND statut = \'CONFIRMEE\'
                      AND arrivee < :depart
                      AND depart > :arrivee
                      AND (:ignorer_id IS NULL OR id <> :ignorer_id)
                ) + (
                    SELECT COUNT(*)
                    FROM fermeture
                    WHERE id_bungalow = :id_bungalow
                      AND debut < :depart
                      AND fin > :arrivee
                ) AS nb_conflits'
        );

        $requete->execute([
            'id_bungalow' => $idBungalow,
            'arrivee'     => $arriveeClient,
            'depart'      => $departClient,
            'ignorer_id'  => $ignorerReservationId,
        ]);

        return (int) $requete->fetchColumn() === 0;
    }

}

?>