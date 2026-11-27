<?php
// ============================================================
//  controleurs/admin/essais_controleur.php  —  CONTRÔLEUR : demandes d'essai
//  Garde admin en premier. Appelé par ADMIN/admin_essais.php.
// ============================================================

require_once __DIR__ . '/../../includes/init.php';
require_once __DIR__ . '/../../includes/garde_admin.php';
require_once __DIR__ . '/menu_controleur.php';   // compteurs des pastilles du menu
require_once __DIR__ . '/../../modeles/admin/essai_modele.php';

$action = $_GET['action'] ?? '';
$id = intval($_GET['id'] ?? 0);
$succes = $_GET['succes'] ?? '';

// Toutes les actions qui MODIFIENT la base passent par POST (changement de
// statut, suppression). Une simple lecture (afficher la liste, voir un
// détail) se fait en GET et n'a pas besoin de jeton.
if (!empty($_POST)) {
    csrf_verifier();
}

// Les statuts sont stockés en TEXTE dans la base.
// Confirmé = voiture réservée → indisponible côté client.
// Terminé  = essai réalisé   → la voiture redevient disponible.
$statuts_labels = [
    'En attente' => 'En attente',
    'Confirmé'   => 'Confirmé',
    'Refusé'     => 'Refusé',
    'Terminé'    => 'Terminé',
];
$statuts_class = [
    'En attente' => 'badge-wait',
    'Confirmé'   => 'badge-ok',
    'Refusé'     => 'badge-no',
    'Terminé'    => 'badge-done',
];

// ---- Changement de statut (formulaire envoyé) ----
if (isset($_POST['set_statut'])) {
    $nid  = intval($_POST['id_demande']);
    $stat = $_POST['statut'] ?? '';
    $com  = trim($_POST['commentaire'] ?? '');
    // On n'accepte que les 4 valeurs valides
    if ($nid > 0 && isset($statuts_class[$stat])) {
        maj_statut_essai($lienbd, $nid, $stat, $com);
    }
    header('Location: admin_essais.php?succes=update');
    exit();
}

// ---- Suppression (formulaire envoyé) ----
if (isset($_POST['supprimer'])) {
    $id_suppr = intval($_POST['id_suppr']);
    if ($id_suppr > 0) {
        supprimer_essai($lienbd, $id_suppr);
    }
    header('Location: admin_essais.php?succes=supprime');
    exit();
}

// ---- Données pour l'affichage ----
// '' = tout afficher, sinon une des 4 valeurs de statut
$filtre = $_GET['filtre'] ?? '';
if (!isset($statuts_class[$filtre])) {
    $filtre = '';
}
$essais = get_essais_admin($lienbd, $filtre);

$detail = ($action === 'detail' && $id > 0) ? get_essai_detail($lienbd, $id) : null;

$titre_page = 'Admin — Essais';

require __DIR__ . '/../../vues/admin/essais_vue.php';