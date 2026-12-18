<?php
declare(strict_types=1);

namespace Bungalows;

final class Disponibilite
{
    public static function verificationDisponibilite(array $reservations, array $fermetures, string $arriveeClient, string $departClient): bool
    {
        foreach ($reservations as $reservation) {
            if ($reservation['statut'] !== 'CONFIRMEE') {
                continue;
            }

            $memeArrivee = Dates::lire($reservation['arrivee']) === Dates::lire($arriveeClient);
            $chevauchementGeneral = Dates::lire($reservation['arrivee']) < Dates::lire($departClient)
                && Dates::lire($reservation['depart']) > Dates::lire($arriveeClient);

            if ($memeArrivee || $chevauchementGeneral) {
                return false;
            }
        }

        foreach ($fermetures as $fermeture) {
            $debutFerm = Dates::lire($fermeture['debut']);
            $finFerm = Dates::lire($fermeture['fin']);
            if ($debutFerm === null || $finFerm === null) {
                continue;
            }

            if ($debutFerm < Dates::lire($departClient) && $finFerm > Dates::lire($arriveeClient)) {
                return false;
            }
        }

        return true;
    }

}

?>