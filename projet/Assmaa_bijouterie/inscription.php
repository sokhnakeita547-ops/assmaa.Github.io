<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des données du formulaire
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];
    $mdp = $_POST['mdp'];  // Mot de passe NON hashé
    $role = "client";      // Valeur par défaut

    // Préparation de la requête
    $stmt = $pdo->prepare("
        INSERT INTO utilisateur (Nom, Prenom, Email, Mot_de_passe, Telephone, Role)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    // Exécution
    $stmt->execute([$nom, $prenom, $email, $mdp, $telephone, $role]);

    // Redirection après inscription
    header("Location: login.php");
    exit;
}
?>

<?php include 'header.php'; ?>

<div class="register-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="register-card">
                    <!-- En-tête de la carte -->
                    <div class="register-header">
                        <div class="register-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h2 class="register-title">Créer un compte</h2>
                        <p class="register-subtitle">Rejoignez la communauté Assmaa Bijouterie</p>
                    </div>

                    <!-- Formulaire d'inscription -->
                    <form method="post" class="register-form">
                        <div class="form-row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="prenom" class="form-label">
                                        <i class="fas fa-user"></i>
                                        Prénom
                                    </label>
                                    <input type="text" name="prenom" id="prenom" class="form-control custom-input" 
                                           placeholder="Votre prénom" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nom" class="form-label">
                                        <i class="fas fa-user"></i>
                                        Nom
                                    </label>
                                    <input type="text" name="nom" id="nom" class="form-control custom-input" 
                                           placeholder="Votre nom" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope"></i>
                                Adresse email
                            </label>
                            <input type="email" name="email" id="email" class="form-control custom-input" 
                                   placeholder="votre@email.com" required>
                        </div>

                        <div class="form-group">
                            <label for="telephone" class="form-label">
                                <i class="fas fa-phone"></i>
                                Téléphone
                            </label>
                            <input type="text" name="telephone" id="telephone" class="form-control custom-input" 
                                   placeholder="Votre numéro de téléphone" required>
                        </div>

                        <div class="form-group">
                            <label for="mdp" class="form-label">
                                <i class="fas fa-lock"></i>
                                Mot de passe
                            </label>
                            <input type="password" name="mdp" id="mdp" class="form-control custom-input" 
                                   placeholder="Choisissez un mot de passe" required>
                            <div class="password-strength">
                                <div class="strength-bar">
                                    <div class="strength-fill" id="passwordStrength"></div>
                                </div>
                                <small class="password-hint">Le mot de passe doit contenir au moins 6 caractères</small>
                            </div>
                        </div>

                        <div class="form-check terms-check">
                            <input type="checkbox" class="form-check-input" id="terms" required>
                            <label class="form-check-label" for="terms">
                                J'accepte les <a href="#" class="terms-link">conditions d'utilisation</a> 
                                et la <a href="#" class="terms-link">politique de confidentialité</a>
                            </label>
                        </div>

                        <button type="submit" class="btn register-btn">
                            <i class="fas fa-user-plus"></i>
                            Créer mon compte
                        </button>
                    </form>

                    <!-- Lien vers la connexion -->
                    <div class="register-links">
                        <p class="text-center">
                            Déjà membre ? 
                            <a href="login.php" class="login-link">Se connecter</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<script>
// Indicateur de force du mot de passe
document.getElementById('mdp').addEventListener('input', function() {
    const password = this.value;
    const strengthBar = document.getElementById('passwordStrength');
    let strength = 0;
    
    if (password.length >= 6) strength += 25;
    if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength += 25;
    if (password.match(/\d/)) strength += 25;
    if (password.match(/[^a-zA-Z\d]/)) strength += 25;
    
    strengthBar.style.width = strength + '%';
    
    // Changer la couleur en fonction de la force
    if (strength < 50) {
        strengthBar.style.background = '#e74c3c';
    } else if (strength < 75) {
        strengthBar.style.background = '#f39c12';
    } else {
        strengthBar.style.background = '#27ae60';
    }
});
</script>