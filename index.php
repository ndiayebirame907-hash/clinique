<?php
// ============================================================
//  index.php — Page de connexion
// ============================================================
session_start();
require_once 'config.php';

// Si déjà connecté, rediriger
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim(mysqli_real_escape_string($conn, $_POST['email'] ?? ''));
    $mdp   = $_POST['mot_de_passe'] ?? '';

    if (empty($email) || empty($mdp)) {
        $erreur = 'Veuillez remplir tous les champs.';
    } else {
        $sql = "SELECT * FROM utilisateurs WHERE email = '$email' AND actif = 1 LIMIT 1";
        $res = mysqli_query($conn, $sql);

        if ($res && mysqli_num_rows($res) === 1) {
            $user = mysqli_fetch_assoc($res);
            if (password_verify($mdp, $user['mot_de_passe'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nom']     = $user['nom'];
                $_SESSION['prenom']  = $user['prenom'];
                $_SESSION['email']   = $user['email'];
                $_SESSION['role']    = $user['role'];

                // Si médecin, récupérer son ID médecin
                if ($user['role'] === 'medecin') {
                    $sql2 = "SELECT id FROM medecins WHERE utilisateur_id = {$user['id']} LIMIT 1";
                    $res2 = mysqli_query($conn, $sql2);
                    if ($res2 && mysqli_num_rows($res2) === 1) {
                        $m = mysqli_fetch_assoc($res2);
                        $_SESSION['medecin_id'] = $m['id'];
                    }
                }

                header('Location: dashboard.php');
                exit;
            } else {
                $erreur = 'Mot de passe incorrect.';
            }
        } else {
            $erreur = 'Aucun compte trouvé avec cet email.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Clinique SANTÉ PLUS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body class="login-body">

<div class="login-wrapper">

    <!-- Panneau gauche décoratif -->
    <div class="login-panel-left">
        <div class="login-deco">
            <div class="deco-cross">✚</div>
            <h1 class="deco-title">SANTÉ<br>PLUS</h1>
            <p class="deco-sub">Système de Gestion<br>des Rendez-Vous</p>
            <div class="deco-shapes">
                <div class="shape s1"></div>
                <div class="shape s2"></div>
                <div class="shape s3"></div>
            </div>
        </div>
    </div>

    <!-- Panneau droit : formulaire -->
    <div class="login-panel-right">
        <div class="login-form-box">
            <div class="login-logo-mini">✚</div>
            <h2 class="login-title">Bienvenue</h2>
            <p class="login-subtitle">Connectez-vous à votre espace</p>

            <?php if ($erreur): ?>
                <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
            <?php endif; ?>
            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'non_connecte'): ?>
                <div class="alert alert-error">Veuillez vous connecter pour accéder à cette page.</div>
            <?php endif; ?>

            <form method="POST" action="" class="login-form">
                <div class="form-group">
                    <label for="email">Adresse Email</label>
                    <input type="email" id="email" name="email"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           placeholder="votre@email.com" required autofocus>
                </div>

                <div class="form-group">
                    <label for="mot_de_passe">Mot de passe</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe"
                           placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-primary btn-full">
                    Se connecter →
                </button>
            </form>

            <div class="login-demo">
                <p><strong>Comptes de démonstration :</strong></p>
                <p>👩‍💼 Secrétaire : admin@clinique.sn</p>
                <p>🩺 Médecin : a.diallo@clinique.sn</p>
                <p><em>Mot de passe : password</em></p>
            </div>
        </div>
    </div>

</div>

</body>
</html>
