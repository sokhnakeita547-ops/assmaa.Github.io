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

// Récupérer la commande
$stmt = $pdo->prepare("SELECT * FROM commandes WHERE CommandeId=:cid AND UtilisateurId=:uid");
$stmt->execute([':cid'=>$commandeId, ':uid'=>$utilisateurId]);
$commande = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$commande){
    die("Commande introuvable.");
}

// Paiement simulé
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $mode = $_POST['mode_paiement'] ?? 'Carte';
    $montant = $commande['Montant_total'];

    $stmt = $pdo->prepare("
        INSERT INTO paiement (CommandeId, Montant, Mode_paiement) 
        VALUES (:cid, :montant, :mode)
    ");
    $stmt->execute([
        ':cid'=>$commandeId,
        ':montant'=>$montant,
        ':mode'=>$mode
    ]);

    // Mettre à jour le statut de la commande
    $pdo->prepare("UPDATE commandes SET Statut_commande='Payée' WHERE CommandeId=:cid")
        ->execute([':cid'=>$commandeId]);

    header("Location: paiement_valide.php?CommandeId=$commandeId");
    exit;
}

include 'header.php';
?>

<div class="payment-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <!-- Carte de paiement principale -->
                <div class="payment-card">
                    <!-- En-tête -->
                    <div class="payment-header">
                        <div class="payment-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                        <div class="payment-title">
                            <h1>Paiement Sécurisé</h1>
                            <p>Finalisez votre commande en toute sécurité</p>
                        </div>
                    </div>

                    <!-- Résumé de la commande -->
                    <div class="order-summary">
                        <div class="summary-item">
                            <span class="summary-label">Commande</span>
                            <span class="summary-value">#<?= $commandeId ?></span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Montant total</span>
                            <span class="summary-amount"><?= number_format($commande['Montant_total'], 2) ?> FCFA</span>
                        </div>
                    </div>

                    <!-- Formulaire de paiement -->
                    <form method="post" class="payment-form">
                        <div class="form-section">
                            <h3 class="section-title">
                                <i class="fas fa-credit-card"></i>
                                Mode de paiement
                            </h3>
                            
                            <div class="payment-methods">
                                <!-- Carte bancaire -->
                                <div class="payment-method">
                                    <input type="radio" name="mode_paiement" value="Carte" id="card" class="method-input" checked>
                                    <label for="card" class="method-label">
                                        <div class="method-icon">
                                            <i class="fas fa-credit-card"></i>
                                        </div>
                                        <div class="method-info">
                                            <span class="method-name">Carte bancaire</span>
                                            <span class="method-desc">Visa, Mastercard, etc.</span>
                                        </div>
                                        <div class="method-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </label>
                                </div>

                                <!-- Mobile Money -->
                                <div class="payment-method">
                                    <input type="radio" name="mode_paiement" value="Mobile Money" id="mobile" class="method-input">
                                    <label for="mobile" class="method-label">
                                        <div class="method-icon">
                                            <i class="fas fa-mobile-alt"></i>
                                        </div>
                                        <div class="method-info">
                                            <span class="method-name">Mobile Money</span>
                                            <span class="method-desc">Orange Money, Free Money, etc.</span>
                                        </div>
                                        <div class="method-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </label>
                                </div>

                                <!-- Espèces -->
                                <div class="payment-method">
                                    <input type="radio" name="mode_paiement" value="Espèces" id="cash" class="method-input">
                                    <label for="cash" class="method-label">
                                        <div class="method-icon">
                                            <i class="fas fa-money-bill-wave"></i>
                                        </div>
                                        <div class="method-info">
                                            <span class="method-name">Paiement en espèces</span>
                                            <span class="method-desc">À la livraison</span>
                                        </div>
                                        <div class="method-check">
                                            <i class="fas fa-check"></i>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Bouton de paiement -->
                        <div class="payment-action">
                            <button type="submit" class="btn-pay">
                                <i class="fas fa-lock"></i>
                                Payer <?= number_format($commande['Montant_total'], 2) ?> FCFA
                            </button>
                        </div>

                        <!-- Sécurité -->
                        <div class="security-notice">
                            <div class="security-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div class="security-text">
                                <strong>Paiement 100% sécurisé</strong>
                                <span>Vos données sont protégées par un chiffrement SSL</span>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Informations supplémentaires -->
                <div class="payment-info">
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <div class="info-content">
                            <h4>Livraison rapide</h4>
                            <p>Expédition sous 24-48h après confirmation du paiement</p>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-undo-alt"></i>
                        </div>
                        <div class="info-content">
                            <h4>Retour facile</h4>
                            <p>30 jours pour changer d'avis</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

