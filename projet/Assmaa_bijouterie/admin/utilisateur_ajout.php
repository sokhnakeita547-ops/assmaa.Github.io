<?php
include 'header.php';
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $email = $_POST['email'] ?? '';
    $telephone = $_POST['telephone'] ?? '';
    $role = $_POST['role'] ?? 'client';
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    if ($nom && $prenom && $email && $mot_de_passe) {
        $stmt = $pdo->prepare("INSERT INTO utilisateur (Nom, Prenom, Email, Telephone, Role, Mot_de_passe) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $email, $telephone, $role, $mot_de_passe]);
        header("Location: utilisateur.php");
        exit;
    } else {
        $erreur = "Veuillez remplir tous les champs obligatoires";
    }
}
?>

<h2>Ajouter un utilisateur</h2>

<?php if (isset($erreur)) : ?>
    <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
<?php endif; ?>

<form method="POST">
    <div class="form-group">
        <label>Nom :</label>
        <input type="text" name="nom" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Prénom :</label>
        <input type="text" name="prenom" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Email :</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Téléphone :</label>
        <input type="text" name="telephone" class="form-control">
    </div>
    <div class="form-group">
        <label>Rôle :</label>
        <select name="role" class="form-control">
            <option value="client">Client</option>
            <option value="administrateur">Administrateur</option>
        </select>
    </div>
    <div class="form-group">
        <label>Mot de passe :</label>
        <input type="text" name="mot_de_passe" class="form-control" required>
    </div>
    <button class="btn btn-success mt-2">Ajouter</button>
</form>

<?php include 'footer.php'; ?>
