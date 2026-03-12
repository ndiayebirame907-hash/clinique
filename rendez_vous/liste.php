<?php
session_start();
require_once '../config.php';
require_once '../includes/auth.php';
require_once '../includes/statut_badge.php';
verifier_role('admin');

$titre_page = 'Gestion des Rendez-Vous';

// Filtres
$filtre_statut = mysqli_real_escape_string($conn, $_GET['statut'] ?? '');
$filtre_date   = mysqli_real_escape_string($conn, $_GET['date']   ?? '');
$filtre_med    = (int)($_GET['medecin_id'] ?? 0);

$where_parts = [];
if ($filtre_statut) $where_parts[] = "rv.statut = '$filtre_statut'";
if ($filtre_date)   $where_parts[] = "rv.date_rdv = '$filtre_date'";
if ($filtre_med)    $where_parts[] = "rv.medecin_id = $filtre_med";
$where = $where_parts ? 'WHERE ' . implode(' AND ', $where_parts) : '';

$sql = "SELECT rv.*,
               CONCAT(p.prenom,' ',p.nom)  AS patient_nom,
               CONCAT(u.prenom,' ',u.nom)  AS medecin_nom,
               m.specialite
        FROM rendez_vous rv
        JOIN patients p   ON rv.patient_id  = p.id
        JOIN medecins m   ON rv.medecin_id  = m.id
        JOIN utilisateurs u ON m.utilisateur_id = u.id
        $where
        ORDER BY rv.date_rdv DESC, rv.heure_rdv DESC";
$rdvs = mysqli_query($conn, $sql);

// Liste médecins pour filtre
$meds_res = mysqli_query($conn, "SELECT m.id, CONCAT(u.prenom,' ',u.nom) AS nom FROM medecins m JOIN utilisateurs u ON m.utilisateur_id=u.id ORDER BY u.nom");

require_once '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3>📅 Rendez-Vous</h3>
        <a href="ajouter.php" class="btn btn-primary">+ Nouveau RDV</a>
    </div>

    <!-- Filtres -->
    <form method="GET" class="search-bar">
        <input type="date" name="date" value="<?= htmlspecialchars($filtre_date) ?>">
        <select name="medecin_id">
            <option value="">Tous les médecins</option>
            <?php while ($m = mysqli_fetch_assoc($meds_res)): ?>
            <option value="<?= $m['id'] ?>" <?= $filtre_med == $m['id'] ? 'selected' : '' ?>>
                Dr <?= htmlspecialchars($m['nom']) ?>
            </option>
            <?php endwhile; ?>
        </select>
        <select name="statut">
            <option value="">Tous les statuts</option>
            <?php foreach (['programmé','effectué','annulé','absent'] as $s): ?>
            <option value="<?= $s ?>" <?= $filtre_statut === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary">Filtrer</button>
        <a href="liste.php" class="btn btn-secondary">Tout afficher</a>
    </form>

    <?php if (mysqli_num_rows($rdvs) === 0): ?>
        <div class="empty-state"><div class="empty-icon">📅</div><p>Aucun rendez-vous trouvé.</p></div>
    <?php else: ?>
    <div class="table-responsive">
    <table class="table">
        <thead>
            <tr><th>Date</th><th>Heure</th><th>Patient</th><th>Médecin</th><th>Spécialité</th><th>Motif</th><th>Statut</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php while ($r = mysqli_fetch_assoc($rdvs)): ?>
            <tr>
                <td><?= date('d/m/Y', strtotime($r['date_rdv'])) ?></td>
                <td><strong><?= substr($r['heure_rdv'],0,5) ?></strong></td>
                <td><?= htmlspecialchars($r['patient_nom']) ?></td>
                <td>Dr <?= htmlspecialchars($r['medecin_nom']) ?></td>
                <td><span class="tag tag-teal"><?= htmlspecialchars($r['specialite']) ?></span></td>
                <td><?= htmlspecialchars(substr($r['motif'] ?? '',0,40)) ?></td>
                <td><?= statut_badge($r['statut']) ?></td>
                <td class="actions-cell">
                    <a href="modifier.php?id=<?= $r['id'] ?>" class="btn-icon" title="Modifier">✏</a>
                    <a href="annuler.php?id=<?= $r['id'] ?>" class="btn-icon danger"
                       data-confirm="Annuler ce rendez-vous ?" title="Annuler">✖</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
