# Journal de bord individuel

**Nom et prénom :** HARITIANA Bryano Yvan
**Numéro étudiant :** ETU4115
**Binôme avec :** MANOVOSOA Nekena Brunella (ETU4193)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N°  | Date et heure | Niveau | Tâche réalisée                                                      | Hash du commit | Jeu d'essai vérifié                                                | Remarque |
| --- | ------------- | ------ | ------------------------------------------------------------------- | -------------- | ------------------------------------------------------------------ | -------- |
| 0   | 18/12 12:15   | 1      | Disponibilite d'un bungalow (R2)                                    | `812526a`      | Vanille 2027-02-08 → 2027-02-15 : chevauchemant si B est CONFIRMEE |          |
| 1   | 18/12 12:15   | 1      | Integration du disponibilite                                        | `e25ad4c`      |                                                                    |          |
| 2   | 18/12 14:00   | 2      | Fonction qui retourne le taux de remise en fonction nombre de nuit  | `14d26a7`      |                                                                    |          |
| 3   | 18/12 14:15   | 2      | Fonction qui retourne le taux remise en fonction du fidelite        | `582125c`      |                                                                    |          |
| 4   | 18/12 14:30   | 2      | Fonction qui retourne le montant d un devis                         | `e2e3754`      |                                                                    |          |
| 5   | 18/12 14:40   | 2      | Fonction qui retourne le taux d un sejour                           | `f316ff1`      |                                                                    |          |
| 6   | 18/12 14:45   | 2      | Fonction qui calcule l acompte a payer en ligne avec arrondissement | `9113d14`      |                                                                    |          |
| 7   | 18/12 15:45   | 2      | Fonction qui calcule taux en fonction nombre de nuit                | `14d26a7`      |                                                                    |          |
| 8   | 18/12 16:00   | 2      |                                                                     | `582125c`      |                                                                    |          |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
| ------ | --------- | ------------------------ | ------------------- |
| 1      | `2f23df4` |                          | `ee7ca2f`           |
| 2      | `ee7ca2f` |                          | `41bec00`           |
| 3      | `41bec00` |                          |                     |
| 4      | `84bd3c5` |                          | `bcbcd43`           |
| 5      | `bcbcd43` |                          | `e5a27ad`           |
| 6      | `e5a27ad` |                          | `4291dac`           |
| 7      | `4291dac` |                          | `48e5918`           |
| 8      | `48e5918` |                          | `efd4e0f`           |
| 9      | `efd4e0f` |                          |                     |
| 10     | `a5eca2b` |                          | `9462b61`           |
| 11     | `9462b61` |                          |                     |
| 12     | `e4b61a3` |                          | `e4b61a3`           |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash      |
| ------ | ------------- | --------- |
| 1      | `niveau-1`    | `8fbb35d` |
| 2      | `niveau-2`    | `9bb0d26` |
| 3      | `niveau-3`    | `46cde60` |
