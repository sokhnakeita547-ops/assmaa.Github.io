<?php
include 'header.php';
include 'config.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: commandes.php");
    exit;
}

// Récupération de la commande + client
$stmt = $pdo->prepare("
    SELECT c.*, u.Nom AS NomUtilisateur, u.Prenom AS PrenomUtilisateur, 
           u.Email AS EmailUtilisateur, u.Telephone AS TelephoneUtilisateur
    FROM commandes c
    LEFT JOIN utilisateur u ON c.UtilisateurId = u.UtilisateurId
    WHERE c.CommandeId = ?
");
$stmt->execute([$id]);
$c = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$c) {
    echo "Commande introuvable";
    exit;
}

// Récupération des produits de cette commande
$stmtDetails = $pdo->prepare("
    SELECT d.*, p.Nom AS NomProduit
    FROM details_commande d
    LEFT JOIN produit p ON d.ProduitId = p.ProduitId
    WHERE d.CommandeId = ?
");
$stmtDetails->execute([$id]);
$details = $stmtDetails->fetchAll(PDO::FETCH_ASSOC);

// Mise à jour du statut
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['statut'])) {
    $statut = $_POST['statut'];
    $update = $pdo->prepare("UPDATE commandes SET Statut_commande = ? WHERE CommandeId = ?");
    $update->execute([$statut, $id]);
    header("Location: commandes.php");
    exit;
}
?>

<h2>Détails de la commande #<?= $c['CommandeId'] ?></h2>

<table class="table table-bordered">
    <tr><th>Client</th><td><?= htmlspecialchars($c['NomUtilisateur'].' '.$c['PrenomUtilisateur']) ?></td></tr>
    <tr><th>Email</th><td><?= htmlspecialchars($c['EmailUtilisateur']) ?></td></tr>
    <tr><th>Téléphone</th><td><?= htmlspecialchars($c['TelephoneUtilisateur']) ?></td></tr>
    <tr><th>Date de commande</th><td><?= $c['Date_commande'] ?></td></tr>
    <tr><th>Statut</th>
        <td>
            <form method="POST">
                <select name="statut" class="form-control form-control-sm mb-1">
                    <option value="En cours" <?= $c['Statut_commande']=='En cours'?'selected':'' ?>>En cours</option>
                    <option value="Payée" <?= $c['Statut_commande']=='Payée'?'selected':'' ?>>Payée</option>
                    <option value="Annulée" <?= $c['Statut_commande']=='Annulée'?'selected':'' ?>>Annulée</option>
                </select>
                <button class="btn btn-primary btn-sm">Mettre à jour</button>
            </form>
        </td>
    </tr>
</table>

<h4>Produits de la commande</h4>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Produit</th>
            <th>Quantité</th>
            <th>Prix unitaire</th>
            <th>Prix total</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($details as $d): ?>
        <tr>
            <td><?= htmlspecialchars($d['NomProduit']) ?></td>
            <td><?= $d['Quantite'] ?></td>
            <td><?= number_format($d['Prix_unitaire'],2) ?> FCFA</td>
            <td><?= number_format($d['Quantite']*$d['Prix_unitaire'],2) ?> FCFA</td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h5>Montant total : <?= number_format($c['Montant_total'],2) ?> FCFA</h5>

<a href="commandes.php" class="btn btn-secondary mt-2">Retour à la liste des commandes</a>

<?php include 'footer.php'; ?>
