<?php
include 'header.php';
include 'config.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: utilisateur.php");
    exit;
}

// Récupération de l'utilisateur
$stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE UtilisateurId = ?");
$stmt->execute([$id]);
$u = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$u) {
    echo "Utilisateur introuvable";
    exit;
}

// Modification si formulaire soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $email = $_POST['email'] ?? '';
    $telephone = $_POST['telephone'] ?? '';
    $role = $_POST['role'] ?? 'client';

    if ($nom && $prenom && $email) {
        $update = $pdo->prepare("UPDATE utilisateur SET Nom = ?, Prenom = ?, Email = ?, Telephone = ?, Role = ? WHERE UtilisateurId = ?");
        $update->execute([$nom, $prenom, $email, $telephone, $role, $id]);
        header("Location: utilisateur.php");
        exit;
    } else {
        $erreur = "Veuillez remplir tous les champs obligatoires";
    }
}
?>

<h2>Modifier l'utilisateur</h2>

<?php if (isset($erreur)) : ?>
    <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
<?php endif; ?>

<form method="POST">
    <div class="form-group">
        <label>Nom :</label>
        <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($u['Nom']) ?>" required>
    </div>
    <div class="form-group">
        <label>Prénom :</label>
        <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($u['Prenom']) ?>" required>
    </div>
    <div class="form-group">
        <label>Email :</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($u['Email']) ?>" required>
    </div>
    <div class="form-group">
        <label>Téléphone :</label>
        <input type="text" name="telephone" class="form-control" value="<?= htmlspecialchars($u['Telephone']) ?>">
    </div>
    <div class="form-group">
        <label>Rôle :</label>
        <select name="role" class="form-control">
            <option value="client" <?= $u['Role'] === 'client' ? 'selected' : '' ?>>Client</option>
            <option value="administrateur" <?= $u['Role'] === 'administrateur' ? 'selected' : '' ?>>Administrateur</option>
        </select>
    </div>
    <button class="btn btn-primary mt-2">Modifier</button>
</form>

<?php include 'footer.php'; ?>
