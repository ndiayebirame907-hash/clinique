<?php
session_start();
require_once '../config.php';
require_once '../includes/auth.php';
verifier_role('admin');

$titre_page = 'Ajouter un Médecin';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom        = trim(mysqli_real_escape_string($conn, $_POST['nom']        ?? ''));
    $prenom     = trim(mysqli_real_escape_string($conn, $_POST['prenom']     ?? ''));
    $email      = trim(mysqli_real_escape_string($conn, $_POST['email']      ?? ''));
    $mdp        = $_POST['mot_de_passe'] ?? '';
    $specialite = trim(mysqli_real_escape_string($conn, $_POST['specialite'] ?? ''));
    $tel        = trim(mysqli_real_escape_string($conn, $_POST['telephone']  ?? ''));
    $bureau     = trim(mysqli_real_escape_string($conn, $_POST['bureau']     ?? ''));

    if (!$nom || !$prenom || !$email || !$mdp || !$specialite) {
        $erreur = 'Tous les champs marqués * sont obligatoires.';
    } else {
        // Vérifier email unique
        $chk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM utilisateurs WHERE email='$email'"));
        if ($chk) {
            $erreur = 'Cet email est déjà utilisé.';
        } else {
            $hash = password_hash($mdp, PASSWORD_DEFAULT);
            $sql  = "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES ('$nom','$prenom','$email','$hash','medecin')";
            if (mysqli_query($conn, $sql)) {
                $uid = mysqli_insert_id($conn);
                mysqli_query($conn, "INSERT INTO medecins (utilisateur_id, specialite, telephone, bureau) VALUES ($uid,'$specialite','$tel','$bureau')");
                header('Location: liste.php?success=Médecin+ajouté+avec+succès');
                exit;
            }
        }
    }
}

require_once '../includes/header.php';
?>

<div class="card form-card">
    <div class="card-header">
        <h3>➕ Nouveau Médecin</h3>
        <a href="liste.php" class="btn btn-secondary">← Retour</a>
    </div>

    <?php if ($erreur): ?><div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>

    <form method="POST" class="form-grid" data-validate>
        <div class="form-group">
            <label>Nom *</label>
            <input type="text" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>Prénom *</label>
            <input type="text" name="prenom" value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>Email (connexion) *</label>
            <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>Mot de passe *</label>
            <input type="password" name="mot_de_passe" required>
        </div>
        <div class="form-group">
            <label>Spécialité *</label>
            <input type="text" name="specialite" value="<?= htmlspecialchars($_POST['specialite'] ?? '') ?>"
                   placeholder="Ex: Cardiologie, Pédiatrie..." required>
        </div>
        <div class="form-group">
            <label>Téléphone</label>
            <input type="tel" name="telephone" value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Bureau</label>
            <input type="text" name="bureau" value="<?= htmlspecialchars($_POST['bureau'] ?? '') ?>"
                   placeholder="Ex: Bureau 101">
        </div>
        <div class="form-actions full-width">
            <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
            <a href="liste.php" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
