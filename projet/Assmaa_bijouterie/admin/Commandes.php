<?php
include 'header.php';
include 'config.php';

// Calcul du chiffre d’affaires total
$chiffre_affaire_total = null;
if(isset($_POST['chiffre_affaire'])){
    $stmt = $pdo->query("SELECT SUM(Montant_total) AS totalVentes FROM commandes");
    $chiffre_affaire_total = $stmt->fetch(PDO::FETCH_ASSOC)['totalVentes'];
}

// Suppression commande + détails
if (isset($_GET['delete'])) {
    $deleteId = $_GET['delete'];

    $stmtDelDetails = $pdo->prepare("DELETE FROM details_commande WHERE CommandeId = ?");
    $stmtDelDetails->execute([$deleteId]);

    $stmtDel = $pdo->prepare("DELETE FROM commandes WHERE CommandeId = ?");
    $stmtDel->execute([$deleteId]);

    header("Location: commandes.php");
    exit;
}

// Mise à jour statut
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['commande_id'], $_POST['statut'])) {
    $id = $_POST['commande_id'];
    $statut = $_POST['statut'];
    $stmtUpdate = $pdo->prepare("UPDATE commandes SET Statut_commande = ? WHERE CommandeId = ?");
    $stmtUpdate->execute([$statut, $id]);
    header("Location: commandes.php");
    exit;
}

// Récupération des commandes
$stmt = $pdo->query("
    SELECT c.*, u.Nom, u.Prenom, u.Email, u.Telephone
    FROM commandes c
    LEFT JOIN utilisateur u ON c.UtilisateurId = u.UtilisateurId
    ORDER BY c.CommandeId DESC
");
$commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="h4 mb-0">
                            <i class="fas fa-shopping-cart me-2"></i>Gestion des Commandes
                        </h2>
                        <span class="badge bg-light text-primary fs-6">
                            <?= count($commandes) ?> commande(s)
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Chiffre d'affaires -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <form method="post" class="d-flex gap-2 align-items-center">
                                <button type="submit" name="chiffre_affaire" class="btn btn-success">
                                    <i class="fas fa-chart-line me-2"></i>Chiffre d'affaires total
                                </button>
                                <?php if ($chiffre_affaire_total !== null): ?>
                                    <div class="alert alert-success mb-0 py-2 px-3">
                                        <strong><?= number_format($chiffre_affaire_total, 2) ?> FCFA</strong>
                                    </div>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>

                    <?php if(!empty($commandes)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th width="80" class="text-center">ID</th>
                                    <th>Client</th>
                                    <th>Email</th>
                                    <th>Téléphone</th>
                                    <th width="120" class="text-center">Montant</th>
                                    <th width="120" class="text-center">Statut</th>
                                    <th width="140" class="text-center">Date</th>
                                    <th width="300" class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($commandes as $c): ?>
                                <tr class="transition-all">
                                    <td class="text-center">
                                        <span class="badge bg-secondary">#<?= $c['CommandeId'] ?></span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?= htmlspecialchars($c['Nom'].' '.$c['Prenom']) ?></div>
                                    </td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 200px;" title="<?= htmlspecialchars($c['Email']) ?>">
                                            <i class="fas fa-envelope text-muted me-1"></i>
                                            <?= htmlspecialchars($c['Email']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <i class="fas fa-phone text-muted me-1"></i>
                                        <?= htmlspecialchars($c['Telephone']) ?>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success fs-6">
                                            <?= number_format($c['Montant_total'], 2) ?> FCFA
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge statut-badge statut-<?= strtolower(str_replace(' ', '-', $c['Statut_commande'])) ?>">
                                            <?= htmlspecialchars($c['Statut_commande']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            <?= date('d/m/Y', strtotime($c['Date_commande'])) ?>
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex flex-column gap-2">
                                            <div class="d-flex gap-2 justify-content-center">
                                                <a href="commande_detail.php?id=<?= $c['CommandeId'] ?>" 
                                                   class="btn btn-info btn-sm flex-fill"
                                                   data-bs-toggle="tooltip" 
                                                   title="Voir les détails de la commande">
                                                    <i class="fas fa-eye me-1"></i>Détails
                                                </a>
                                                <a href="?delete=<?= $c['CommandeId'] ?>" 
                                                   class="btn btn-danger btn-sm flex-fill"
                                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer la commande #<?= $c['CommandeId'] ?> ?')"
                                                   data-bs-toggle="tooltip"
                                                   title="Supprimer cette commande">
                                                    <i class="fas fa-trash me-1"></i>Supprimer
                                                </a>
                                            </div>
                                            <form method="POST" class="d-flex gap-2">
                                                <input type="hidden" name="commande_id" value="<?= $c['CommandeId'] ?>">
                                                <select name="statut" class="form-control form-control-sm" 
                                                        data-bs-toggle="tooltip"
                                                        title="Changer le statut de la commande">
                                                    <option value="En cours" <?= $c['Statut_commande']=='En cours'?'selected':'' ?>>En cours</option>
                                                    <option value="Payée" <?= $c['Statut_commande']=='Payée'?'selected':'' ?>>Payée</option>
                                                    <option value="Annulée" <?= $c['Statut_commande']=='Annulée'?'selected':'' ?>>Annulée</option>
                                                </select>
                                                <button class="btn btn-primary btn-sm px-3" 
                                                        data-bs-toggle="tooltip"
                                                        title="Mettre à jour le statut">
                                                    <i class="fas fa-sync-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                        </div>
                        <h4 class="text-muted mb-3">Aucune commande trouvée</h4>
                        <p class="text-muted">Les commandes apparaîtront ici lorsqu'elles seront passées.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="css/commandes.css">

<script>
// Activation des tooltips Bootstrap
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
    
    // Confirmation améliorée pour la suppression
    const deleteButtons = document.querySelectorAll('a[href*="delete"]');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cette commande ? Cette action est irréversible.')) {
                e.preventDefault();
            }
        });
    });
});
</script>

