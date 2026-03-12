<?php
session_start();
require_once '../config.php';
require_once '../includes/auth.php';
verifier_role('admin');
require_once '../includes/statut_badge.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: liste.php'); exit; }

$patient = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM patients WHERE id=$id"));
if (!$patient) { header('Location: liste.php?error=Patient+introuvable'); exit; }

$titre_page = 'Historique — ' . $patient['prenom'] . ' ' . $patient['nom'];

$sql = "SELECT rv.*, CONCAT(u.prenom,' ',u.nom) AS medecin_nom, m.specialite
        FROM rendez_vous rv
        JOIN medecins m ON rv.medecin_id = m.id
        JOIN utilisateurs u ON m.utilisateur_id = u.id
        WHERE rv.patient_id = $id
        ORDER BY rv.date_rdv DESC, rv.heure_rdv DESC";
$rdvs = mysqli_query($conn, $sql);

require_once '../includes/header.php';
?>

<div class="patient-header card">
    <div class="patient-avatar"><?= strtoupper(substr($patient['prenom'],0,1).substr($patient['nom'],0,1)) ?></div>
    <div>
        <h2><?= htmlspecialchars($patient['prenom'] . ' ' . $patient['nom']) ?></h2>
        <p>📅 <?= $patient['date_naissance'] ? date('d/m/Y', strtotime($patient['date_naissance'])) : 'N/A' ?>
           &nbsp;|&nbsp; <?= $patient['sexe'] === 'M' ? '♂ Homme' : '♀ Femme' ?>
           &nbsp;|&nbsp; 📞 <?= htmlspecialchars($patient['telephone'] ?: 'N/A') ?>
           &nbsp;|&nbsp; ✉ <?= htmlspecialchars($patient['email'] ?: 'N/A') ?>
        </p>
    </div>
    <a href="liste.php" class="btn btn-secondary" style="margin-left:auto">← Retour</a>
</div>

<div class="card">
    <div class="card-header">
        <h3>📋 Historique des Rendez-vous</h3>
        <span class="badge badge-blue"><?= mysqli_num_rows($rdvs) ?> RDV</span>
    </div>

    <?php if (mysqli_num_rows($rdvs) === 0): ?>
        <div class="empty-state"><div class="empty-icon">📭</div><p>Aucun rendez-vous enregistré.</p></div>
    <?php else: ?>
    <div class="table-responsive">
    <table class="table">
        <thead>
            <tr><th>Date</th><th>Heure</th><th>Médecin</th><th>Spécialité</th><th>Motif</th><th>Statut</th></tr>
        </thead>
        <tbody>
        <?php while ($r = mysqli_fetch_assoc($rdvs)): ?>
            <tr>
                <td><?= date('d/m/Y', strtotime($r['date_rdv'])) ?></td>
                <td><?= substr($r['heure_rdv'],0,5) ?></td>
                <td><?= htmlspecialchars($r['medecin_nom']) ?></td>
                <td><span class="tag"><?= htmlspecialchars($r['specialite']) ?></span></td>
                <td><?= htmlspecialchars(substr($r['motif'] ?? '',0,50)) ?></td>
                <td><?= statut_badge($r['statut']) ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
