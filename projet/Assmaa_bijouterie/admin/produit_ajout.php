<?php
include 'header.php';
include 'config.php';

if($_POST){
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $categorie = $_POST['categorie'];
    $desc = $_POST['description'];

    // Gestion de l'image
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    if($image){
        move_uploaded_file($tmp, "../uploads/".$image);
    }

    $stmt = $conn->prepare("INSERT INTO produit(Nom, Prix, CategorieId, Description, Image) VALUES(?,?,?,?,?)");
    $stmt->bind_param("sdisi", $nom, $prix, $categorie, $desc, $image);
    $stmt->execute();

    header("Location: produit.php");
}
?>

<h2>Ajouter un produit</h2>
<form method="post" enctype="multipart/form-data">
    <input type="text" name="nom" placeholder="Nom" class="form-control mb-2" required>
    <input type="number" name="prix" placeholder="Prix" class="form-control mb-2" required>
    <select name="categorie" class="form-select mb-2" required>
        <option value="">Sélectionner une catégorie</option>
        <?php
        $cats = $pdo->query("SELECT * FROM categorie");
        while($c = $cats->fetch_assoc()){
            echo "<option value='".$c['CategorieId']."'>".$c['Nom']."</option>";
        }
        ?>
    </select>
    <textarea name="description" placeholder="Description" class="form-control mb-2"></textarea>
    <input type="file" name="image" class="form-control mb-2" required>
    <button class="btn btn-success">Ajouter</button>
</form>

<?php include 'footer.php'; ?>
