<?php
session_start();
require_once '../config.php';
require_once '../includes/auth.php';
verifier_role('admin');

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: liste.php'); exit; }

$patient = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM patients WHERE id=$id"));
if (!$patient) { header('Location: liste.php?error=Patient+introuvable'); exit; }

$titre_page = 'Modifier le Patient';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom     = trim(mysqli_real_escape_string($conn, $_POST['nom']     ?? ''));
    $prenom  = trim(mysqli_real_escape_string($conn, $_POST['prenom']  ?? ''));
    $dn      = mysqli_real_escape_string($conn, $_POST['date_naissance'] ?? '');
    $sexe    = in_array($_POST['sexe'] ?? '', ['M','F']) ? $_POST['sexe'] : 'M';
    $tel     = trim(mysqli_real_escape_string($conn, $_POST['telephone'] ?? ''));
    $email   = trim(mysqli_real_escape_string($conn, $_POST['email']   ?? ''));
    $adresse = trim(mysqli_real_escape_string($conn, $_POST['adresse'] ?? ''));

    if (!$nom || !$prenom) {
        $erreur = 'Le nom et le prénom sont obligatoires.';
    } else {
        $sql = "UPDATE patients SET nom='$nom', prenom='$prenom', date_naissance='$dn',
                sexe='$sexe', telephone='$tel', email='$email', adresse='$adresse'
                WHERE id=$id";
        if (mysqli_query($conn, $sql)) {
            header('Location: liste.php?success=Patient+modifié+avec+succès');
            exit;
        }
    }
    // Mettre à jour les données pour ré-affichage
    $patient = array_merge($patient, $_POST);
}

require_once '../includes/header.php';
?>

<div class="card form-card">
    <div class="card-header">
        <h3>✏ Modifier : <?= htmlspecialchars($patient['prenom'] . ' ' . $patient['nom']) ?></h3>
        <a href="liste.php" class="btn btn-secondary">← Retour</a>
    </div>

    <?php if ($erreur): ?>
        <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <form method="POST" class="form-grid" data-validate>
        <div class="form-group">
            <label>Nom *</label>
            <input type="text" name="nom" value="<?= htmlspecialchars($patient['nom']) ?>" required>
        </div>
        <div class="form-group">
            <label>Prénom *</label>
            <input type="text" name="prenom" value="<?= htmlspecialchars($patient['prenom']) ?>" required>
        </div>
        <div class="form-group">
            <label>Date de naissance</label>
            <input type="date" name="date_naissance" value="<?= $patient['date_naissance'] ?>">
        </div>
        <div class="form-group">
            <label>Sexe</label>
            <select name="sexe">
                <option value="M" <?= $patient['sexe'] === 'M' ? 'selected' : '' ?>>♂ Masculin</option>
                <option value="F" <?= $patient['sexe'] === 'F' ? 'selected' : '' ?>>♀ Féminin</option>
            </select>
        </div>
        <div class="form-group">
            <label>Téléphone</label>
            <input type="tel" name="telephone" value="<?= htmlspecialchars($patient['telephone']) ?>">
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($patient['email']) ?>">
        </div>
        <div class="form-group full-width">
            <label>Adresse</label>
            <textarea name="adresse" rows="3"><?= htmlspecialchars($patient['adresse']) ?></textarea>
        </div>
        <div class="form-actions full-width">
            <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
            <a href="liste.php" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
