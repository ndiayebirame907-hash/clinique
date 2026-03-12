<?php
session_start();
require_once '../config.php';
require_once '../includes/auth.php';
verifier_role('admin');

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    mysqli_query($conn, "DELETE FROM rendez_vous WHERE patient_id = $id");
    mysqli_query($conn, "DELETE FROM patients WHERE id = $id");
    header('Location: liste.php?success=Patient+supprimé');
} else {
    header('Location: liste.php?error=ID+invalide');
}
exit;
