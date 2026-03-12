<?php
session_start();
require_once '../config.php';
require_once '../includes/auth.php';
require_once '../includes/statut_badge.php';
verifier_role('admin');

$id = (int)($_GET['id'] ?? 0);
$rdv = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM rendez_vous WHERE id=$id"));
if (!$rdv) { header('Location: liste.php?error=RDV+introuvable'); exit; }

$titre_page = 'Modifier le Rendez-Vous';
$erreur = '';

$patients_res = mysqli_query($conn, "SELECT id, CONCAT(prenom,' ',nom) AS nom FROM patients ORDER BY nom");
$medecins_res = mysqli_query($conn, "SELECT m.id, CONCAT(u.prenom,' ',u.nom,' — ',m.specialite) AS label
                                     FROM medecins m JOIN utilisateurs u ON m.utilisateur_id=u.id ORDER BY u.nom");
$patients = []; while ($r = mysqli_fetch_assoc($patients_res)) $patients[] = $r;
$medecins = []; while ($r = mysqli_fetch_assoc($medecins_res)) $medecins[] = $r;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid    = (int)($_POST['patient_id']  ?? 0);
    $mid    = (int)($_POST['medecin_id']  ?? 0);
    $date   = mysqli_real_escape_string($conn, $_POST['date_rdv']  ?? '');
    $heure  = mysqli_real_escape_string($conn, $_POST['heure_rdv'] ?? '');
    $motif  = trim(mysqli_real_escape_string($conn, $_POST['motif'] ?? ''));
    $statut = in_array($_POST['statut'] ?? '', ['programmé','effectué','annulé','absent']) ? $_POST['statut'] : 'programmé';
    $note   = trim(mysqli_real_escape_string($conn, $_POST['note'] ?? ''));

    if (!$pid || !$mid || !$date || !$heure) {
        $erreur = 'Champs obligatoires manquants.';
    } else {
        // Conflit (exclure l'actuel)
        $chk = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT id FROM rendez_vous
             WHERE medecin_id=$mid AND date_rdv='$date' AND heure_rdv='$heure'
             AND statut != 'annulé' AND id != $id LIMIT 1"
        ));
        if ($chk) {
            $erreur = '⚠ Conflit : Ce médecin a déjà un rendez-vous à ce créneau.';
        } else {
            mysqli_query($conn, "UPDATE rendez_vous SET patient_id=$pid, medecin_id=$mid,
                date_rdv='$date', heure_rdv='$heure', motif='$motif',
                statut='$statut', note='$note' WHERE id=$id");
            header('Location: liste.php?success=Rendez-vous+modifié');
            exit;
        }
    }
    $rdv = array_merge($rdv, $_POST);
}

require_once '../includes/header.php';
?>

<div class="card form-card">
    <div class="card-header">
        <h3>✏ Modifier le RDV #<?= $id ?></h3>
        <a href="liste.php" class="btn btn-secondary">← Retour</a>
    </div>

    <?php if ($erreur): ?><div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>

    <form method="POST" class="form-grid" data-validate>
        <input type="hidden" id="rdv_id_courant" value="<?= $id ?>">
        <div class="form-group">
            <label>Patient *</label>
            <select name="patient_id" id="patient_id" required>
                <?php foreach ($patients as $p): ?>
                <option value="<?= $p['id'] ?>" <?= $rdv['patient_id'] == $p['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['nom']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Médecin *</label>
            <select name="medecin_id" id="medecin_id" required>
                <?php foreach ($medecins as $m): ?>
                <option value="<?= $m['id'] ?>" <?= $rdv['medecin_id'] == $m['id'] ? 'selected' : '' ?>>
                    Dr <?= htmlspecialchars($m['label']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Date *</label>
            <input type="date" name="date_rdv" id="date_rdv" value="<?= $rdv['date_rdv'] ?>" required>
        </div>
        <div class="form-group">
            <label>Heure *</label>
            <input type="time" name="heure_rdv" id="heure_rdv" value="<?= substr($rdv['heure_rdv'],0,5) ?>" required>
        </div>
        <div class="form-group">
            <label>Statut</label>
            <select name="statut">
                <?php foreach (['programmé','effectué','annulé','absent'] as $s): ?>
                <option value="<?= $s ?>" <?= $rdv['statut'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group full-width">
            <label>Motif</label>
            <textarea name="motif" id="motif" rows="2"><?= htmlspecialchars($rdv['motif'] ?? '') ?></textarea>
        </div>
        <div class="form-group full-width">
            <label>Note interne (médecin)</label>
            <textarea name="note" rows="2" placeholder="Observations, résultats..."><?= htmlspecialchars($rdv['note'] ?? '') ?></textarea>
        </div>
        <div class="form-actions full-width">
            <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
            <a href="liste.php" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<script src="<?= BASE_URL ?>/js/rendez_vous.js"></script>
<?php require_once '../includes/footer.php'; ?>
