# Notes du binôme

**Binôme :** Nekena Brunella MANOVOSOA (A) et Bryano Yvan Haritiana (B)
**Groupe / classe :** A / S5

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilité (R2) |
| 2 | Saisons, week-end, séjour minimal (R5 à R7) | Remises, taxe, acompte (R8 à R12) |
| 3 | Annulation (R13, R14) | Réservation sûre (R9, R15) |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

| Classes | Rôle |
|---|---|
| `ValidationDemande.php` | Vérifie les informations fournies par le client : dates, durée du séjour, nombre d'adultes et d'enfants, capacité du bungalow et conditions de réservation. |
| `Disponibilite.php` | Vérifie si un bungalow est disponible pendant la période demandée, en tenant compte des réservations existantes et des fermetures. |
| `Tarification.php` | Calcule le prix des nuitées selon la saison, les jours de week-end et les règles de séjour minimum. |
| `RegleTarif.php` | Applique les règles commerciales : remises, taxe de séjour et calcul de l'acompte. |
| `Annulation.php` | Calcule le pourcentage de pénalité, le montant de la pénalité, le remboursement et le reste dû en fonction de la date d'annulation et de la saison. |

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Date d'arrivée invalide ou inexistante | Refuser la demande si la date n'est pas valide. | Tests de validation des dates. |
| 2 | R3 | Date de départ identique ou antérieure à la date d'arrivée | Refuser la demande, car le séjour doit comporter au moins une nuit. | Test avec des dates identiques et inversées. |
| 3 | R4 | Séjour dépassant 30 nuits | Refuser la demande si la durée dépasse 30 nuits. | Test avec un séjour de plus de 30 nuits. |
| 4 | R4 | Nombre de personnes supérieur à la capacité du bungalow | Refuser la demande si la capacité est dépassée, en tenant compte de la règle de calcul des enfants. | Tests avec différents nombres d'adultes et d'enfants. |
| 5 | R7 | Séjour comprenant une nuit de haute saison | Appliquer la durée minimale correspondant à la haute saison. | Tests avec des séjours contenant des nuits de haute saison. |
| 6 | R13 | Annulation effectuée exactement 14 jours avant l'arrivée en saison normale | Appliquer une pénalité de 0 %. | Test Rakoto du 27/12/2026 pour une arrivée le 10/01/2027. |
| 7 | R14 | Annulation effectuée exactement 13 jours avant une arrivée en haute saison | Appliquer une pénalité de 70 %. | Test Vanille du 28/07/2027 pour une arrivée le 10/08/2027. |
| 8 | R13 | Montant déjà versé inférieur à la pénalité | Aucun remboursement et calcul du reste dû. | Test Rakoto avec une annulation à 5 jours de l'arrivée. |
| 9 | R13 | Réservation déjà annulée | Refuser une deuxième annulation. | Vérification du statut de la réservation. |
| 10 | R13 | Annulation à la date de départ ou après le départ | Refuser l'annulation, car le séjour est terminé. | Test avec une date d'annulation égale ou supérieure à la date de départ. |


## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 jours ou plus | 0 % | — |
| 28 jours ou plus | — | 0 % |
| De 7 à 13 jours | 30 % | — |
| De 14 à 27 jours | — | 30 % |
| De 2 à 6 jours | 70 % | — |
| De 4 à 13 jours | — | 70 % |
| De 0 à 1 jour | 100 % | — |
| De 0 à 3 jours | — | 100 % |

## Réponses aux questions

1. 
Pour vérifier si deux réservations se chevauchent, on utilise une seule condition composée de deux comparaisons :

```php
$arrivee1 < $depart2 && $arrivee2 < $depart1
```

Cette condition signifie que :
- La première réservation commence avant la fin de la deuxième.
- La deuxième réservation commence avant la fin de la première.

Si les deux comparaisons sont vraies, les périodes se chevauchent. Sinon, elles sont compatibles.

2. 
La disponibilité doit accepter une arrivée le jour du départ d'une réservation précédente, car le jour du départ n'est pas considéré comme une nuit occupée.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.

**Symptôme :** Un test de séjour du 20/12/2027 au 23/12/2027 donnait une durée minimale différente de celle attendue.

**Cause :** La période du 15 décembre au 5 janvier est considérée comme une période de haute saison. Le 20 décembre appartient donc à la haute saison, même si le test initial prévoyait une durée minimale d'une nuit.

**Correction :** Vérifier les périodes de saison avec les bonnes bornes de dates et corriger le résultat attendu du test.

**Vérification :** Relancer les tests de `Tarification::minimumNuits()` avec des dates appartenant aux différentes saisons.

**Leçon retenue :** Il faut bien distinguer les erreurs dans le code des erreurs dans les résultats attendus des tests. Un test peut être incorrect même si la méthode fonctionne correctement.