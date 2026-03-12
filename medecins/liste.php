<?php
session_start();
require_once '../config.php';
require_once '../includes/auth.php';
verifier_role('admin');

$titre_page = 'Gestion des Médecins';

// Filtre spécialité
$spec = trim(mysqli_real_escape_string($conn, $_GET['specialite'] ?? ''));

// Récupérer toutes les spécialités
$specs_res = mysqli_query($conn, "SELECT DISTINCT specialite FROM medecins ORDER BY specialite");
$specialites = [];
while ($s = mysqli_fetch_assoc($specs_res)) $specialites[] = $s['specialite'];

$where = $spec ? "AND m.specialite = '$spec'" : '';
$sql = "SELECT m.*, u.nom, u.prenom, u.email, u.actif
        FROM medecins m
        JOIN utilisateurs u ON m.utilisateur_id = u.id
        WHERE u.role = 'medecin' $where
        ORDER BY u.nom, u.prenom";
$medecins = mysqli_query($conn, $sql);

require_once '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3>🩺 Liste des Médecins</h3>
        <a href="ajouter.php" class="btn btn-primary">+ Ajouter un médecin</a>
    </div>

    <!-- Filtre spécialité -->
    <form method="GET" class="search-bar">
        <select name="specialite">
            <option value="">Toutes les spécialités</option>
            <?php foreach ($specialites as $s): ?>
            <option value="<?= htmlspecialchars($s) ?>" <?= $spec === $s ? 'selected' : '' ?>>
                <?= htmlspecialchars($s) ?>
            </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary">Filtrer</button>
        <?php if ($spec): ?>
        <a href="liste.php" class="btn btn-secondary">Effacer</a>
        <?php endif; ?>
    </form>

    <?php if (mysqli_num_rows($medecins) === 0): ?>
        <div class="empty-state"><div class="empty-icon">🩺</div><p>Aucun médecin trouvé.</p></div>
    <?php else: ?>
    <div class="table-responsive">
    <table class="table">
        <thead>
            <tr><th>#</th><th>Nom Complet</th><th>Spécialité</th><th>Email</th><th>Téléphone</th><th>Bureau</th><th>Statut</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php while ($m = mysqli_fetch_assoc($medecins)): ?>
            <tr>
                <td><?= $m['id'] ?></td>
                <td><strong>Dr <?= htmlspecialchars($m['prenom'] . ' ' . $m['nom']) ?></strong></td>
                <td><span class="tag tag-teal"><?= htmlspecialchars($m['specialite']) ?></span></td>
                <td><?= htmlspecialchars($m['email']) ?></td>
                <td><?= htmlspecialchars($m['telephone'] ?: '—') ?></td>
                <td><?= htmlspecialchars($m['bureau'] ?: '—') ?></td>
                <td><?= $m['actif'] ? '<span class="badge badge-green">✓ Actif</span>' : '<span class="badge badge-red">✗ Inactif</span>' ?></td>
                <td class="actions-cell">
                    <a href="modifier.php?id=<?= $m['id'] ?>" class="btn-icon" title="Modifier">✏</a>
                    <a href="supprimer.php?id=<?= $m['id'] ?>" class="btn-icon danger"
                       data-confirm="Supprimer ce médecin ?" title="Supprimer">🗑</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
