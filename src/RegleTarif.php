<?php
declare(strict_types=1);

namespace Bungalows;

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

}

?>