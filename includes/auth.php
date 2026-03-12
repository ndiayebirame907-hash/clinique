<?php
// ============================================================
//  includes/auth.php — Protection des pages par session
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function verifier_connexion() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . '/index.php?msg=non_connecte');
        exit;
    }
}

function verifier_role($role_requis) {
    verifier_connexion();
    if ($_SESSION['role'] !== $role_requis) {
        header('Location: ' . BASE_URL . '/dashboard.php?msg=acces_interdit');
        exit;
    }
}

function est_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function est_medecin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'medecin';
}

function nom_complet() {
    return htmlspecialchars($_SESSION['prenom'] . ' ' . $_SESSION['nom']);
}
