<?php
// ============================================================
//  config.php — Connexion à la base de données (MySQLi)
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Modifie selon ton environnement
define('DB_PASS', '');            // Modifie selon ton environnement
define('DB_NAME', 'clinique_sante_plus');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die('<div style="text-align:center;padding:50px;font-family:sans-serif;color:#c0392b;">
        <h2>⚠️ Erreur de connexion à la base de données</h2>
        <p>' . mysqli_connect_error() . '</p>
        <p>Vérifiez vos paramètres dans config.php</p>
    </div>');
}

mysqli_set_charset($conn, 'utf8mb4');

// URL de base du projet (à adapter)
define('BASE_URL', 'http://localhost/clinique');
