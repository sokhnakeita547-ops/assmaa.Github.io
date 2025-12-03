<?php
session_start();
require 'config.php';

// Si l'admin est déjà connecté
if (isset($_SESSION['UtilisateurId']) && isset($_SESSION['Role']) && $_SESSION['Role'] === 'administrateur') {
    header("Location: dashboard.php");
    exit;
}

$erreur = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {

        // Vérification admin
        $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE Email = ? AND Role = 'administrateur'");
        $stmt->execute([$email]);
        $administrateur = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($administrateur) {

            // Vérification mot de passe non hashé
            if ($password === $administrateur['Mot_de_passe']) {

                // Sessions admin
                $_SESSION['UtilisateurId'] = $administrateur['UtilisateurId'];
                $_SESSION['Role'] = $administrateur['Role'];
                $_SESSION['Nom'] = $administrateur['Nom'];

                header("Location: dashboard.php");
                exit;

            } else {
                $erreur = "Mot de passe incorrect.";
            }
        } else {
            $erreur = "Administrateur introuvable.";
        }

    } else {
        $erreur = "Veuillez remplir tous les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion Administrateur</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Connexion Administrateur</h2>
    <?php if ($erreur): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Email :</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Mot de passe :</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Se connecter</button>
    </form>
</div>
</body>
</html>
