<?php
session_start();
include 'config.php';

if(!isset($_SESSION['UtilisateurId'])){
    header("Location: login.php");
    exit;
}

$utilisateurId = $_SESSION['UtilisateurId'];

if(!isset($_GET['CommandeId'])){
    die("Commande introuvable.");
}

$commandeId = $_GET['CommandeId'];

// Vérifier que la commande appartient au client
$stmt = $pdo->prepare("SELECT * FROM commandes WHERE CommandeId=:cid AND UtilisateurId=:uid");
$stmt->execute([':cid'=>$commandeId, ':uid'=>$utilisateurId]);
$commande = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$commande){
    die("Commande introuvable.");
}

// Récupérer les détails
$stmt_details = $pdo->prepare("SELECT * FROM details_commande WHERE CommandeId=:cid");
$stmt_details->execute([':cid'=>$commandeId]);
$details = $stmt_details->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<div class="order-details-container">
    <div class="container">
        <!-- En-tête de la page -->
        <div class="order-details-header">
            <div class="header-main">
                <div class="header-icon">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <div class="header-text">
                    <h1 class="order-title">Détails de la commande</h1>
                    <p class="order-subtitle">Commande #<?= $commandeId ?></p>
                </div>
            </div>
            <div class="header-actions">
                <a href="mes_commandes.php" class="btn btn-back">
                    <i class="fas fa-arrow-left"></i>
                    Retour aux commandes
                </a>
            </div>
        </div>

        <!-- Résumé de la commande -->
        <div class="order-summary">
            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-icon">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div class="summary-content">
                        <span class="summary-label">Date de commande</span>
                        <span class="summary-value"><?= date('d/m/Y à H:i', strtotime($commande['Date_commande'])) ?></span>
                    </div>
                </div>
                
                <div class="summary-card">
                    <div class="summary-icon">
                        <i class="fas fa-tag"></i>
                    </div>
                    <div class="summary-content">
                        <span class="summary-label">Statut</span>
                        <span class="summary-value status-<?= strtolower($commande['Statut_commande']) ?>">
                            <?= htmlspecialchars($commande['Statut_commande']) ?>
                        </span>
                    </div>
                </div>
                
                <div class="summary-card">
                    <div class="summary-icon">
                        <i class="fas fa-cube"></i>
                    </div>
                    <div class="summary-content">
                        <span class="summary-label">Articles</span>
                        <span class="summary-value"><?= count($details) ?> produit(s)</span>
                    </div>
                </div>
                
                <div class="summary-card highlight">
                    <div class="summary-icon">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <div class="summary-content">
                        <span class="summary-label">Total commande</span>
                        <span class="summary-value total-amount"><?= number_format($commande['Montant_total'], 2) ?> FCFA</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Détails des articles -->
        <div class="order-items-section">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="fas fa-list-ul"></i>
                    Articles commandés
                </h2>
                <span class="items-count"><?= count($details) ?> article(s)</span>
            </div>

            <div class="order-items">
                <?php foreach($details as $index => $d): ?>
                <div class="order-item">
                    <div class="item-number">
                        #<?= $index + 1 ?>
                    </div>
                    
                    <div class="item-info">
                        <h4 class="item-name"><?= htmlspecialchars($d['Nom_produit']) ?></h4>
                        <div class="item-details">
                            <span class="item-price"><?= number_format($d['Prix_unitaire'], 2) ?> FCFA</span>
                            <span class="item-quantity">x <?= $d['Quantite'] ?></span>
                        </div>
                    </div>
                    
                    <div class="item-total">
                        <span class="total-label">Sous-total</span>
                        <span class="total-value"><?= number_format($d['Total_produit'], 2) ?> FCFA</span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Récapitulatif du total -->
        <div class="order-total-section">
            <div class="total-card">
                <div class="total-header">
                    <h3>Récapitulatif</h3>
                </div>
                <div class="total-details">
                    <div class="total-line">
                        <span>Sous-total articles</span>
                        <span><?= number_format($commande['Montant_total'], 2) ?> FCFA</span>
                    </div>
                    <div class="total-line">
                        <span>Frais de livraison</span>
                        <span>0,00 FCFA</span>
                    </div>
                    <div class="total-line grand-total">
                        <span>Total général</span>
                        <span><?= number_format($commande['Montant_total'], 2) ?> FCFA</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions supplémentaires -->
        <div class="order-actions">
            <div class="action-buttons">
                <button class="btn btn-print" onclick="window.print()">
                    <i class="fas fa-print"></i>
                    Imprimer
                </button>
                <button class="btn btn-download">
                    <i class="fas fa-download"></i>
                    Télécharger PDF
                </button>
                <?php if(strtolower($commande['Statut_commande']) === 'en cours'): ?>
                <button class="btn btn-contact">
                    <i class="fas fa-headset"></i>
                    Contacter le support
                </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

