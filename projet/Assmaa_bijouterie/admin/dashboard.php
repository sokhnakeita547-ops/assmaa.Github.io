<?php
include 'config.php';
checkAdmin();

// Comptage des éléments avec gestion d'erreurs
try {
    $nb_produits = $pdo->query("SELECT COUNT(*) FROM produit")->fetchColumn();
    $nb_categories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    $nb_utilisateurs = $pdo->query("SELECT COUNT(*) FROM utilisateur")->fetchColumn();
    $nb_commandes = $pdo->query("SELECT COUNT(*) FROM commandes")->fetchColumn();
    
    // Statistiques supplémentaires
    $chiffre_affaires = $pdo->query("SELECT SUM(Montant_total) FROM commandes WHERE Statut_commande='Payée'")->fetchColumn() ?? 0;
    $commandes_en_cours = $pdo->query("SELECT COUNT(*) FROM commandes WHERE Statut_commande='En cours'")->fetchColumn();
    $produits_stock_faible = $pdo->query("SELECT COUNT(*) FROM produit WHERE Stock < 10")->fetchColumn();
    
} catch (PDOException $e) {
    // Gestion silencieuse des erreurs ou log
    $nb_produits = $nb_categories = $nb_utilisateurs = $nb_commandes = 0;
    $chiffre_affaires = $commandes_en_cours = $produits_stock_faible = 0;
}
?>

<?php include 'header.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <!-- En-tête du dashboard -->
            <div class="dashboard-header mb-5">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="h2 mb-2 text-dark fw-bold">
                            <i class="fas fa-tachometer-alt me-3 text-primary"></i>Tableau de Bord Administratif
                        </h1>
                        <p class="text-muted mb-0">
                            Vue d'ensemble complète de votre plateforme e-commerce
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="last-update">
                            <small class="text-muted">
                                <i class="fas fa-sync-alt me-1"></i>
                                Mis à jour : <?= date('d/m/Y à H:i') ?>
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Première ligne : 4 cartes principales -->
            <div class="row mb-4">
                <!-- Produits -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card bg-primary text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-white-50">Produits</h6>
                                    <h2 class="mb-0"><?= number_format($nb_produits, 0, ',', ' ') ?></h2>
                                    <small class="text-white-50">Total en catalogue</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-box fa-3x"></i>
                                </div>
                            </div>
                            <?php if($produits_stock_faible > 0): ?>
                            <div class="mt-3 alert-stock">
                                <small class="text-warning">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    <?= $produits_stock_faible ?> produit(s) en stock faible
                                </small>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Catégories -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card bg-success text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-white-50">Catégories</h6>
                                    <h2 class="mb-0"><?= number_format($nb_categories, 0, ',', ' ') ?></h2>
                                    <small class="text-white-50">Catégories actives</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-tags fa-3x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Utilisateurs -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card bg-warning text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-white-50">Utilisateurs</h6>
                                    <h2 class="mb-0"><?= number_format($nb_utilisateurs, 0, ',', ' ') ?></h2>
                                    <small class="text-white-50">Comptes enregistrés</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-users fa-3x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Commandes -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card bg-danger text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-white-50">Commandes</h6>
                                    <h2 class="mb-0"><?= number_format($nb_commandes, 0, ',', ' ') ?></h2>
                                    <small class="text-white-50">Total des commandes</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-shopping-cart fa-3x"></i>
                                </div>
                            </div>
                            <?php if($commandes_en_cours > 0): ?>
                            <div class="mt-3 alert-commandes">
                                <small class="text-white">
                                    <i class="fas fa-clock me-1"></i>
                                    <?= $commandes_en_cours ?> en attente
                                </small>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Deuxième ligne : 3 cartes supplémentaires -->
            <div class="row mb-5">
                <!-- Chiffre d'affaires -->
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card stat-card bg-info text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-white-50">Chiffre d'Affaires</h6>
                                    <h3 class="mb-0"><?= number_format($chiffre_affaires, 0, ',', ' ') ?> FCFA</h3>
                                    <small class="text-white-50">Commandes payées</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-money-bill-wave fa-3x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Commandes en cours -->
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card stat-card bg-purple text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-white-50">Commandes en Cours</h6>
                                    <h2 class="mb-0"><?= number_format($commandes_en_cours, 0, ',', ' ') ?></h2>
                                    <small class="text-white-50">En attente de traitement</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-clock fa-3x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alertes Stock -->
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card stat-card bg-dark text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-white-50">Alertes Stock</h6>
                                    <h2 class="mb-0"><?= number_format($produits_stock_faible, 0, ',', ' ') ?></h2>
                                    <small class="text-white-50">Produits à réapprovisionner</small>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-exclamation-triangle fa-3x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions rapides -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">
                                <i class="fas fa-bolt me-2 text-warning"></i>Actions Rapides
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-lg-2 col-md-4 col-6">
                                    <a href="produit.php" class="btn btn-outline-primary w-100 h-100 py-3">
                                        <i class="fas fa-plus-circle fa-2x mb-2"></i>
                                        <div>Nouveau Produit</div>
                                    </a>
                                </div>
                                <div class="col-lg-2 col-md-4 col-6">
                                    <a href="categories.php" class="btn btn-outline-success w-100 h-100 py-3">
                                        <i class="fas fa-folder-plus fa-2x mb-2"></i>
                                        <div>Nouvelle Catégorie</div>
                                    </a>
                                </div>
                                <div class="col-lg-2 col-md-4 col-6">
                                    <a href="utilisateur.php" class="btn btn-outline-warning w-100 h-100 py-3">
                                        <i class="fas fa-user-plus fa-2x mb-2"></i>
                                        <div>Nouvel Utilisateur</div>
                                    </a>
                                </div>
                                <div class="col-lg-2 col-md-4 col-6">
                                    <a href="commandes.php" class="btn btn-outline-info w-100 h-100 py-3">
                                        <i class="fas fa-list-alt fa-2x mb-2"></i>
                                        <div>Voir Commandes</div>
                                    </a>
                                </div>
                                <div class="col-lg-2 col-md-4 col-6">
                                    <a href="statistiques.php" class="btn btn-outline-dark w-100 h-100 py-3">
                                        <i class="fas fa-chart-bar fa-2x mb-2"></i>
                                        <div>Statistiques</div>
                                    </a>
                                </div>
                                <div class="col-lg-2 col-md-4 col-6">
                                    <a href="produit.php" class="btn btn-outline-danger w-100 h-100 py-3">
                                        <i class="fas fa-boxes fa-2x mb-2"></i>
                                        <div>Gestion Stock</div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="css/dashboard.css">

<script>
// Animation des cartes au chargement
document.addEventListener('DOMContentLoaded', function() {
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('fade-in-up');
    });
    
    // Mise à jour automatique toutes les 5 minutes
    setInterval(() => {
        const updateElement = document.querySelector('.last-update small');
        if (updateElement) {
            const now = new Date();
            updateElement.textContent = `Mis à jour : ${now.toLocaleDateString('fr-FR')} à ${now.toLocaleTimeString('fr-FR', {hour: '2-digit', minute:'2-digit'})}`;
        }
    }, 300000);
});
</script>

