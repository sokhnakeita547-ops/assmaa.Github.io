<?php
session_start();
include 'config.php';

// Vérifier que le client est connecté
if(!isset($_SESSION['UtilisateurId'])){
    header("Location: login.php");
    exit;
}

$utilisateurId = $_SESSION['UtilisateurId'];

// Récupération des commandes du client
$stmt = $pdo->prepare("
    SELECT *
    FROM commandes
    WHERE UtilisateurId = ?
    ORDER BY CommandeId DESC
");
$stmt->execute([$utilisateurId]);
$commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<div class="orders-container">
    <div class="container">
        <!-- En-tête de la page -->
        <div class="orders-header">
            <div class="header-content">
                <div class="header-icon">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div class="header-text">
                    <h1 class="orders-title">Mes Commandes</h1>
                    <p class="orders-subtitle">Suivez l'historique de vos achats</p>
                </div>
            </div>
            <div class="orders-stats">
                <div class="stat-item">
                    <span class="stat-number"><?= count($commandes) ?></span>
                    <span class="stat-label">Commandes</span>
                </div>
            </div>
        </div>

        <?php if(empty($commandes)): ?>
            <!-- État vide -->
            <div class="empty-orders">
                <div class="empty-icon">
                    <i class="fas fa-box-open"></i>
                </div>
                <h3>Aucune commande passée</h3>
                <p>Vous n'avez encore passé aucune commande.</p>
                <a href="boutique.php" class="btn btn-primary browse-btn">
                    <i class="fas fa-shopping-cart"></i>
                    Découvrir la boutique
                </a>
            </div>
        <?php else: ?>
        
        <!-- Liste des commandes -->
        <div class="orders-list">
            <?php foreach($commandes as $c): 
                // Déterminer la classe de statut pour le style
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
            <div class="order-card">
                <!-- En-tête de la commande -->
                <div class="order-header">
                    <div class="order-info">
                        <div class="order-id">
                            <i class="fas fa-hashtag"></i>
                            Commande #<?= $c['CommandeId'] ?>
                        </div>
                        <div class="order-date">
                            <i class="fas fa-calendar"></i>
                            <?= date('d/m/Y à H:i', strtotime($c['Date_commande'])) ?>
                        </div>
                    </div>
                    <div class="order-amount">
                        <span class="amount-label">Total</span>
                        <span class="amount-value"><?= number_format($c['Montant_total'], 2) ?> FCFA</span>
                    </div>
                </div>

                <!-- Corps de la commande -->
                <div class="order-body">
                    <div class="order-status">
                        <div class="status-badge <?= $statusClass ?>">
                            <i class="fas fa-circle"></i>
                            <?= htmlspecialchars($c['Statut_commande']) ?>
                        </div>
                    </div>
                    
                    <!-- Informations supplémentaires -->
                    <div class="order-details">
                        <div class="detail-item">
                            <i class="fas fa-receipt"></i>
                            <span>Référence : <strong>CMD-<?= $c['CommandeId'] ?></strong></span>
                        </div>
                        
                    </div>
                </div>

                <!-- Actions -->
                <div class="order-actions">
                    <a href="details_commande.php?CommandeId=<?= $c['CommandeId'] ?>" 
                       class="btn btn-details">
                        <i class="fas fa-eye"></i>
                        Voir les détails
                    </a>
                    
                    <?php if(strtolower($c['Statut_commande']) === 'en cours'): ?>
                    <button class="btn btn-track">
                        <i class="fas fa-map-marker-alt"></i>
                        Suivre la commande
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination (optionnelle) -->
        <div class="orders-pagination">
            <nav aria-label="Navigation des commandes">
                <ul class="pagination">
                    <li class="page-item disabled">
                        <a class="page-link" href="#">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    </li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>