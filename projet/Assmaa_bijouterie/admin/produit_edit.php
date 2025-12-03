<?php
include 'header.php';
include 'config.php';

$id = $_GET['id'];
$p = $pdo->query("SELECT * FROM produit WHERE ProduitId = $id")->fetch_assoc();

if($_POST){
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $categorie = $_POST['categorie'];
    $desc = $_POST['description'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    if($image){
        move_uploaded_file($tmp, "../uploads/".$image);
    } else {
        $image = $p['Image']; // garder ancienne image
    }

    $stmt = $pdo->prepare("UPDATE produit SET Nom=?, Prix_unitaire=?, CategorieId=?, Description=?, Image=? WHERE ProduitId=?");
    $stmt->bind_param("sdisii", $nom, $prix, $categorie, $desc, $image, $id);
    $stmt->execute();

    header("Location: produit.php");
}
?>

<h2>Modifier le produit</h2>
<form method="post" enctype="multipart/form-data">
    <input type="text" name="nom" value="<?= $p['Nom'] ?>" class="form-control mb-2" required>
    <input type="number" name="prix" value="<?= $p['Prix'] ?>" class="form-control mb-2" required>
    <select name="categorie" class="form-select mb-2" required>
        <option value="">Sélectionner une catégorie</option>
        <?php
        $cats = $pdo->query("SELECT * FROM categorie");
        while($c = $cats->fetch_assoc()){
            $sel = ($c['CategorieId']==$p['CategorieId'])?"selected":"";
            echo "<option value='".$c['CategorieId']."' $sel>".$c['Nom']."</option>";
        }
        ?>
    </select>
    <textarea name="description" class="form-control mb-2"><?= $p['Description'] ?></textarea>
    <input type="file" name="image" class="form-control mb-2">
    <img src="../uploads/<?= $p['Image'] ?>" width="100">
    <button class="btn btn-primary">Modifier</button>
</form>

<?php include 'footer.php'; ?>
