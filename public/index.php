<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Disponibilite;
use Bungalows\ValidationDemande;
use Bungalows\Tarification;
use Bungalows\RegleTarif;
use Bungalows\Annulation;
use Bungalows\Dates;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

Flight::route('POST /devis', function () {

    $saisie = demande();
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();

    $requete = $db->prepare(
        'SELECT capacite, prix_base FROM bungalow WHERE id = :id'
    );

    $requete->execute([
        'id' => $saisie['id_bungalow']
    ]);

    $bungalow = $requete->fetch();
    if (!$bungalow) {

        $resultat = [
            'erreurs' => [
                "Le bungalow sélectionné n'existe pas."
            ]
        ];

    } else {

        $resultat = ValidationDemande::valider(
            $saisie,
            (int) $bungalow['capacite'],
            $jour
        );

        if (empty($resultat['erreurs'])) {
            
            $tarif = Tarification::calculer(
                (int) $bungalow['prix_base'],
                $saisie['arrivee'],
                $saisie['depart']
            );

            $nbNuits = $tarif['nombre_nuits'];
            $sousTotal = $tarif['sous_total'];
            $nuits = array_column($tarif['detail'], 0);
            $minimumNuits = Tarification::minimumNuits($nuits);

            if ($nbNuits < $minimumNuits) {
                $resultat['erreurs'][] = "Séjour minimal de {$minimumNuits} nuits requis pour cette période.";
            }

            $aHauteSaison = false;
            foreach ($nuits as $nuit) {
                if (Tarification::estHauteSaison($nuit)) {
                    $aHauteSaison = true;
                    break;
                }
            }

            $tauxLongueDuree = RegleTarif::remiseLongueDuree($nbNuits);
            $tauxFidelite = RegleTarif::remiseFidelite(
                $saisie['email'],
                $jour,
                $aHauteSaison,
                $db
            );
            $remise = RegleTarif::remiseFinale($sousTotal, $tauxLongueDuree, $tauxFidelite);

            $net = $sousTotal - $remise['montant'];
            $taxe = RegleTarif::taxeSejour($saisie['adultes'], $nbNuits);
            $total = $net + $taxe;
            $acompte = RegleTarif::acompte($net, $saisie['arrivee'], $jour);

            $resultat['detail'] = $tarif['detail'];

            $resultat['lignes'] = [
                ['Nombre de nuits', $nbNuits . ' nuits'],
                ['Sous-total hébergement', $sousTotal],
                ['Remise', $remise['type'] . ' (' . $remise['taux'] . ' %) : ' . $remise['montant']],
                ['Net', $net],
                ['Taxe de séjour', $taxe],
                ['Total', $total],
                ['Acompte', $acompte],
            ];
            $resultat['reservable'] = empty($resultat['erreurs']);
        }

        if (empty($resultat['erreurs'])) {
            $disponible = Disponibilite::verificationDisponibilite(
                $saisie['id_bungalow'],
                $saisie['arrivee'],
                $saisie['depart']
            );

            if (!$disponible) {
                $resultat['erreurs'][] = "Le bungalow n'est pas disponible sur ces dates (réservation ou fermeture en conflit).";
            }
        }
    }

    if (empty($resultat['erreurs'])) {

        $message = [
            'type' => 'ok',
            'texte' => 'Demande acceptable.'
        ];

    } else {

        $message = [
            'type' => 'erreur',
            'texte' => 'La demande contient des erreurs.'
        ];
    }

    page([
        'saisie' => $saisie,
        'jour' => $jour,
        'resultat' => $resultat,
        'message' => $message
    ]);
});

Flight::route('POST /annuler/@id', function ($id) {

    $db = Base::ouvrir();
    $jour = jourDuFormulaire();

    if (Dates::lire($jour) === null) {
        page([
            'jour' => $jour,
            'message' => [
                'type' => 'erreur',
                'texte' => "La date d'annulation est invalide."
            ]
        ]);
        return;
    }

    $requete = $db->prepare(
        'SELECT * FROM reservation WHERE id = :id'
    );

    $requete->execute(['id' => (int) $id]);
    $reservation = $requete->fetch();

    if (!$reservation) {
        page([
            'jour' => $jour,
            'message' => [
                'type' => 'erreur',
                'texte' => "Réservation introuvable."
            ]
        ]);
        return;
    }

    if ($reservation['statut'] !== 'CONFIRMEE') {
        page([
            'jour' => $jour,
            'message' => [
                'type' => 'erreur',
                'texte' => "Cette réservation est déjà annulée."
            ]
        ]);
        return;
    }

    if ($jour >= $reservation['depart']) {
        page([
            'jour' => $jour,
            'message' => [
                'type' => 'erreur',
                'texte' => "Impossible d'annuler : le séjour est déjà terminé."
            ]
        ]);
        return;
    }

    $calcul = Annulation::calculer(
        (int) $reservation['net'],
        (int) $reservation['verse'],
        $reservation['arrivee'],
        $jour
    );

    $requete = $db->prepare(
        "UPDATE reservation
         SET statut = 'ANNULEE',
             penalite = :penalite,
             remboursement = :remboursement,
             annulee_le = :jour
         WHERE id = :id AND statut = 'CONFIRMEE'"
    );

    $requete->execute([
        'penalite' => $calcul['penalite'],
        'remboursement' => $calcul['remboursement'],
        'jour' => $jour,
        'id' => (int) $id
    ]);

    if ($requete->rowCount() === 0) {
        page([
            'jour' => $jour,
            'message' => [
                'type' => 'erreur',
                'texte' => "L'annulation n'a pas pu être enregistrée."
            ]
        ]);
        return;
    }

    page([
        'jour' => $jour,
        'message' => [
            'type' => 'ok',
            'texte' =>
                "Réservation annulée. " .
                "Pénalité : " . $calcul['penalite'] . " Ar. " .
                "Remboursement : " . $calcul['remboursement'] . " Ar. " .
                "Reste dû : " . $calcul['reste_du'] . " Ar."
        ]
    ]);
});
Flight::start();
