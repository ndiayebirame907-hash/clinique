<?php
session_start();
require_once 'config.php';
require_once 'includes/auth.php';
require_once 'includes/statut_badge.php';
verifier_connexion();

$titre_page   = 'Tableau de bord';
$rdv_today    = null;
$stats_statut = [];
$nb_rdv_today = 0;
$nb_rdv_total = 0;
$nb_rdv_prog  = 0;
$nb_patients  = 0;
$nb_medecins  = 0;

// ---- Admin ----
if (est_admin()) {
    $r = mysqli_query($conn, "SELECT COUNT(*) AS n FROM patients");
    $nb_patients  = $r ? mysqli_fetch_assoc($r)['n'] : 0;
    $r = mysqli_query($conn, "SELECT COUNT(*) AS n FROM medecins");
    $nb_medecins  = $r ? mysqli_fetch_assoc($r)['n'] : 0;
    $r = mysqli_query($conn, "SELECT COUNT(*) AS n FROM rendez_vous WHERE date_rdv = CURDATE()");
    $nb_rdv_today = $r ? mysqli_fetch_assoc($r)['n'] : 0;
    $r = mysqli_query($conn, "SELECT COUNT(*) AS n FROM rendez_vous WHERE statut='programm\xc3\xa9'");
    $nb_rdv_total = $r ? mysqli_fetch_assoc($r)['n'] : 0;

    $rdv_today = mysqli_query($conn,
        "SELECT rv.*, CONCAT(p.prenom,' ',p.nom) AS patient_nom,
                CONCAT(u.prenom,' ',u.nom) AS medecin_nom, m.specialite
         FROM rendez_vous rv
         JOIN patients p     ON rv.patient_id    = p.id
         JOIN medecins m     ON rv.medecin_id    = m.id
         JOIN utilisateurs u ON m.utilisateur_id = u.id
         WHERE rv.date_rdv = CURDATE()
         ORDER BY rv.heure_rdv ASC LIMIT 10");

    $rs = mysqli_query($conn, "SELECT statut, COUNT(*) AS n FROM rendez_vous GROUP BY statut");
    if ($rs) while ($row = mysqli_fetch_assoc($rs)) $stats_statut[$row['statut']] = $row['n'];
}

// ---- Médecin ----
if (est_medecin()) {
    if (empty($_SESSION['medecin_id'])) {
        $uid = (int)$_SESSION['user_id'];
        $rm  = mysqli_query($conn, "SELECT id FROM medecins WHERE utilisateur_id=$uid LIMIT 1");
        if ($rm && mysqli_num_rows($rm) > 0)
            $_SESSION['medecin_id'] = mysqli_fetch_assoc($rm)['id'];
    }
    $mid = (int)($_SESSION['medecin_id'] ?? 0);
    if ($mid > 0) {
        $r = mysqli_query($conn, "SELECT COUNT(*) AS n FROM rendez_vous WHERE medecin_id=$mid AND date_rdv=CURDATE()");
        $nb_rdv_today = $r ? mysqli_fetch_assoc($r)['n'] : 0;
        $r = mysqli_query($conn, "SELECT COUNT(*) AS n FROM rendez_vous WHERE medecin_id=$mid AND statut='programm\xc3\xa9'");
        $nb_rdv_prog  = $r ? mysqli_fetch_assoc($r)['n'] : 0;
        $rdv_today = mysqli_query($conn,
            "SELECT rv.*, CONCAT(p.prenom,' ',p.nom) AS patient_nom
             FROM rendez_vous rv JOIN patients p ON rv.patient_id=p.id
             WHERE rv.medecin_id=$mid AND rv.date_rdv=CURDATE()
             ORDER BY rv.heure_rdv ASC");
    }
}

require_once 'includes/header.php';
?>

<?php if (est_admin()): ?>
<div class="stats-grid">
    <div class="stat-card stat-blue"><div class="stat-icon">👤</div><div class="stat-info"><div class="stat-number"><?= $nb_patients ?></div><div class="stat-label">Patients</div></div></div>
    <div class="stat-card stat-teal"><div class="stat-icon">🩺</div><div class="stat-info"><div class="stat-number"><?= $nb_medecins ?></div><div class="stat-label">Médecins</div></div></div>
    <div class="stat-card stat-green"><div class="stat-icon">📅</div><div class="stat-info"><div class="stat-number"><?= $nb_rdv_today ?></div><div class="stat-label">RDV Aujourd'hui</div></div></div>
    <div class="stat-card stat-orange"><div class="stat-icon">⏳</div><div class="stat-info"><div class="stat-number"><?= $nb_rdv_total ?></div><div class="stat-label">RDV Programmés</div></div></div>
</div>
<div class="stats-bar-row">
<?php foreach(['programmé'=>'🔵','effectué'=>'🟢','annulé'=>'🔴','absent'=>'🟡'] as $s=>$ico): ?>
    <div class="stats-bar-item"><span><?= $ico ?> <?= ucfirst($s) ?></span><strong><?= $stats_statut[$s] ?? 0 ?></strong></div>
<?php endforeach; ?>
</div>
<div class="card">
    <div class="card-header"><h3>📊 Répartition des Rendez-Vous par Statut</h3></div>
    <div style="padding:24px">
        <canvas id="graphiqueStatuts"
            data-labels='<?= json_encode(array_keys($stats_statut)) ?>'
            data-valeurs='<?= json_encode(array_values($stats_statut)) ?>'
            style="width:100%;display:block"></canvas>
    </div>
</div>
<?php endif; ?>

<?php if (est_medecin()): ?>
<div class="stats-grid">
    <div class="stat-card stat-blue"><div class="stat-icon">📅</div><div class="stat-info"><div class="stat-number"><?= $nb_rdv_today ?></div><div class="stat-label">RDV Aujourd'hui</div></div></div>
    <div class="stat-card stat-teal"><div class="stat-icon">⏳</div><div class="stat-info"><div class="stat-number"><?= $nb_rdv_prog ?></div><div class="stat-label">RDV à venir</div></div></div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h3>📋 Rendez-vous d'aujourd'hui</h3>
        <?php if (est_admin()): ?>
        <a href="<?= BASE_URL ?>/rendez_vous/ajouter.php" class="btn btn-primary btn-sm">+ Nouveau RDV</a>
        <?php endif; ?>
    </div>
    <?php if (!$rdv_today || mysqli_num_rows($rdv_today) === 0): ?>
        <div class="empty-state"><div class="empty-icon">📭</div><p>Aucun rendez-vous prévu aujourd'hui.</p></div>
    <?php else: ?>
    <div class="table-responsive">
    <table class="table">
        <thead><tr>
            <th>Heure</th><th>Patient</th>
            <?php if (est_admin()): ?><th>Médecin</th><th>Spécialité</th><?php endif; ?>
            <th>Motif</th><th>Statut</th><th>Action</th>
        </tr></thead>
        <tbody>
        <?php while ($rdv = mysqli_fetch_assoc($rdv_today)): ?>
        <tr>
            <td><strong><?= substr($rdv['heure_rdv'],0,5) ?></strong></td>
            <td><?= htmlspecialchars($rdv['patient_nom']) ?></td>
            <?php if (est_admin()): ?>
            <td><?= htmlspecialchars($rdv['medecin_nom']) ?></td>
            <td><span class="tag"><?= htmlspecialchars($rdv['specialite']) ?></span></td>
            <?php endif; ?>
            <td><?= htmlspecialchars(substr($rdv['motif'] ?? '',0,40)) ?></td>
            <td><?= statut_badge($rdv['statut']) ?></td>
            <td>
                <?php if (est_admin()): ?>
                <a href="<?= BASE_URL ?>/rendez_vous/modifier.php?id=<?= $rdv['id'] ?>" class="btn-icon" title="Modifier">✏</a>
                <?php else: ?>
                <a href="<?= BASE_URL ?>/planning/index.php" class="btn btn-sm btn-primary">Planning</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    </div>
    <?php endif; ?>
</div>

<script src="<?= BASE_URL ?>/js/dashboard.js"></script>
<?php require_once 'includes/footer.php'; ?>