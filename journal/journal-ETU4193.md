# Journal de bord individuel

**Nom et prénom :** MANOVOSOA Nekena Brunella
**Numéro étudiant :** ETU4193
**Binôme avec :** HARITIANA Bryano Yvan (ETU4115)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N°  | Date et heure | Niveau | Tâche réalisée                                      | Hash du commit | Jeu d'essai vérifié                            | Remarque |
| --- | ------------- | ------ | --------------------------------------------------- | -------------- | ---------------------------------------------- | -------- |
| 0   | 18/12 12:09   | 1      | fonction valider() (R1)                             | `2f23df4`      | Ylang 10 → 13 février 2027: refus              |          |
| 1   | 18/12 12:18   | 1      | fonction valider() (R3 et R4)                       | `ee7ca2f`      | Vanille 10 → 13 février 2027: accepte          |          |
| 2   | 18/12 12:30   | 1      | ajout de route dans l'index                         | `41bec00`      |                                                |          |
| 3   | 18/12 14:20   | 2      | ajout de fonction estHauteSaison()                  | `84bd3c5`      |                                                |          |
| 5   | 18/12 14:27   | 2      | ajout de fonction pourcentageSaison() et prixNuit() | `bcbcd43`      |                                                |          |
| 4   | 18/12 14:29   | 2      | ajout de fonction calculer()                        | `e5a27ad`      |                                                |          |
| 4   | 18/12 14:33   | 2      | ajout de fonction minimumNuits()                    | `4291dac`      |                                                |          |
| 4   | 18/12 14:36   | 2      | correction validationDemande                        | `48e5918`      | Vanille,8 → 15 février 2027, inconnu:1 332 000 |          |
| 4   | 18/12 14:42   | 2      | correction requete dans index.php                   | `efd4e0f`      | Vanille, 4 → 7 février 2027, inconnu: 612000   |          |
| 4   | 18/12 15:46   | 3      | ajout de fonction pourcentagePenalite()             | `a5eca2b`      |                                                |          |
| 4   | 18/12 15:50   | 3      | ajout fonction calculer()                           | `9462b61`      |                                                |          |
| 4   | 18/12 15:55   | 3      | ajout des routes dans index.php                     | `e4b61a3`      |                                                |          |


## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
| ------ | --------- | ------------------------ | ------------------- |
| 1      | `e25ad4c` |                          |                     |
| 2      | `14d26a7` |                          | `582125c`           |
| 2      | `582125c` |                          | `e2e3754`           |
| 2      | `e2e3754` |                          | `e2e3754`           |
| 2      | `e2e3754` |                          | `9113d14`           |
| 2      | `9113d14` |                          | ``                  |
| 3      | `13acf73` |                          | `c36ee17`           |
| 3      | `c36ee17` |                          | `3d4023b`           |
| 3      | `3d4023b` |                          | ``                  |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash      |
| ------ | ------------- | --------- |
| 1      | `niveau-1`    | `8fbb35d` |
| 2      | `niveau-2`    | `9bb0d26` |
| 3      | `niveau-3`    | `46cde60` |
