<?php
// ============================================================
//  ajax/verifier_conflit.php — Vérification conflit de RDV
//  Retourne JSON : { conflit: bool, medecin, heure, patient }
// ============================================================
session_start();
require_once '../config.php';
require_once '../includes/auth.php';
verifier_connexion();

header('Content-Type: application/json; charset=utf-8');

$mid   = (int)($_GET['medecin_id'] ?? 0);
$date  = mysqli_real_escape_string($conn, $_GET['date_rdv']  ?? '');
$heure = mysqli_real_escape_string($conn, $_GET['heure_rdv'] ?? '');
$rdvId = (int)($_GET['rdv_id'] ?? 0); // Exclure le RDV en cours (modification)

if (!$mid || !$date || !$heure) {
    echo json_encode(['conflit' => false]);
    exit;
}

$exclure = $rdvId ? "AND rv.id != $rdvId" : '';
$sql = "SELECT rv.heure_rdv,
               CONCAT(p.prenom,' ',p.nom)  AS patient,
               CONCAT(u.prenom,' ',u.nom)  AS medecin
        FROM rendez_vous rv
        JOIN patients p   ON rv.patient_id  = p.id
        JOIN medecins m   ON rv.medecin_id  = m.id
        JOIN utilisateurs u ON m.utilisateur_id = u.id
        WHERE rv.medecin_id = $mid
          AND rv.date_rdv   = '$date'
          AND rv.heure_rdv  = '$heure'
          AND rv.statut    != 'annulé'
          $exclure
        LIMIT 1";

$res = mysqli_query($conn, $sql);

if ($res && mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_assoc($res);
    echo json_encode([
        'conflit' => true,
        'medecin' => $row['medecin'],
        'heure'   => substr($row['heure_rdv'], 0, 5),
        'patient' => $row['patient'],
    ]);
} else {
    echo json_encode(['conflit' => false]);
}
