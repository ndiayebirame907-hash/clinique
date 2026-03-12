<?php
// ============================================================
//  ajax/creneaux_pris.php — Créneaux pris par médecin/date
//  Retourne JSON : [{ heure: "09:00" }, ...]
// ============================================================
session_start();
require_once '../config.php';
require_once '../includes/auth.php';
verifier_connexion();

header('Content-Type: application/json; charset=utf-8');

$mid  = (int)($_GET['medecin_id'] ?? 0);
$date = mysqli_real_escape_string($conn, $_GET['date_rdv'] ?? '');

if (!$mid || !$date) {
    echo json_encode([]);
    exit;
}

$sql = "SELECT heure_rdv FROM rendez_vous
        WHERE medecin_id = $mid AND date_rdv = '$date' AND statut != 'annulé'
        ORDER BY heure_rdv ASC";
$res = mysqli_query($conn, $sql);

$creneaux = [];
while ($row = mysqli_fetch_assoc($res)) {
    $creneaux[] = ['heure' => substr($row['heure_rdv'], 0, 5)];
}

echo json_encode($creneaux);
