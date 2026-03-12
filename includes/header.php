<?php
// ============================================================
//  includes/header.php — En-tête + Sidebar navigation
// ============================================================
if (session_status() === PHP_SESSION_NONE) session_start();
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

$page_courante = basename($_SERVER['PHP_SELF']);
$dossier_courant = basename(dirname($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($titre_page) ? htmlspecialchars($titre_page) . ' — ' : '' ?>Clinique SANTÉ PLUS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>

<div class="layout">

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">✚</div>
            <div>
                <div class="brand-name">SANTÉ PLUS</div>
                <div class="brand-sub">Clinique Médicale</div>
            </div>
        </div>

        <div class="sidebar-user">
            <div class="user-avatar"><?= strtoupper(substr($_SESSION['prenom'] ?? 'U', 0, 1) . substr($_SESSION['nom'] ?? 'U', 0, 1)) ?></div>
            <div class="user-info">
                <div class="user-name"><?= nom_complet() ?></div>
                <div class="user-role"><?= (($_SESSION['role'] ?? '') === 'admin') ? '⚙ Secrétaire' : '🩺 Médecin' ?></div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-title">MENU PRINCIPAL</div>

            <a href="<?= BASE_URL ?>/dashboard.php"
               class="nav-item <?= $page_courante === 'dashboard.php' ? 'active' : '' ?>">
                <span class="nav-icon">◈</span> Tableau de bord
            </a>

            <?php if (est_admin()): ?>
            <div class="nav-section-title">GESTION</div>

            <a href="<?= BASE_URL ?>/patients/liste.php"
               class="nav-item <?= $dossier_courant === 'patients' ? 'active' : '' ?>">
                <span class="nav-icon">👤</span> Patients
            </a>

            <a href="<?= BASE_URL ?>/medecins/liste.php"
               class="nav-item <?= $dossier_courant === 'medecins' ? 'active' : '' ?>">
                <span class="nav-icon">🩺</span> Médecins
            </a>

            <a href="<?= BASE_URL ?>/rendez_vous/liste.php"
               class="nav-item <?= $dossier_courant === 'rendez_vous' ? 'active' : '' ?>">
                <span class="nav-icon">📅</span> Rendez-vous
            </a>
            <?php endif; ?>

            <?php if (est_medecin()): ?>
            <div class="nav-section-title">MES CONSULTATIONS</div>

            <a href="<?= BASE_URL ?>/planning/index.php"
               class="nav-item <?= $dossier_courant === 'planning' ? 'active' : '' ?>">
                <span class="nav-icon">📋</span> Mon Planning
            </a>
            <?php endif; ?>
        </nav>

        <a href="<?= BASE_URL ?>/logout.php" class="sidebar-logout">
            <span>⬡</span> Déconnexion
        </a>
    </aside>

    <!-- ===== CONTENU PRINCIPAL ===== -->
    <main class="main-content">
        <div class="topbar">
            <h1 class="page-title"><?= isset($titre_page) ? htmlspecialchars($titre_page) : 'Tableau de bord' ?></h1>
            <div class="topbar-right">
                <span class="topbar-date">📅 <?= date('l d F Y') ?></span>
                <span class="topbar-clock" id="horloge">--:--:--</span>
            </div>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">✔ <?= htmlspecialchars($_GET['success']) ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">✖ <?= htmlspecialchars($_GET['error']) ?></div>
        <?php endif; ?>

        <div class="content-body">

<script src="<?= BASE_URL ?>/js/app.js"></script>