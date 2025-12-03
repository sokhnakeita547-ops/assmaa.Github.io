<?php
require 'config.php';

if (!isset($_SESSION['user'])) {
    die("Vous devez être connecté.");
}

$userid = $_SESSION['user']['UtilisateurId'];
$produits = $_POST['produits'];

// Créer la commande
$pdo->prepare("INSERT INTO commandes (UtilisateurId, Date_commande)
VALUES (?, NOW())")->execute([$userid]);

$commandeId = $pdo->lastInsertId();

// Ajouter les détails
foreach ($produits as $id => $quantite) {
    $pdo->prepare("INSERT INTO details_commande (CommandeId, ProduitId, Quantite)
    VALUES (?, ?, ?)")->execute([$commandeId, $id, $quantite]);
}

echo "<h2>Commande validée avec succès !</h2>";
echo "<a href='index.php'>Retour</a>";
?>
