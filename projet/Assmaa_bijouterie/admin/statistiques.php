<?php
session_start();
include 'config.php';
include 'header.php';

// Vérifier que l'utilisateur est admin
if(!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'administrateur'){
    header("Location: index.php");
    exit;
}

// 1️⃣ Chiffre d'affaires total
$stmtCA = $pdo->query("SELECT SUM(Montant_total) AS totalVentes FROM commandes WHERE Statut_commande='Payée'");
$totalVentes = $stmtCA->fetch(PDO::FETCH_ASSOC)['totalVentes'] ?? 0;

// 2️⃣ Nombre total de commandes
$stmtCmd = $pdo->query("SELECT COUNT(*) AS totalCommandes FROM commandes");
$totalCommandes = $stmtCmd->fetch(PDO::FETCH_ASSOC)['totalCommandes'] ?? 0;

// 3️⃣ Nombre total de produits
$stmtProd = $pdo->query("SELECT COUNT(*) AS totalProduits FROM produit");
$totalProduits = $stmtProd->fetch(PDO::FETCH_ASSOC)['totalProduits'] ?? 0;

// 4️⃣ Nombre total d'utilisateurs
$stmtUsers = $pdo->query("SELECT COUNT(*) AS totalUtilisateurs FROM utilisateur");
$totalUtilisateurs = $stmtUsers->fetch(PDO::FETCH_ASSOC)['totalUtilisateurs'] ?? 0;

// 5️⃣ Top 5 produits vendus
$stmtTop = $pdo->query("
    SELECT d.ProduitId, p.Nom, SUM(d.Quantite) AS totalVendu
    FROM details_commande d
    JOIN produit p ON d.ProduitId = p.ProduitId
    GROUP BY d.ProduitId
    ORDER BY totalVendu DESC
    LIMIT 5
");
$topProduits = $stmtTop->fetchAll(PDO::FETCH_ASSOC);

// 6️⃣ Commandes par statut
$stmtStatut = $pdo->query("
    SELECT Statut_commande, COUNT(*) as count 
    FROM commandes 
    GROUP BY Statut_commande
");
$commandesParStatut = $stmtStatut->fetchAll(PDO::FETCH_ASSOC);

// Préparer les données pour Chart.js
$labels = [];
$quantites = [];
foreach($topProduits as $p){
    $labels[] = $p['Nom'];
    $quantites[] = $p['totalVendu'];
}

// Préparer les données pour le graphique des statuts
$statutLabels = [];
$statutCounts = [];
$statutColors = [];
foreach($commandesParStatut as $statut){
    $statutLabels[] = $statut['Statut_commande'];
    $statutCounts[] = $statut['count'];
    
    // Couleurs selon le statut
    switch($statut['Statut_commande']){
        case 'Payée': $statutColors[] = '#28a745'; break;
        case 'En cours': $statutColors[] = '#ffc107'; break;
        case 'Annulée': $statutColors[] = '#dc3545'; break;
        default: $statutColors[] = '#6c757d';
    }
}
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="h4 mb-0">
                            <i class="fas fa-chart-bar me-2"></i>Tableau de Bord - Statistiques
                        </h2>
                        <span class="badge bg-light text-primary fs-6">
                            <i class="fas fa-sync-alt me-1"></i>En temps réel
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Cartes de statistiques -->
                    <div class="row mb-5">
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card stat-card bg-success text-white h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="card-title text-white-50">Chiffre d'affaires</h6>
                                            <h3 class="mb-0"><?= number_format($totalVentes, 0, ',', ' ') ?> FCFA</h3>
                                        </div>
                                        <div class="stat-icon">
                                            <i class="fas fa-money-bill-wave fa-2x"></i>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <small><i class="fas fa-check-circle me-1"></i>Commandes payées uniquement</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card stat-card bg-info text-white h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="card-title text-white-50">Total Commandes</h6>
                                            <h3 class="mb-0"><?= number_format($totalCommandes, 0, ',', ' ') ?></h3>
                                        </div>
                                        <div class="stat-icon">
                                            <i class="fas fa-shopping-cart fa-2x"></i>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <small><i class="fas fa-list me-1"></i>Tous statuts confondus</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card stat-card bg-warning text-dark h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="card-title text-dark-50">Produits</h6>
                                            <h3 class="mb-0"><?= number_format($totalProduits, 0, ',', ' ') ?></h3>
                                        </div>
                                        <div class="stat-icon">
                                            <i class="fas fa-box fa-2x"></i>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <small><i class="fas fa-database me-1"></i>Produits en catalogue</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card stat-card bg-purple text-white h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="card-title text-white-50">Utilisateurs</h6>
                                            <h3 class="mb-0"><?= number_format($totalUtilisateurs, 0, ',', ' ') ?></h3>
                                        </div>
                                        <div class="stat-icon">
                                            <i class="fas fa-users fa-2x"></i>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <small><i class="fas fa-user-plus me-1"></i>Utilisateurs inscrits</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Graphiques -->
                    <div class="row">
                        <div class="col-lg-8 mb-4">
                            <div class="card h-100">
                                <div class="card-header bg-dark text-white">
                                    <h5 class="mb-0">
                                        <i class="fas fa-chart-bar me-2"></i>Top 5 Produits les Plus Vendus
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="topProduitsChart" height="250"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header bg-dark text-white">
                                    <h5 class="mb-0">
                                        <i class="fas fa-chart-pie me-2"></i>Répartition des Commandes
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="statutCommandesChart" height="250"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tableau des top produits -->
                    <?php if(!empty($topProduits)): ?>
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="fas fa-trophy me-2"></i>Détails des Produits Populaires
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>Position</th>
                                                    <th>Produit</th>
                                                    <th class="text-center">Quantité Vendue</th>
                                                    <th class="text-center">ID Produit</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($topProduits as $index => $produit): ?>
                                                <tr>
                                                    <td>
                                                        <span class="badge bg-primary fs-6">#<?= $index + 1 ?></span>
                                                    </td>
                                                    <td>
                                                        <strong><?= htmlspecialchars($produit['Nom']) ?></strong>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge bg-success fs-6">
                                                            <?= number_format($produit['totalVendu'], 0, ',', ' ') ?> unités
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge bg-secondary">#<?= $produit['ProduitId'] ?></span>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Inclure Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="css/statistiques.css">

<script>
// Graphique des top produits
const ctx = document.getElementById('topProduitsChart').getContext('2d');
const topProduitsChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            label: 'Quantité vendue',
            data: <?= json_encode($quantites) ?>,
            backgroundColor: [
                'rgba(255, 99, 132, 0.7)',
                'rgba(54, 162, 235, 0.7)',
                'rgba(255, 206, 86, 0.7)',
                'rgba(75, 192, 192, 0.7)',
                'rgba(153, 102, 255, 0.7)'
            ],
            borderColor: [
                'rgba(255, 99, 132, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)'
            ],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { 
                display: false 
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return `Ventes: ${context.parsed.y} unités`;
                    }
                }
            }
        },
        scales: {
            y: { 
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Quantité vendue'
                }
            },
            x: {
                title: {
                    display: true,
                    text: 'Produits'
                }
            }
        }
    }
});

// Graphique des statuts de commandes
const ctxStatut = document.getElementById('statutCommandesChart').getContext('2d');
const statutCommandesChart = new Chart(ctxStatut, {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($statutLabels) ?>,
        datasets: [{
            data: <?= json_encode($statutCounts) ?>,
            backgroundColor: <?= json_encode($statutColors) ?>,
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const total = <?= $totalCommandes ?>;
                        const percentage = ((context.parsed / total) * 100).toFixed(1);
                        return `${context.label}: ${context.parsed} (${percentage}%)`;
                    }
                }
            }
        }
    }
});

// Animation des cartes de statistiques
document.addEventListener('DOMContentLoaded', function() {
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });
});
</script>