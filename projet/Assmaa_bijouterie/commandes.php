<?php
session_start();
include 'config.php';

// Vérifier que le client est connecté
if(!isset($_SESSION['UtilisateurId'])){
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: login.php");
    exit;
}

$utilisateurId = $_SESSION['UtilisateurId'];

// Créer une commande si des produits sont envoyés
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['produits'])){
    $produits = $_POST['produits'];
    $produits_selectionnes = [];

    foreach($produits as $id => $p){
        if(isset($p['selected']) && $p['selected'] == 1 && isset($p['quantite']) && $p['quantite'] > 0){
            $produits_selectionnes[$id] = intval($p['quantite']);
        }
    }

    if(!empty($produits_selectionnes)){
        $montant_total = 0;

        // Calcul du montant total
        foreach($produits_selectionnes as $pid => $quantite){
            $stmt_produit = $pdo->prepare("SELECT Prix_unitaire FROM produit WHERE ProduitId=:pid");
            $stmt_produit->execute([':pid'=>$pid]);
            $prix = $stmt_produit->fetchColumn();
            $montant_total += $prix * $quantite;
        }

        // Insertion dans commandes
        $stmt = $pdo->prepare("INSERT INTO commandes (UtilisateurId, Montant_total) VALUES (:uid, :total)");
        $stmt->execute([':uid'=>$utilisateurId, ':total'=>$montant_total]);
        $commandeId = $pdo->lastInsertId();

        // Insertion dans details_commande
        $stmt_detail = $pdo->prepare("
            INSERT INTO details_commande (CommandeId, ProduitId, Nom_produit, Prix_unitaire, Quantite, Montant_total)
            VALUES (:cid, :pid, :nom, :prix, :quantite, :total)
        ");

        foreach($produits_selectionnes as $pid => $quantite){
            $stmt_produit = $pdo->prepare("SELECT Nom, Prix_unitaire FROM produit WHERE ProduitId=:pid");
            $stmt_produit->execute([':pid'=>$pid]);
            $p = $stmt_produit->fetch(PDO::FETCH_ASSOC);
            $totalProduit = $p['Prix_unitaire'] * $quantite;

            $stmt_detail->execute([
                ':cid'=>$commandeId,
                ':pid'=>$pid,
                ':nom'=>$p['Nom'],
                ':prix'=>$p['Prix_unitaire'],
                ':quantite'=>$quantite,
                ':total'=>$totalProduit
            ]);
        }

        header("Location: paiement.php?CommandeId=$commandeId");
        exit;
    }
}

// Afficher toutes les commandes du client
$stmt = $pdo->prepare("SELECT * FROM commandes WHERE UtilisateurId=:uid ORDER BY Date_commande DESC");
$stmt->execute([':uid'=>$utilisateurId]);
$commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<div class="orders-page-container">
    <div class="container">
        <!-- En-tête de la page -->
        <div class="orders-page-header">
            <div class="header-content">
                <div class="header-icon">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div class="header-text">
                    <h1 class="page-title">Mes Commandes</h1>
                    <p class="page-subtitle">Historique complet de vos achats</p>
                </div>
            </div>
            <div class="header-stats">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-list"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-number"><?= count($commandes) ?></span>
                        <span class="stat-label">Commandes</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contenu principal -->
        <div class="orders-content">
            <?php if(empty($commandes)): ?>
                <!-- État vide -->
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <div class="empty-text">
                        <h3>Aucune commande trouvée</h3>
                        <p>Vous n'avez pas encore passé de commande.</p>
                        <a href="boutique.php" class="btn btn-primary">
                            <i class="fas fa-shopping-cart"></i>
                            Découvrir la boutique
                        </a>
                    </div>
                </div>
            <?php else: ?>
            
            <!-- Tableau des commandes amélioré -->
            <div class="orders-table-container">
                <div class="table-responsive">
                    <table class="table orders-table">
                        <thead>
                            <tr>
                                <th class="order-id">Commande ID</th>
                                <th class="order-date">Date</th>
                                <th class="order-amount">Montant Total</th>
                                <th class="order-status">Statut</th>
                                <th class="order-actions">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($commandes as $c): 
                                // Déterminer la classe CSS pour le statut
                                $statusClass = '';
                                switch(strtolower($c['Statut_commande'])) {
                                    case 'livré':
                                        $statusClass = 'status-delivered';
                                        break;
                                    case 'en cours':
                                        $statusClass = 'status-processing';
                                        break;
                                    case 'annulé':
                                        $statusClass = 'status-cancelled';
                                        break;
                                    default:
                                        $statusClass = 'status-pending';
                                }
                            ?>
                            <tr class="order-row">
                                <td class="order-id">
                                    <div class="order-id-badge">
                                        <i class="fas fa-hashtag"></i>
                                        <?= $c['CommandeId'] ?>
                                    </div>
                                </td>
                                <td class="order-date">
                                    <div class="date-content">
                                        <i class="fas fa-calendar"></i>
                                        <?= date('d/m/Y', strtotime($c['Date_commande'])) ?>
                                    </div>
                                </td>
                                <td class="order-amount">
                                    <div class="amount-content">
                                        <span class="amount-value"><?= number_format($c['Montant_total'], 2) ?> FCFA</span>
                                    </div>
                                </td>
                                <td class="order-status">
                                    <span class="status-badge <?= $statusClass ?>">
                                        <i class="fas fa-circle"></i>
                                        <?= $c['Statut_commande'] ?>
                                    </span>
                                </td>
                                <td class="order-actions">
                                    <div class="action-buttons">
                                        <a href="details_commande.php?CommandeId=<?= $c['CommandeId'] ?>" 
                                           class="btn btn-details">
                                            <i class="fas fa-eye"></i>
                                            Détails
                                        </a>
                                        <?php if($c['Statut_commande'] == 'En cours'): ?>
                                            <a href="paiement.php?CommandeId=<?= $c['CommandeId'] ?>" 
                                               class="btn btn-pay">
                                                <i class="fas fa-credit-card"></i>
                                                Payer
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>