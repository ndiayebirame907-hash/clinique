<?php
session_start();
require_once '../config.php';
require_once '../includes/auth.php';
verifier_role('admin');

$titre_page = 'Gestion des Patients';

// Recherche
$search = trim(mysqli_real_escape_string($conn, $_GET['q'] ?? ''));
$where  = $search ? "WHERE nom LIKE '%$search%' OR prenom LIKE '%$search%' OR telephone LIKE '%$search%'" : '';
$patients = mysqli_query($conn, "SELECT * FROM patients $where ORDER BY nom, prenom");

require_once '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3>👤 Liste des Patients</h3>
        <a href="ajouter.php" class="btn btn-primary">+ Ajouter un patient</a>
    </div>

    <!-- Recherche en temps réel JS -->
    <div style="padding:12px 24px;border-bottom:1px solid #edf2fb;background:#fafcff;display:flex;gap:10px;align-items:center">
        <input type="text" id="rechercheTableau" placeholder="🔍 Filtrer la liste en temps réel..."
               style="max-width:320px;padding:8px 14px;border:1.5px solid #cdd9ef;border-radius:7px;font-family:Nunito,sans-serif">
        <span id="compteurResultats" style="font-size:13px;color:#64748b;font-weight:600"></span>
    </div>
    <!-- Barre de recherche PHP -->
    <form method="GET" class="search-bar">
        <input type="text" name="q" value="<?= htmlspecialchars($search) ?>"
               placeholder="🔍 Rechercher par nom, prénom, téléphone...">
        <button type="submit" class="btn btn-primary">Rechercher</button>
        <?php if ($search): ?>
        <a href="liste.php" class="btn btn-secondary">Effacer</a>
        <?php endif; ?>
    </form>

    <?php if (mysqli_num_rows($patients) === 0): ?>
        <div class="empty-state">
            <div class="empty-icon">👤</div>
            <p>Aucun patient trouvé<?= $search ? ' pour "' . htmlspecialchars($search) . '"' : '' ?>.</p>
        </div>
    <?php else: ?>
    <div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom Complet</th>
                <th>Date de naissance</th>
                <th>Sexe</th>
                <th>Téléphone</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($p = mysqli_fetch_assoc($patients)): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><strong><?= htmlspecialchars($p['prenom'] . ' ' . $p['nom']) ?></strong></td>
                <td><?= $p['date_naissance'] ? date('d/m/Y', strtotime($p['date_naissance'])) : '—' ?></td>
                <td><?= $p['sexe'] === 'M' ? '♂ Homme' : '♀ Femme' ?></td>
                <td><?= htmlspecialchars($p['telephone'] ?: '—') ?></td>
                <td><?= htmlspecialchars($p['email'] ?: '—') ?></td>
                <td class="actions-cell">
                    <a href="historique.php?id=<?= $p['id'] ?>" class="btn-icon" title="Historique RDV">📋</a>
                    <a href="modifier.php?id=<?= $p['id'] ?>" class="btn-icon" title="Modifier">✏</a>
                    <a href="supprimer.php?id=<?= $p['id'] ?>" class="btn-icon danger"
                       data-confirm="Supprimer ce patient ?" title="Supprimer">🗑</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
