<?php
session_start();
include 'config.php';
if(!isset($_SESSION['UtilisateurId'])){
    // sauvegarde la page actuelle
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: login.php");
    exit;
}

//checkAdmin(); // Vérifie que l'admin est connecté

// --------------------- AJOUT D'UN PRODUIT ---------------------
if(isset($_POST['add'])){
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $categorie = $_POST['categorie'];
    $description = $_POST['description'];
    $stock = $_POST['stock'];

    // Gestion de l'image
    $image = $_FILES['image']['name'] ?? '';
    $tmp = $_FILES['image']['tmp_name'] ?? '';
    if($image){
        move_uploaded_file($tmp, "../images/".$image); // <-- changer uploads/ par images/
    }

    $stmt = $pdo->prepare("INSERT INTO produit (Nom, Prix_unitaire, CategorieId, Description, Image, Stock) 
                           VALUES (:nom, :prix, :categorie, :description, :image, :stock)");
    $stmt->execute([
        ':nom' => $nom,
        ':prix' => $prix,
        ':categorie' => $categorie,
        ':description' => $description,
        ':image' => $image,
        ':stock' => $stock
    ]);

    header("Location: produit.php");
    exit;
}

// --------------------- MODIFICATION D'UN PRODUIT ---------------------
if(isset($_POST['edit'])){
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $categorieId = $_POST['categorieId'];
    $description = $_POST['description'];
    $stock = $_POST['stock'];

    // Gestion de l'image
    if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){
        $image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        // chemin corrigé
        move_uploaded_file($tmp, "../images/".$image);
    } else {
        // garder l'ancienne image
        $stmt = $pdo->prepare("SELECT Image FROM produit WHERE ProduitId=:id");
        $stmt->execute([':id' => $id]);
        $image = $stmt->fetchColumn();
    }

    $stmt = $pdo->prepare("
        UPDATE produit 
        SET Nom=:nom, 
            Prix_unitaire=:prix, 
            CategorieId=:categorieId, 
            Description=:description, 
            Image=:image, 
            Stock=:stock 
        WHERE ProduitId=:id
    ");

    $stmt->execute([
        ':nom' => $nom,
        ':prix' => $prix,
        ':categorieId' => $categorieId,
        ':description' => $description,
        ':image' => $image,
        ':stock' => $stock,
        ':id' => $id
    ]);

    header("Location: produit.php");
    exit;
}

// --------------------- SUPPRESSION D'UN PRODUIT ---------------------
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM produit WHERE ProduitId = ?");
    $stmt->execute([$id]);
    header("Location: produit.php");
    exit;
}

// --------------------- RÉCUPÉRATION DE TOUS LES PRODUITS ---------------------
$stmt = $pdo->query("SELECT * FROM produit ORDER BY ProduitId DESC");
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

// --------------------- RÉCUPÉRATION DES CATÉGORIES POUR L'AFFICHAGE ---------------------
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
$categorieMap = [];
foreach($categories as $cat) {
    $categorieMap[$cat['CategorieId']] = $cat['Nom'];
}

?>

<?php include 'header.php'; ?>

<div class="container-fluid">
    <h2 class="mb-4">Gestion des Produits</h2>

    <!-- Formulaire ajout / modification -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Ajouter / Modifier un produit</h5>
        </div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data" id="productForm">
                <input type="hidden" name="id" id="productId" value="">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom du produit</label>
                            <input type="text" name="nom" id="nom" placeholder="Nom du produit" required class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="prix" class="form-label">Prix (FCFA)</label>
                            <input type="number" step="0.01" name="prix" id="prix" placeholder="Prix" required class="form-control">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="categorieId" class="form-label">Catégorie</label>
                            <select name="categorieId" id="categorieId" class="form-select" required>
                                <option value="">Sélectionner une catégorie</option>
                                <?php foreach($categories as $c): ?>
                                    <option value="<?= $c['CategorieId'] ?>"><?= htmlspecialchars($c['Nom']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="stock" class="form-label">Stock</label>
                            <input type="number" name="stock" id="stock" placeholder="Quantité en stock" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" placeholder="Description" class="form-control" rows="3"></textarea>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Image du produit</label>
                    <input type="file" name="image" id="image" class="form-control" accept="image/*">
                    <div class="form-text">Formats acceptés: JPG, PNG, GIF. Taille max: 2MB</div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" name="add" class="btn btn-success">
                        <i class="fas fa-plus"></i> Ajouter le produit
                    </button>
                    <button type="submit" name="edit" class="btn btn-primary d-none" id="editBtn">
                        <i class="fas fa-edit"></i> Modifier le produit
                    </button>
                    <button type="button" class="btn btn-secondary d-none" id="cancelBtn" onclick="resetForm()">
                        <i class="fas fa-times"></i> Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des produits -->
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Liste des produits (<?= count($produits) ?>)</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 80px; text-align: center">ID</th>
                            <th style="text-align: center">Nom</th>
                            <th style="text-align: center">Prix</th>
                            <th style="width: 120px; text-align: center">Catégorie</th>
                            <th style="width: 200px; text-align: center">Description</th>
                            <th style="width: 100px; text-align: center">Stock</th>
                            <th style="width: 150px; text-align: center">Image</th>
                            <th style="width: 150px; text-align: center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($produits)): ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="fas fa-box-open fa-2x mb-2"></i><br>
                                    Aucun produit trouvé
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($produits as $p): ?>
                            <tr>
                                <td style="text-align: center; vertical-align: middle"><?= $p['ProduitId'] ?></td>
                                <td style="text-align: center; vertical-align: middle">
                                    <strong><?= htmlspecialchars($p['Nom']) ?></strong>
                                </td>
                                <td style="text-align: center; vertical-align: middle">
                                    <span class="badge bg-success fs-6"><?= number_format($p['Prix_unitaire'], 2) ?> FCFA</span>
                                </td>
                                <td style="text-align: center; vertical-align: middle">
                                    <?= isset($categorieMap[$p['CategorieId']]) ? htmlspecialchars($categorieMap[$p['CategorieId']]) : 'N/A' ?>
                                </td>
                                <td style="vertical-align: middle">
                                    <div class="text-truncate" style="max-width: 200px;" title="<?= htmlspecialchars($p['Description']) ?>">
                                        <?= htmlspecialchars($p['Description']) ?>
                                    </div>
                                </td>
                                <td style="text-align: center; vertical-align: middle">
                                    <span class="badge <?= $p['Stock'] > 10 ? 'bg-success' : ($p['Stock'] > 0 ? 'bg-warning' : 'bg-danger') ?>">
                                        <?= $p['Stock'] ?>
                                    </span>
                                </td>
                                <td style="text-align: center; vertical-align: middle">
                                    <?php if($p['Image']): ?>
                                        <img src="../images/<?= htmlspecialchars($p['Image']) ?>" 
                                             class="img-thumbnail" 
                                             style="width: 120px; height: 80px; object-fit: cover;" 
                                             alt="<?= htmlspecialchars($p['Nom']) ?>">
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Pas d'image</span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: center; vertical-align: middle">
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-warning" onclick="editProduct(<?= $p['ProduitId'] ?>, '<?= htmlspecialchars($p['Nom']) ?>', <?= $p['Prix_unitaire'] ?>, <?= $p['CategorieId'] ?>, '<?= htmlspecialchars(addslashes($p['Description'])) ?>', <?= $p['Stock'] ?>)">
                                            <i class="fas fa-edit"></i> Modifier
                                        </button>
                                        <a href="produit.php?delete=<?= $p['ProduitId'] ?>" 
                                           class="btn btn-danger" 
                                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer le produit \'<?= htmlspecialchars(addslashes($p['Nom'])) ?>\' ?')">
                                            <i class="fas fa-trash"></i> Supprimer
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function editProduct(id, nom, prix, categorieId, description, stock) {
    // Remplir le formulaire avec les données du produit
    document.getElementById('productId').value = id;
    document.getElementById('nom').value = nom;
    document.getElementById('prix').value = prix;
    document.getElementById('categorieId').value = categorieId;
    document.getElementById('description').value = description;
    document.getElementById('stock').value = stock;
    
    // Changer l'affichage des boutons
    document.querySelector('button[name="add"]').classList.add('d-none');
    document.getElementById('editBtn').classList.remove('d-none');
    document.getElementById('cancelBtn').classList.remove('d-none');
    
    // Scroll vers le formulaire
    document.getElementById('productForm').scrollIntoView({ behavior: 'smooth' });
}

function resetForm() {
    // Réinitialiser le formulaire
    document.getElementById('productForm').reset();
    document.getElementById('productId').value = '';
    
    // Remettre les boutons à l'état initial
    document.querySelector('button[name="add"]').classList.remove('d-none');
    document.getElementById('editBtn').classList.add('d-none');
    document.getElementById('cancelBtn').classList.add('d-none');
}

// Validation du formulaire
document.getElementById('productForm').addEventListener('submit', function(e) {
    const prix = document.getElementById('prix').value;
    const stock = document.getElementById('stock').value;
    
    if(prix < 0) {
        alert('Le prix ne peut pas être négatif');
        e.preventDefault();
        return;
    }
    
    if(stock < 0) {
        alert('Le stock ne peut pas être négatif');
        e.preventDefault();
        return;
    }
});
</script>

