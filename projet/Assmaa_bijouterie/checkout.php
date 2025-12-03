<?php
require 'config.php';

if (!isset($_POST['produits'])) {
    die("Aucun produit sélectionné.");
}

$selection = $_POST['produits'];
$in = implode(",", $selection);

$req = $pdo->query("SELECT * FROM produit WHERE ProduitId IN ($in)");
$produits = $req->fetchAll(PDO::FETCH_ASSOC);

$total_general = 0;

foreach ($produits as &$p) {
    $id = $p['ProduitId'];
    $p['quantite'] = $_POST["quantite_$id"];
    $p['total'] = $p['quantite'] * $p['Prix_unitaire'];
    $total_general += $p['total'];
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Récapitulatif</title></head>
<body>

<h2>Récapitulatif de la commande</h2>

<form method="POST" action="commande_valide.php">

<table border="1" cellpadding="10">
<tr><th>Produit</th><th>Qté</th><th>Prix</th><th>Total</th></tr>

<?php foreach ($produits as $p): ?>
<tr>
    <td><?= $p['Nom'] ?></td>
    <td><?= $p['quantite'] ?></td>
    <td><?= $p['Prix_unitaire'] ?> FCFA</td>
    <td><?= $p['total'] ?> FCFA</td>
</tr>

<input type="hidden" name="produits[<?= $p['ProduitId'] ?>]" 
       value="<?= $p['quantite'] ?>">

<?php endforeach; ?>

<tr>
<td colspan="3"><strong>Total général :</strong></td>
<td><strong><?= $total_general ?> FCFA</strong></td>
</tr>
</table>

<button type="submit">Valider la commande</button>

</form>

</body>
</html>
