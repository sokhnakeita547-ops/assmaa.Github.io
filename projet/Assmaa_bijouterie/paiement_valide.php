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

include 'header.php';
?>

<div class="payment-success-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <!-- Carte de confirmation principale -->
                <div class="success-card">
                    <!-- Animation de succès -->
                    <div class="success-animation">
                        <div class="success-icon">
                            <i class="fas fa-check"></i>
                        </div>
                        <div class="success-circle"></div>
                        <div class="success-confetti">
                            <div class="confetti"></div>
                            <div class="confetti"></div>
                            <div class="confetti"></div>
                            <div class="confetti"></div>
                            <div class="confetti"></div>
                            <div class="confetti"></div>
                            <div class="confetti"></div>
                            <div class="confetti"></div>
                        </div>
                    </div>

                    <!-- Contenu de confirmation -->
                    <div class="success-content">
                        <h1 class="success-title">Paiement Validé !</h1>
                        <p class="success-message">
                            Votre paiement a été traité avec succès. Merci pour votre confiance !
                        </p>

                        <!-- Détails de la commande -->
                        <div class="order-details">
                            <div class="detail-item">
                                <div class="detail-icon">
                                    <i class="fas fa-receipt"></i>
                                </div>
                                <div class="detail-info">
                                    <span class="detail-label">Numéro de commande</span>
                                    <span class="detail-value">#<?= $commandeId ?></span>
                                </div>
                            </div>
                            
                            <div class="detail-item">
                                <div class="detail-icon">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div class="detail-info">
                                    <span class="detail-label">Date de confirmation</span>
                                    <span class="detail-value"><?= date('d/m/Y à H:i') ?></span>
                                </div>
                            </div>
                            
                            <div class="detail-item highlight">
                                <div class="detail-icon">
                                    <i class="fas fa-coins"></i>
                                </div>
                                <div class="detail-info">
                                    <span class="detail-label">Montant payé</span>
                                    <span class="detail-amount"><?= number_format($commande['Montant_total'], 2) ?> FCFA</span>
                                </div>
                            </div>
                        </div>

                        <!-- Statut de la commande -->
                        <div class="order-status">
                            <div class="status-badge">
                                <i class="fas fa-shipping-fast"></i>
                                <span>Commande confirmée - Préparation en cours</span>
                            </div>
                        </div>

                        <!-- Prochaines étapes -->
                        <div class="next-steps">
                            <h3 class="steps-title">Prochaines étapes</h3>
                            <div class="steps-list">
                                <div class="step-item">
                                    <div class="step-number">1</div>
                                    <div class="step-content">
                                        <strong>Confirmation par email</strong>
                                        <p>Vous recevrez un email de confirmation sous peu</p>
                                    </div>
                                </div>
                                <div class="step-item">
                                    <div class="step-number">2</div>
                                    <div class="step-content">
                                        <strong>Préparation de la commande</strong>
                                        <p>Nous préparons votre commande avec soin</p>
                                    </div>
                                </div>
                                <div class="step-item">
                                    <div class="step-number">3</div>
                                    <div class="step-content">
                                        <strong>Expédition</strong>
                                        <p>Livraison prévue sous 2-3 jours ouvrés</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="success-actions">
                            <a href="commandes.php" class="btn btn-primary">
                                <i class="fas fa-list"></i>
                                Voir mes commandes
                            </a>
                            <a href="boutique.php" class="btn btn-secondary">
                                <i class="fas fa-shopping-cart"></i>
                                Continuer mes achats
                            </a>
                        </div>

                        <!-- Support -->
                        <div class="support-notice">
                            <div class="support-icon">
                                <i class="fas fa-headset"></i>
                            </div>
                            <div class="support-content">
                                <strong>Besoin d'aide ?</strong>
                                <p>Notre équipe est disponible pour vous accompagner</p>
                                <a href="contact.php" class="support-link">
                                    Contacter le support
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>