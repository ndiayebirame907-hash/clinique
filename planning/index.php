<?php
session_start();
require_once '../config.php';
require_once '../includes/auth.php';
require_once '../includes/statut_badge.php';
verifier_role('medecin');

$titre_page = 'Mon Planning';
$mid = (int)$_SESSION['medecin_id'];

// Mise à jour de statut
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['statut'], $_POST['rdv_id'])) {
    $rid    = (int)$_POST['rdv_id'];
    $statut = in_array($_POST['statut'], ['programmé','effectué','annulé','absent']) ? $_POST['statut'] : 'programmé';
    $note   = trim(mysqli_real_escape_string($conn, $_POST['note'] ?? ''));
    mysqli_query($conn, "UPDATE rendez_vous SET statut='$statut', note='$note'
                         WHERE id=$rid AND medecin_id=$mid");
    header('Location: index.php?success=Statut+mis+à+jour');
    exit;
}

// Filtre date (défaut = aujourd'hui)
$date_filtre = mysqli_real_escape_string($conn, $_GET['date'] ?? date('Y-m-d'));

$rdvs = mysqli_query($conn,
    "SELECT rv.*, CONCAT(p.prenom,' ',p.nom) AS patient_nom, p.telephone, p.date_naissance
     FROM rendez_vous rv
     JOIN patients p ON rv.patient_id = p.id
     WHERE rv.medecin_id = $mid AND rv.date_rdv = '$date_filtre'
     ORDER BY rv.heure_rdv ASC"
);

// Info médecin
$info_med = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT m.specialite, m.bureau, CONCAT(u.prenom,' ',u.nom) AS nom
     FROM medecins m JOIN utilisateurs u ON m.utilisateur_id=u.id
     WHERE m.id=$mid"
));

require_once '../includes/header.php';
?>

<!-- Info médecin -->
<div class="medecin-banner">
    <div class="medecin-avatar">🩺</div>
    <div>
        <h2>Dr <?= htmlspecialchars($info_med['nom']) ?></h2>
        <span class="tag tag-teal"><?= htmlspecialchars($info_med['specialite']) ?></span>
        <?php if ($info_med['bureau']): ?>
        <span class="tag">📍 <?= htmlspecialchars($info_med['bureau']) ?></span>
        <?php endif; ?>
    </div>
</div>

<!-- Sélection date -->
<div class="card">
    <form method="GET" class="search-bar">
        <label style="font-weight:600">Consulter le planning du :</label>
        <input type="date" name="date" value="<?= $date_filtre ?>">
        <button type="submit" class="btn btn-primary">Afficher</button>
        <a href="index.php" class="btn btn-secondary">Aujourd'hui</a>
    </form>
</div>

<!-- Planning du jour -->
<div class="card">
    <div class="card-header">
        <h3>📋 Planning du <?= date('d/m/Y', strtotime($date_filtre)) ?></h3>
        <span class="badge badge-blue"><?= mysqli_num_rows($rdvs) ?> RDV</span>
    </div>

    <?php if (mysqli_num_rows($rdvs) === 0): ?>
        <div class="empty-state"><div class="empty-icon">📭</div><p>Aucun rendez-vous ce jour.</p></div>
    <?php else: ?>
    <?php while ($r = mysqli_fetch_assoc($rdvs)):
        $age = $r['date_naissance'] ? floor((time() - strtotime($r['date_naissance'])) / 31557600) . ' ans' : 'N/A';
    ?>
    <div class="rdv-card rdv-statut-<?= $r['statut'] ?>">
        <div class="rdv-time"><?= substr($r['heure_rdv'],0,5) ?></div>
        <div class="rdv-body">
            <div class="rdv-patient"><?= htmlspecialchars($r['patient_nom']) ?></div>
            <div class="rdv-meta">
                🎂 <?= $age ?> &nbsp;|&nbsp; 📞 <?= htmlspecialchars($r['telephone'] ?: 'N/A') ?>
            </div>
            <?php if ($r['motif']): ?>
            <div class="rdv-motif">💬 <?= htmlspecialchars($r['motif']) ?></div>
            <?php endif; ?>
            <?php if ($r['note']): ?>
            <div class="rdv-note">📝 <?= htmlspecialchars($r['note']) ?></div>
            <?php endif; ?>
        </div>
        <div class="rdv-status-area">
            <?= statut_badge($r['statut']) ?>
            <form method="POST" class="statut-form">
                <input type="hidden" name="rdv_id" value="<?= $r['id'] ?>">
                <select name="statut" class="select-statut">
                    <?php foreach (['programmé','effectué','annulé','absent'] as $s): ?>
                    <option value="<?= $s ?>" <?= $r['statut'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="note" value="<?= htmlspecialchars($r['note'] ?? '') ?>"
                       placeholder="Note interne..." class="note-input">
                <button type="submit" class="btn btn-sm btn-primary">✔ Mettre à jour</button>
            </form>
        </div>
    </div>
    <?php endwhile; ?>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
