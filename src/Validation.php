<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;

final class Validation
{
    public static function saisie(array $saisie, array $menus): array
    {
        $erreurs = [];

        $client = trim((string) ($saisie['client'] ?? ''));
        $longueur = mb_strlen($client, 'UTF-8');
        if ($longueur < 1 || $longueur > 40) {
            $erreurs[] = 'Le nom du client doit comporter entre 1 et 40 caractères.';
        }

        $couvertsBrut = trim((string) ($saisie['couverts'] ?? ''));
        $couverts = 0;
        if (!ctype_digit($couvertsBrut) || ($couverts = (int) $couvertsBrut) < 1 || $couverts > 50) {
            $erreurs[] = 'Le nombre de couverts par jour doit être un entier de 1 à 50.';
        }

        $menu = (string) ($saisie['menu'] ?? '');
        if (!in_array($menu, array_column($menus, 'code'), true)) {
            $erreurs[] = "Le menu choisi n'existe pas.";
        }

        return [
            'erreurs' => $erreurs,
            'valeurs' => ['client' => $client, 'couverts' => $couverts, 'menu' => $menu],
        ];
    }

    public static function date(string $texte): ?DateTimeImmutable
    {
        $texte = trim($texte);
        $d = DateTimeImmutable::createFromFormat('!Y-m-d', $texte);

        return ($d !== false && $d->format('Y-m-d') === $texte) ? $d : null;
    }
}