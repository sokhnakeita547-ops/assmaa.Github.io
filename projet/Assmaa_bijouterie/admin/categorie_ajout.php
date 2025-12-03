<?php
include 'header.php';
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';

    if ($nom) {
        $stmt = $pdo->prepare("INSERT INTO categories (Nom) VALUES (?)");
        $stmt->execute([$nom]);
        header("Location: categories.php");
        exit;
    } else {
        $erreur = "Veuillez entrer un nom de catégorie";
    }
}
?>

<h2>Ajouter une catégorie</h2>

<?php if (isset($erreur)) : ?>
    <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
<?php endif; ?>

<form method="POST">
    <div class="form-group">
        <label>Nom :</label>
        <input type="text" name="nom" class="form-control" required>
    </div>
    <button class="btn btn-success mt-2">Ajouter</button>
</form>

<?php include 'footer.php'; ?>
