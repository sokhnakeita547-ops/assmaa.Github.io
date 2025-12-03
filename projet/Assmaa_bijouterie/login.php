<?php
include 'config.php'; 
// NE PAS METTRE header.php ici

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = $_POST['email'];
    $mdp = $_POST['mdp'];

    $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE Email = :email");
    $stmt->execute([':email' => $email]);

    $u = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($u && $mdp == $u['Mot_de_passe']) {

        if(session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION['UtilisateurId'] = $u['UtilisateurId'];
        $_SESSION['Role'] = $u['Role'];

        if($u['Role'] === 'administrateur'){
            header("Location: admin/dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit;

    } else {
        $erreur = "Email ou mot de passe incorrect";
    }
}
?>

<?php include 'header.php'; ?> 
<!-- MAINTENANT tu peux afficher le menu -->

<div class="login-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="login-card">
                    <!-- En-tête de la carte -->
                    <div class="login-header">
                        <div class="login-icon">
                            <i class="fas fa-gem"></i>
                        </div>
                        <h2 class="login-title">Connexion</h2>
                        <p class="login-subtitle">Accédez à votre compte Assmaa Bijouterie</p>
                    </div>

                    <!-- Messages d'erreur -->
                    <?php if(isset($erreur)) : ?>
                        <div class="alert alert-custom alert-danger">
                            <i class="fas fa-exclamation-circle"></i>
                            <?= $erreur ?>
                        </div>
                    <?php endif; ?>

                    <!-- Formulaire -->
                    <form method="post" class="login-form">
                        <div class="form-group">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope"></i>
                                Adresse email
                            </label>
                            <input type="email" name="email" id="email" class="form-control custom-input" 
                                   placeholder="votre@email.com" required>
                        </div>

                        <div class="form-group">
                            <label for="mdp" class="form-label">
                                <i class="fas fa-lock"></i>
                                Mot de passe
                            </label>
                            <input type="password" name="mdp" id="mdp" class="form-control custom-input" 
                                   placeholder="Votre mot de passe" required>
                        </div>

                        <button type="submit" class="btn login-btn">
                            <i class="fas fa-sign-in-alt"></i>
                            Se connecter
                        </button>
                    </form>

                    <!-- Liens supplémentaires -->
                    <div class="login-links">
                        <p class="text-center">
                            Nouveau chez Assmaa ? 
                            <a href="inscription.php" class="register-link">S'inscrire</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>