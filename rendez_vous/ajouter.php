<?php
session_start();
require_once '../config.php';
require_once '../includes/auth.php';
verifier_role('admin');

$titre_page = 'Nouveau Rendez-Vous';
$erreur = '';

// Chargement des listes
$patients_res = mysqli_query($conn, "SELECT id, CONCAT(prenom,' ',nom) AS nom FROM patients ORDER BY nom");
$medecins_res = mysqli_query($conn, "SELECT m.id, CONCAT(u.prenom,' ',u.nom,' — ',m.specialite) AS label
                                     FROM medecins m JOIN utilisateurs u ON m.utilisateur_id=u.id
                                     WHERE u.actif=1 ORDER BY u.nom");
$patients = []; while ($r = mysqli_fetch_assoc($patients_res)) $patients[] = $r;
$medecins = []; while ($r = mysqli_fetch_assoc($medecins_res)) $medecins[] = $r;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid    = (int)($_POST['patient_id']  ?? 0);
    $mid    = (int)($_POST['medecin_id']  ?? 0);
    $date   = mysqli_real_escape_string($conn, $_POST['date_rdv']  ?? '');
    $heure  = mysqli_real_escape_string($conn, $_POST['heure_rdv'] ?? '');
    $motif  = trim(mysqli_real_escape_string($conn, $_POST['motif'] ?? ''));

    if (!$pid || !$mid || !$date || !$heure) {
        $erreur = 'Veuillez remplir tous les champs obligatoires.';
    } elseif (strtotime($date) < strtotime(date('Y-m-d'))) {
        $erreur = 'La date du rendez-vous ne peut pas être dans le passé.';
    } else {
        // ✅ Vérification du conflit : même médecin, même créneau
        $chk = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT id FROM rendez_vous
             WHERE medecin_id=$mid AND date_rdv='$date' AND heure_rdv='$heure'
             AND statut != 'annulé' LIMIT 1"
        ));
        if ($chk) {
            $erreur = '⚠ Conflit : Ce médecin a déjà un rendez-vous à ce créneau. Veuillez choisir une autre heure.';
        } else {
            $sql = "INSERT INTO rendez_vous (patient_id, medecin_id, date_rdv, heure_rdv, motif)
                    VALUES ($pid, $mid, '$date', '$heure', '$motif')";
            if (mysqli_query($conn, $sql)) {
                header('Location: liste.php?success=Rendez-vous+créé+avec+succès');
                exit;
            }
        }
    }
}

require_once '../includes/header.php';
?>

<div class="card form-card">
    <div class="card-header">
        <h3>📅 Nouveau Rendez-Vous</h3>
        <a href="liste.php" class="btn btn-secondary">← Retour</a>
    </div>

    <?php if ($erreur): ?><div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>

    <form method="POST" class="form-grid" data-validate>
        <div class="form-group">
            <label>Patient *</label>
            <select name="patient_id" id="patient_id" required>
                <option value="">— Sélectionner un patient —</option>
                <?php foreach ($patients as $p): ?>
                <option value="<?= $p['id'] ?>" <?= ($_POST['patient_id'] ?? '') == $p['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['nom']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Médecin *</label>
            <select name="medecin_id" id="medecin_id" required>
                <option value="">— Sélectionner un médecin —</option>
                <?php foreach ($medecins as $m): ?>
                <option value="<?= $m['id'] ?>" <?= ($_POST['medecin_id'] ?? '') == $m['id'] ? 'selected' : '' ?>>
                    Dr <?= htmlspecialchars($m['label']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Date *</label>
            <input type="date" name="date_rdv" id="date_rdv"
                   value="<?= htmlspecialchars($_POST['date_rdv'] ?? date('Y-m-d')) ?>"
                   min="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="form-group">
            <label>Heure *</label>
            <input type="time" name="heure_rdv" id="heure_rdv"
                   value="<?= htmlspecialchars($_POST['heure_rdv'] ?? '09:00') ?>"
                   min="08:00" max="18:00" step="1800" required>
        </div>
        <div class="form-group full-width">
            <div id="conflit-rdv"></div>
            <div id="creneaux-pris" style="margin-bottom:8px"></div>
        </div>
        <div class="form-group full-width">
            <label>Motif de la consultation</label>
            <textarea name="motif" id="motif" rows="3" placeholder="Décrivez le motif de la consultation..."><?= htmlspecialchars($_POST['motif'] ?? '') ?></textarea>
        </div>
        <div class="form-actions full-width">
            <button type="submit" class="btn btn-primary">💾 Créer le RDV</button>
            <a href="liste.php" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<script src="<?= BASE_URL ?>/js/rendez_vous.js"></script>
<?php require_once '../includes/footer.php'; ?>
