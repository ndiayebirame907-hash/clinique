<?php
session_start();
require_once '../config.php';
require_once '../includes/auth.php';
verifier_role('admin');

$id = (int)($_GET['id'] ?? 0);
$sql = "SELECT m.*, u.nom, u.prenom, u.email, u.actif
        FROM medecins m JOIN utilisateurs u ON m.utilisateur_id = u.id
        WHERE m.id = $id";
$med = mysqli_fetch_assoc(mysqli_query($conn, $sql));
if (!$med) { header('Location: liste.php?error=Médecin+introuvable'); exit; }

$titre_page = 'Modifier le Médecin';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom        = trim(mysqli_real_escape_string($conn, $_POST['nom']        ?? ''));
    $prenom     = trim(mysqli_real_escape_string($conn, $_POST['prenom']     ?? ''));
    $email      = trim(mysqli_real_escape_string($conn, $_POST['email']      ?? ''));
    $specialite = trim(mysqli_real_escape_string($conn, $_POST['specialite'] ?? ''));
    $tel        = trim(mysqli_real_escape_string($conn, $_POST['telephone']  ?? ''));
    $bureau     = trim(mysqli_real_escape_string($conn, $_POST['bureau']     ?? ''));
    $actif      = isset($_POST['actif']) ? 1 : 0;

    if (!$nom || !$prenom || !$email || !$specialite) {
        $erreur = 'Champs obligatoires manquants.';
    } else {
        mysqli_query($conn, "UPDATE utilisateurs SET nom='$nom',prenom='$prenom',email='$email',actif=$actif WHERE id={$med['utilisateur_id']}");
        mysqli_query($conn, "UPDATE medecins SET specialite='$specialite',telephone='$tel',bureau='$bureau' WHERE id=$id");

        if (!empty($_POST['nouveau_mdp'])) {
            $hash = password_hash($_POST['nouveau_mdp'], PASSWORD_DEFAULT);
            mysqli_query($conn, "UPDATE utilisateurs SET mot_de_passe='$hash' WHERE id={$med['utilisateur_id']}");
        }

        header('Location: liste.php?success=Médecin+modifié+avec+succès');
        exit;
    }
    $med = array_merge($med, $_POST);
}

require_once '../includes/header.php';
?>

<div class="card form-card">
    <div class="card-header">
        <h3>✏ Modifier Dr <?= htmlspecialchars($med['prenom'] . ' ' . $med['nom']) ?></h3>
        <a href="liste.php" class="btn btn-secondary">← Retour</a>
    </div>
    <?php if ($erreur): ?><div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>

    <form method="POST" class="form-grid" data-validate>
        <div class="form-group">
            <label>Nom *</label>
            <input type="text" name="nom" value="<?= htmlspecialchars($med['nom']) ?>" required>
        </div>
        <div class="form-group">
            <label>Prénom *</label>
            <input type="text" name="prenom" value="<?= htmlspecialchars($med['prenom']) ?>" required>
        </div>
        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" value="<?= htmlspecialchars($med['email']) ?>" required>
        </div>
        <div class="form-group">
            <label>Nouveau mot de passe <small>(laisser vide = inchangé)</small></label>
            <input type="password" name="nouveau_mdp">
        </div>
        <div class="form-group">
            <label>Spécialité *</label>
            <input type="text" name="specialite" value="<?= htmlspecialchars($med['specialite']) ?>" required>
        </div>
        <div class="form-group">
            <label>Téléphone</label>
            <input type="tel" name="telephone" value="<?= htmlspecialchars($med['telephone'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Bureau</label>
            <input type="text" name="bureau" value="<?= htmlspecialchars($med['bureau'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label class="checkbox-label">
                <input type="checkbox" name="actif" value="1" <?= $med['actif'] ? 'checked' : '' ?>>
                Compte actif
            </label>
        </div>
        <div class="form-actions full-width">
            <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
            <a href="liste.php" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
