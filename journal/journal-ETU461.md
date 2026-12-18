# Journal de travail : ETU4961

- **Nom et prénom** : REEVE Irina Aritina
- **Numéro d'étudiant** : ETU4961
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/ABl0u/Exam-Cantine_dec18_2026
- **Binôme** : Rakotarisoa Andriatahina Iris (ETU4867)

## Journal des tâches

| Date             | Tâche                                                                                               | Hash du commit               | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque)                                                                          |
| ---------------- | --------------------------------------------------------------------------------------------------- | ---------------------------- | ------------------------------- | ----------------------------------------------------------------------------------------------------------------- |
| 2026-12-18 13:35 | Dépôt public créé, premier commit « Projet de départ »                                              | 9f0f8c0                      | vide                            | Iris a clonée le dépot, sur son ordinateur                                                                        |
| 2026-12-18 15:15 | R1 · Nom absent                                                                                     |                              | N1-01                           | >> Le nom du client doit comporter entre 1 et 40 caractères.                                                      |
| 2026-12-18 15:16 | R1 · Nom fait seulement d'espaces                                                                   |                              | N1-02                           | >> Le nom du client doit comporter entre 1 et 40 caractères.                                                      |
| 2026-12-18 15:17 | R1 · Nom de 41 lettres                                                                              |                              | N1-03                           | >> Le nom du client doit comporter entre 1 et 40 caractères.                                                      |
| 2026-12-18 15:18 | R1 · Couverts à zéro                                                                                |                              | N1-04                           | >> Le nombre de couverts par jour doit être un entier de 1 à 50.                                                  |
| 2026-12-18 15:19 | R1 · Trop de couverts                                                                               |                              | N1-05                           | >> Le nombre de couverts par jour doit être un entier de 1 à 50.                                                  |
| 2026-12-18 15:20 | R1 · Couverts non numérique                                                                         |                              | N1-06                           | >> Le nombre de couverts par jour doit être un entier de 1 à 50.                                                  |
| 2026-12-18 15:21 | R1 · Couverts avec virgule                                                                          |                              | N1-07                           | >> Le nombre de couverts par jour doit être un entier de 1 à 50.                                                  |
| 2026-12-18 15:22 | R1 · Menu inconnu                                                                                   |                              | N1-08                           | Impossible, les menus sont des sélécteur donc impossible de procéder à ce test                                    |
| 2026-12-18 15:23 | R1 · Limite haute : 50 couverts                                                                     |                              | N1-09                           | >> Réservation enregistrée pour Rakoto.                                                                           |
| 2026-12-18 15:30 | R2 · Fin avant le début                                                                             |                              | N1-10                           | >> Le dernier jour ne peut pas précéder le premier jour.                                                          |
| 2026-12-18 15:31 | R2 · Date qui n'existe pas                                                                          |                              | N1-11                           | >> Les dates doivent être au format AAAA-MM-JJ et exister.                                                        |
| 2026-12-18 15:32 | R2 · Mauvais format de date                                                                         |                              | N1-12                           | >> Les dates doivent être au format AAAA-MM-JJ et exister.                                                        |
| 2026-12-18 15:33 | R2 · Six jours de suite                                                                             |                              | N1-13                           | >> La réservation ne peut pas dépasser 5 jours.                                                                   |
| 2026-12-18 15:34 | R2 · Limite : cinq jours de suite                                                                   |                              | N1-14                           | >> Réservation enregistrée pour Rakoto.                                                                           |
| 2026-12-18 15:34 | T4 - Jeux d'essai du niveau 1 : A teste le code de B, B teste le code de A. Réponses aux questions. |                              |                                 | J'ai tester le code d'iris et à repérer quelques problèmes, et j'ai demander à corriger dans le proche=ain commit |
| 2026-12-18 16:00 | Fin du niveau 1                                                                                     | à mettre aux prochain commit |                                 | Fin du niveau 2                                                                                                   |

## Difficultés rencontrées

- **Date du jour.** J'avais écrit `date('Y-m-d')` et mes cas du 2 mars donnaient des résultats faux le jour de la séance. Cause : l'horloge du serveur n'est pas la date des jeux d'essai. Solution : lire `date_jour` dans le formulaire.
- **Date inexistante.** `DateTime::createFromFormat` accepte `2026-02-30` et la transforme en 2 mars. Solution : reformater la date obtenue et la comparer au texte saisi.
- **Annulation d'une réservation commencée.** J'avais oublié le cas d'un écart négatif. Le cas N2-17 de Miora l'a révélé.

## Apprentissages

Un jeu d'essai de limite (le 30 février, l'écart négatif) trouve des erreurs qu'un cas « normal » ne montre jamais. J'ai aussi compris pourquoi on garde la ligne annulée : le montant d'origine et la date d'annulation restent disponibles.
