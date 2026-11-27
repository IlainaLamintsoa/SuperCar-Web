<?php
// ============================================================
//  vues/admin/essais_vue.php  —  VUE : demandes d'essai
//  Reçoit : $essais, $detail, $filtre, $succes, $statuts_labels, $statuts_class.
// ============================================================
require __DIR__ . '/layout_haut.php';
?>

<div class="page">
<div class="page-header">
    <h2>Demandes d'essai</h2>
    <span class="page-sub"><?= count($essais) ?> demandes</span>
</div>

<?php if ($succes): ?>
<div class="alert success">✓ Mise à jour effectuée.</div>
<?php endif; ?>

<!-- FILTRES -->
<div class="filtres">
    <a href="admin_essais.php" class="btn <?= $filtre===''?'btn-primary':'btn-ghost' ?>">Tout</a>
    <a href="?filtre=<?= urlencode('En attente') ?>" class="btn <?= $filtre==='En attente'?'btn-primary':'btn-ghost' ?>">En attente</a>
    <a href="?filtre=<?= urlencode('Confirmé') ?>" class="btn <?= $filtre==='Confirmé'?'btn-primary':'btn-ghost' ?>">Confirmés</a>
    <a href="?filtre=<?= urlencode('Refusé') ?>" class="btn <?= $filtre==='Refusé'?'btn-primary':'btn-ghost' ?>">Refusés</a>
    <a href="?filtre=<?= urlencode('Terminé') ?>" class="btn <?= $filtre==='Terminé'?'btn-primary':'btn-ghost' ?>">Terminés</a>
</div>

<div class="table-wrap">
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Client</th>
            <th>Voiture</th>
            <th>Date souhaitée</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php if (empty($essais)): ?>
    <tr><td colspan="6" class="empty-sm">Aucune demande.</td></tr>
    <?php else: ?>
    <?php foreach ($essais as $e): ?>
    <tr>
        <td class="cell-mono-dim"><?= (int)$e['id_demande'] ?></td>
        <td>
            <div class="cell-titre"><?= e($e['nom'].' '.$e['prenom']) ?></div>
            <div class="cell-sous"><?= e($e['email']) ?></div>
        </td>
        <td><?= e($e['model']) ?></td>
        <td class="cell-mono"><?= $e['date_essai_proposee'] ? date('d/m/Y', strtotime($e['date_essai_proposee'])) : '—' ?></td>
        <td><span class="badge <?= $statuts_class[$e['statut']] ?? 'badge-wait' ?>"><?= e($statuts_labels[$e['statut']] ?? $e['statut']) ?></span></td>
        <td>
            <div class="actions">
                <!-- "Gérer" reste un LIEN : il ne fait qu'afficher un formulaire. -->
                <a class="btn btn-ghost btn-sm" href="?action=detail&id=<?= (int)$e['id_demande'] ?>">Gérer</a>

                <!-- "Supprimer" est un FORMULAIRE POST : il modifie la base,
                     donc il ne doit pas être déclenchable par une simple adresse. -->
                <form method="POST" class="form-action">
                    <?php csrf_champ(); ?>
                    <input type="hidden" name="id_suppr" value="<?= (int)$e['id_demande'] ?>">
                    <button class="btn btn-danger btn-sm" name="supprimer"
                            data-confirm="Supprimer cette demande ?">✕</button>
                </form>
            </div>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>
</div>

</div><!-- /page -->

<!-- FENÊTRE DÉTAIL -->
<?php if ($detail): ?>
<div class="modal-overlay open" id="modalOverlay" data-close-href="admin_essais.php">
<div class="modal">
    <h3>Demande #<?= (int)$detail['id_demande'] ?></h3>

    <div class="form-2col">
        <div>
            <div class="info-libelle">Client</div>
            <div class="info-valeur"><?= e($detail['nom'].' '.$detail['prenom']) ?></div>
            <div class="info-detail"><?= e($detail['email']) ?></div>
            <div class="info-detail"><?= e($detail['telephone']) ?></div>
        </div>
        <div>
            <div class="info-libelle">Voiture</div>
            <div class="info-valeur"><?= e($detail['model']) ?></div>
            <div class="info-detail">Date : <?= $detail['date_essai_proposee'] ? date('d/m/Y', strtotime($detail['date_essai_proposee'])) : '—' ?></div>
        </div>
    </div>

    <form method="POST">

        <!-- Jeton anti-CSRF : prouve que le formulaire vient bien de notre site -->
        <?php csrf_champ(); ?>

        <input type="hidden" name="id_demande" value="<?= (int)$detail['id_demande'] ?>">
        <div class="form-group espace-sm">
            <label class="form-label">Statut</label>
            <select class="form-select" name="statut">
                <?php foreach ($statuts_labels as $val => $lib): ?>
                <option value="<?= e($val) ?>" <?= $detail['statut']===$val?'selected':'' ?>><?= e($lib) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Commentaire</label>
            <textarea class="form-textarea" name="commentaire"><?= e($detail['commentaire'] ?? '') ?></textarea>
        </div>
        <div class="modal-footer">
            <a href="admin_essais.php" class="btn btn-ghost">Fermer</a>
            <button class="btn btn-primary" name="set_statut">Enregistrer</button>
        </div>
    </form>
</div>
</div>
<?php endif; ?>

<script src="../js/admin/essais.js"></script>

<?php require __DIR__ . '/layout_bas.php'; ?>