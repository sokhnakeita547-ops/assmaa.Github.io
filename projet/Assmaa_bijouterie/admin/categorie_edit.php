<?php
include 'header.php';
include 'config.php';

// Récupérer l'id depuis l'URL
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: categories.php");
    exit;
}

// Récupération de la catégorie
$stmt = $pdo->prepare("SELECT * FROM categories WHERE CategorieId = ?");
$stmt->execute([$id]);
$c = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$c) {
    echo "Catégorie introuvable";
    exit;
}

// Si formulaire soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';

    if ($nom) {
        $update = $pdo->prepare("UPDATE categories SET Nom = ? WHERE CategorieId = ?");
        $update->execute([$nom, $id]);
        header("Location: categories.php");
        exit;
    }
}
?>

<h2>Modifier la catégorie</h2>

<form method="POST">
    <div class="form-group">
        <label>Nom :</label>
        <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($c['Nom']) ?>" required>
    </div>
    <button class="btn btn-primary mt-2">Modifier</button>
</form>

<?php include 'footer.php'; ?>
