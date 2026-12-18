# Journal de travail : ETU4961

- **Nom et prénom** : REEVE Irina Aritina
- **Numéro d'étudiant** : ETU4961
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/ABl0u/Exam-Cantine_dec18_2026
- **Binôme** : Rakotarisoa Andriatahina Iris (ETU4867)

## Journal des tâches

| Date             | Tâche                                                                                               | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque)                                                                          |
| ---------------- | --------------------------------------------------------------------------------------------------- | -------------- | ------------------------------- | ----------------------------------------------------------------------------------------------------------------- |
| 2026-12-18 13:35 | Dépôt public créé, premier commit « Projet de départ »                                              | 9f0f8c0        | vide                            | Iris a clonée le dépot, sur son ordinateur                                                                        |
| 2026-12-18 15:15 | R1 · Nom absent                                                                                     |                | N1-01                           | >> Le nom du client doit comporter entre 1 et 40 caractères.                                                      |
| 2026-12-18 15:16 | R1 · Nom fait seulement d'espaces                                                                   |                | N1-02                           | >> Le nom du client doit comporter entre 1 et 40 caractères.                                                      |
| 2026-12-18 15:17 | R1 · Nom de 41 lettres                                                                              |                | N1-03                           | >> Le nom du client doit comporter entre 1 et 40 caractères.                                                      |
| 2026-12-18 15:18 | R1 · Couverts à zéro                                                                                |                | N1-04                           | >> Le nombre de couverts par jour doit être un entier de 1 à 50.                                                  |
| 2026-12-18 15:19 | R1 · Trop de couverts                                                                               |                | N1-05                           | >> Le nombre de couverts par jour doit être un entier de 1 à 50.                                                  |
| 2026-12-18 15:20 | R1 · Couverts non numérique                                                                         |                | N1-06                           | >> Le nombre de couverts par jour doit être un entier de 1 à 50.                                                  |
| 2026-12-18 15:21 | R1 · Couverts avec virgule                                                                          |                | N1-07                           | >> Le nombre de couverts par jour doit être un entier de 1 à 50.                                                  |
| 2026-12-18 15:22 | R1 · Menu inconnu                                                                                   |                | N1-08                           | Impossible, les menus sont des sélécteur donc impossible de procéder à ce test                                    |
| 2026-12-18 15:23 | R1 · Limite haute : 50 couverts                                                                     |                | N1-09                           | >> Réservation enregistrée pour Rakoto.                                                                           |
| 2026-12-18 15:30 | R2 · Fin avant le début                                                                             |                | N1-10                           | >> Le dernier jour ne peut pas précéder le premier jour.                                                          |
| 2026-12-18 15:31 | R2 · Date qui n'existe pas                                                                          |                | N1-11                           | >> Les dates doivent être au format AAAA-MM-JJ et exister.                                                        |
| 2026-12-18 15:32 | R2 · Mauvais format de date                                                                         |                | N1-12                           | >> Les dates doivent être au format AAAA-MM-JJ et exister.                                                        |
| 2026-12-18 15:33 | R2 · Six jours de suite                                                                             |                | N1-13                           | >> La réservation ne peut pas dépasser 5 jours.                                                                   |
| 2026-12-18 15:34 | R2 · Limite : cinq jours de suite                                                                   |                | N1-14                           | >> Réservation enregistrée pour Rakoto.                                                                           |
| 2026-12-18 15:34 | T4 - Jeux d'essai du niveau 1 : A teste le code de B, B teste le code de A. Réponses aux questions. |                |                                 | J'ai tester le code d'iris et à repérer quelques problèmes, et j'ai demander à corriger dans le proche=ain commit |
| 2026-12-18 16:00 | Fin du niveau 1                                                                                     | 9afc828        |                                 | Fin du niveau 2                                                                                                   |
| 2026-12-18 16:02 | Faire le R8                                                                                         | a5294c7        |                                 | Rajout de annulation.php, et quelque ligne dans index.php, test à faire après                                     |
| 2026-12-18 16:23 | R8 · 8 jours avant le début                                                                         |                | N2-10                           | >> Réservation n° 1 annulée. Remboursement : 648000 Ar (100 %).                                                   |
| 2026-12-18 16:24 | R8 · Limite : 7 jours avant le début                                                                |                | N2-11                           | >> Réservation n° 6 annulée. Remboursement : 120000 Ar (100 %).                                                   |
| 2026-12-18 16:25 | R8 · 6 jours avant le début                                                                         |                | N2-12                           | >> Réservation n° 7 annulée. Remboursement : 30000 Ar (50 %).                                                     |
| 2026-12-18 16:26 | R8 · Limite : 3 jours avant le début                                                                |                | N2-13                           | >> Réservation n° 8 annulée. Remboursement : 27000 Ar (50 %).                                                     |
| 2026-12-18 16:27 | R8 · 5 jours avant le début (date du jour 2026-03-06)                                               |                | N2-14                           | >> Réservation n° 2 annulée. Remboursement : 405000 Ar (100 %).                                                   |
| 2026-12-18 16:28 | R8 · Limite : 2 jours avant le début                                                                |                | N2-15                           | >> Réservation n° 3 annulée. Remboursement : 0 Ar (0 %).                                                          |
| 2026-12-18 16:29 | R8 · Le jour du début                                                                               |                | N2-16                           | >> Réservation n° 9 annulée. Remboursement : 0 Ar (0 %).                                                          |
| 2026-12-18 16:30 | R8 · Réservation déjà commencée                                                                     |                | N2-17                           | >> Annulation refusée : la réservation n° 5 a déjà commencé.                                                      |
| 2026-12-18 16:31 | R8 · Réservation déjà annulée                                                                       |                | N2-18                           | >> n°4 n'est plus disponible, donc impossible                                                                     |
| 2026-12-18 16:32 | R8 · Numéro de réservation inconnu                                                                  |                | N2-19                           | >> n°99, non existant donc impossible                                                                             |
| 2026-12-18 16:35 | fichier supprimer à cause du pull                                                                   | a5294c7        |                                 | le pull à supprimer les nouveaux fichier crée                                                                     |
| 2026-12-18 16:53 | test des codes                                                                                      |                |                                 | le codes de iris n'a rencontrer aucun problème, à part le pull tout à l'heure                                     |

## Difficultés rencontrées

- **Date du jour.** J'avais écrit `date('Y-m-d')` et mes cas du 2 mars donnaient des résultats faux le jour de la séance. Cause : l'horloge du serveur n'est pas la date des jeux d'essai. Solution : lire `date_jour` dans le formulaire.
- **Date inexistante.** `DateTime::createFromFormat` accepte `2026-02-30` et la transforme en 2 mars. Solution : reformater la date obtenue et la comparer au texte saisi.
- **Annulation d'une réservation commencée.** J'avais oublié le cas d'un écart négatif. Le cas N2-17 de Miora l'a révélé.

## Apprentissages

Un jeu d'essai de limite (le 30 février, l'écart négatif) trouve des erreurs qu'un cas « normal » ne montre jamais. J'ai aussi compris pourquoi on garde la ligne annulée : le montant d'origine et la date d'annulation restent disponibles.
