<?php
session_start();
require_once '../config.php';
require_once '../includes/auth.php';
verifier_role('admin');

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    // Récupérer l'utilisateur_id
    $m = mysqli_fetch_assoc(mysqli_query($conn, "SELECT utilisateur_id FROM medecins WHERE id=$id"));
    if ($m) {
        mysqli_query($conn, "DELETE FROM rendez_vous WHERE medecin_id=$id");
        mysqli_query($conn, "DELETE FROM medecins WHERE id=$id");
        mysqli_query($conn, "DELETE FROM utilisateurs WHERE id={$m['utilisateur_id']}");
        header('Location: liste.php?success=Médecin+supprimé');
    } else {
        header('Location: liste.php?error=Médecin+introuvable');
    }
} else {
    header('Location: liste.php?error=ID+invalide');
}
exit;
