<?php
session_start();
require_once '../config.php';
require_once '../includes/auth.php';
verifier_role('admin');

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    mysqli_query($conn, "UPDATE rendez_vous SET statut='annulé' WHERE id=$id");
    header('Location: liste.php?success=Rendez-vous+annulé');
} else {
    header('Location: liste.php?error=ID+invalide');
}
exit;
