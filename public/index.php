<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/Disponibilte.php';
require_once __DIR__ . '/../src/Prix.php';

use App\Database;
use App\Validation;
use App\Annulation;

Flight::set('flight.views.path', __DIR__ . '/../views');

function afficherAccueil(PDO $pdo, ?string $message = null, string $type = 'succes', array $saisie = [], string $dateJour = '2026-03-02'): void
{
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus'        => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message'      => $message,
        'type'         => $type,
        'saisie'       => $saisie,
        'dateJour'     => $dateJour,
    ]);
}

Flight::route('GET /', function () {
    afficherAccueil(Database::connexion()); 
});

Flight::route('POST /reserver', function () {
    $pdo   = Database::connexion();
    $menus = $pdo->query('SELECT code, libelle, prix FROM menus')->fetchAll();

    $post         = Flight::request()->data->getData();
    $dateJourBrut = trim((string) ($post['date_jour'] ?? ''));
    $dateJour     = Validation::date($dateJourBrut);

    $resultat = Validation::saisie($post, $menus);
    $erreurs  = $resultat['erreurs'];
    $v        = $resultat['valeurs'];

    if ($dateJour === null) {
        $erreurs[] = 'La date du jour est invalide.';
    }
    
    $periode  = Validation::periode((string) ($post['date_debut'] ?? ''), (string) ($post['date_fin'] ?? ''));
    $erreurs  = array_merge($erreurs, $periode['erreurs']);
    $debut    = $periode['debut'];
    $fin      = $periode['fin'];
    $nbJours  = $periode['nbJours'];

    if ($erreurs !== []) {
        afficherAccueil($pdo, implode(' ', $erreurs), 'erreur', $post, $dateJourBrut);
        return;
    }
    if (!delaiSuffisant($dateJour->format('Y-m-d'), $debut->format('Y-m-d'))) {
        afficherAccueil($pdo, 'R3 : la réservation doit commencer au moins 2 jours après la date du jour.', 'erreur', $post, $dateJourBrut);
        return;
    }

    if (!placesDisponibles($pdo, $debut->format('Y-m-d'), $fin->format('Y-m-d'), $v['couverts'])) {
        afficherAccueil($pdo, 'R4 : pas assez de places (maximum 120 couverts par jour).', 'erreur', $post, $dateJourBrut);
        return;
    }

        $prix = 0;
        foreach ($menus as $m) {
            if ($m['code'] === $v['menu']) {
                $prix = (int) $m['prix'];
        }
    }
    $nbJours = $debut->diff($fin)->days + 1;
    $ecart   = (int) $dateJour->diff($debut)->format('%r%a');
    $montant = calculerMontant($prix, $v['couverts'], $nbJours, $ecart);

    $stmt = $pdo->prepare(
        'INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, date_reservation)
         VALUES (:client, :menu, :couverts, :debut, :fin, :montant, :date_reservation)'
    );
    $stmt->execute([
        ':client'           => $v['client'],
        ':menu'             => $v['menu'],
        ':couverts'         => $v['couverts'],
        ':debut'            => $debut->format('Y-m-d'),
        ':fin'              => $fin->format('Y-m-d'),
        ':montant'          => $montant,
        ':date_reservation' => $dateJour->format('Y-m-d'),
    ]);

    afficherAccueil($pdo, 'Réservation enregistrée pour ' . $v['client'] . '. Montant : ' . number_format($montant, 0, ',', ' ') . ' Ar.', 'succes', [], $dateJourBrut);
});

Flight::route('POST /annuler/@id', function (string $id) {
    $pdo = Database::connexion();

    $post         = Flight::request()->data->getData();
    $dateJourBrut = trim((string) ($post['date_jour'] ?? ''));
    $dateJour     = Validation::date($dateJourBrut);

    if ($dateJour === null) {
        afficherAccueil($pdo, 'La date du jour est invalide.', 'erreur', [], $dateJourBrut);
        return;
    }

    $reservation = false;
    if (ctype_digit($id)) {
        $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
        $stmt->execute([':id' => (int) $id]);
        $reservation = $stmt->fetch();
    }
    if ($reservation === false) {
        afficherAccueil($pdo, "Annulation refusée : la réservation n° $id n'existe pas.", 'erreur', [], $dateJourBrut);
        return;
    }
    if ($reservation['statut'] === 'annulee') {
        afficherAccueil($pdo, "Annulation refusée : la réservation n° $id est déjà annulée.", 'erreur', [], $dateJourBrut);
        return;
    }

    $debut      = Validation::date($reservation['date_debut']);
    $ecart      = Annulation::ecart($dateJour, $debut);
    $pourcentage = Annulation::pourcentage($ecart);

    if ($pourcentage === null) {
        afficherAccueil($pdo, "Annulation refusée : la réservation n° $id a déjà commencé.", 'erreur', [], $dateJourBrut);
        return;
    }

    $remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);

    $stmt = $pdo->prepare(
        "UPDATE reservations
         SET statut = 'annulee', date_annulation = :date_annulation, remboursement = :remboursement
         WHERE id = :id"
    );
    $stmt->execute([
        ':date_annulation' => $dateJour->format('Y-m-d'),
        ':remboursement'   => $remboursement,
        ':id'              => (int) $id,
    ]);
    afficherAccueil($pdo, "Réservation n° $id annulée. Remboursement : $remboursement Ar ($pourcentage %).", 'succes', [], $dateJourBrut);
});
Flight::start();
