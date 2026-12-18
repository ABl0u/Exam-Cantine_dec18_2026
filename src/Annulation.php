<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;

final class Annulation
{
    public static function ecart(DateTimeImmutable $dateJour, DateTimeImmutable $debut): int
    {
        return (int) $dateJour->diff($debut)->format('%r%a');
    }

    public static function pourcentage(int $ecart): ?int
    {
        if ($ecart < 0) {
            return null;
        }
        if ($ecart >= 7) {
            return 100;
        }
        if ($ecart >= 3) {
            return 50;
        }

        return 0;
    }
}