# Journal d'usage de l'IA individuel

**Nom et prénom :** MANOVOSOA Nekena Brunella
**Numéro étudiant :** ETU4193
**Binôme avec :** HARITIANA Bryano Yvan (ETU4115)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

# Journal d'usage de l'IA individuel

**Nom et prénom :** MANOVOSOA Nekena Brunella  
**Numéro étudiant :** ETU004193  
**Binôme avec :** HARITIANA Bryano Yvan (ETU004115)

## Journal

# Journal d'usage de l'IA individuel

**Nom et prénom :** MANOVOSOA Nekena Brunella  
**Numéro étudiant :** ETU004193  
**Binôme avec :** HARITIANA Bryano Yvan (ETU004115)

## Journal

# Journal d'usage de l'IA individuel

**Nom et prénom :** MANOVOSOA Nekena Brunella  
**Numéro étudiant :** ETU004193  
**Binôme avec :** HARITIANA Bryano Yvan (ETU004115)

## Journal

| N° | Date et heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 18/12 12:09–12:30 | ChatGPT | Implémenter la validation des demandes (R1, R3, R4) et son intégration dans FlightPHP. | Modifiée | Adaptation de `ValidationDemande.php` et ajout de la route dans `index.php`. | Ylang 10–13 février : refus ; Vanille 10–13 février : accepté. | `2f23df4`, `ee7ca2f`, `41bec00` |
| 2 | 18/12 14:20–14:33 | ChatGPT | Implémenter les calculs de saison, de prix par nuit et de durée minimale (R5 à R7). | Modifiée | Création des fonctions dans `Tarification.php` et correction des règles de séjour minimum. | 180 000 Ar en semaine, 216 000 Ar le vendredi et samedi, 324 000 Ar en haute saison le vendredi. | `84bd3c5`, `bcbcd43`, `e5a27ad`, `4291dac` |
| 3 | 18/12 14:36–14:42 | ChatGPT | Corriger la validation et l'intégration du calcul tarifaire. | Modifiée | Correction de `ValidationDemande.php` et de la requête dans `index.php`. | Vanille 8–15 février : 1 332 000 Ar ; Vanille 4–7 février : 612 000 Ar. | `48e5918`, `efd4e0f` |
| 4 | 18/12 15:46–15:50 | ChatGPT | Implémenter le calcul des pénalités, remboursements et restes dus (R13, R14). | Gardée, puis adaptée | Création des fonctions `pourcentagePenalite()` et `calculer()` dans `Annulation.php`. | Tests Rakoto et Vanille : 7 cas vérifiés. | `a5eca2b`, `9462b61` |
| 5 | 18/12 15:55 | ChatGPT | Intégrer l'annulation dans les routes FlightPHP. | Modifiée | Ajout de la route `POST /annuler/@id` dans `index.php`. | Vérification de la syntaxe avec `php -l`. | `e4b61a3` |

## Bilan personnel

1. Au niveau 1, j'ai appris à valider les informations d'une demande de réservation, notamment les dates, la durée du séjour et la capacité du bungalow.
2. Au niveau 2, j'ai compris comment calculer les tarifs selon les saisons et les jours de week-end, ainsi que comment déterminer la durée minimale d'un séjour.
3. Au niveau 3, j'ai appris à calculer les pénalités d'annulation, les remboursements et les restes dus selon le délai avant l'arrivée.
4. J'ai compris l'importance de tester les limites exactes des règles métier, car un seul jour peut modifier le résultat d'un calcul.
5. J'ai également appris à intégrer les fonctionnalités dans les routes FlightPHP et à vérifier les résultats avec des jeux d'essai.
6. L'utilisation de l'IA m'a aidée à comprendre les règles et à corriger certains problèmes, mais j'ai dû vérifier et adapter les propositions selon les exigences du projet.

## Déclaration

- [x] Ce journal présente les usages de l'IA qui ont influencé mon travail.
- [x] J'ai vérifié les fonctionnalités avec les jeux d'essai disponibles.
- [x] Je peux expliquer les classes et les fonctions réalisées.
- [x] Les hashes indiqués correspondent aux commits de mon travail.

## Bilan personnel

1. J'ai appris à séparer les règles métier dans différentes classes afin de rendre le code plus organisé et plus facile à tester.
2. J'ai compris que les périodes de haute saison et les majorations du week-end doivent être prises en compte dans le calcul du prix de chaque nuit.
3. J'ai appris à calculer une pénalité d'annulation en fonction du nombre de jours avant l'arrivée, tout en distinguant la saison normale de la haute saison.
4. J'ai compris l'importance de tester les seuils exacts, car une différence d'un jour peut modifier le pourcentage de pénalité.
5. J'ai appris à intégrer une règle métier dans une route FlightPHP et à mettre à jour les informations d'une réservation dans SQLite.
6. J'ai compris que les réponses de l'IA doivent être vérifiées avec les exigences et les jeux d'essai du projet. Un résultat de test attendu peut lui-même être incorrect.

## Déclaration

- [x] Ce journal présente les usages de l'IA qui ont influencé mon travail sur les tâches de la Personne A.
- [x] J'ai vérifié les calculs avec les jeux d'essai du projet.
- [x] Je peux expliquer le fonctionnement des classes réalisées et les règles métier associées.
- [x] J'ai renseigné les heures et les hashes réels des commits correspondants.