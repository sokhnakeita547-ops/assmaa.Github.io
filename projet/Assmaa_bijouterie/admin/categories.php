<?php
include 'header.php';
include 'config.php';

// Récupération des catégories
$stmt = $pdo->query("SELECT * FROM categories ORDER BY CategorieId DESC");
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="h4 mb-0">
                            <i class="fas fa-tags me-2"></i>Gérer les Catégories
                        </h2>
                        <span class="badge bg-light text-primary fs-6">
                            <?= $stmt->rowCount() ?> catégorie(s)
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <a href="categorie_ajout.php" class="btn btn-success">
                            <i class="fas fa-plus-circle me-2"></i>Ajouter une catégorie
                        </a>
                        <div class="text-muted small">
                            <i class="fas fa-info-circle me-1"></i>
                            Cliquez sur les actions pour modifier ou supprimer
                        </div>
                    </div>

                    <?php if($stmt->rowCount() > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th width="100" class="text-center">ID</th>
                                    <th>Nom de la catégorie</th>
                                    <th width="200" class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($c = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                <tr class="transition-all">
                                    <td class="text-center">
                                        <span class="badge bg-secondary fs-6">#<?= $c['CategorieId'] ?></span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-folder text-primary me-3 fs-5"></i>
                                            <span class="fw-semibold fs-6"><?= htmlspecialchars($c['Nom']) ?></span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="categorie_edit.php?id=<?= $c['CategorieId'] ?>" 
                                               class="btn btn-primary btn-sm px-3"
                                               data-bs-toggle="tooltip" 
                                               title="Modifier cette catégorie">
                                                <i class="fas fa-edit me-1"></i>Modifier
                                            </a>
                                            <a href="categorie_delete.php?id=<?= $c['CategorieId'] ?>" 
                                               class="btn btn-danger btn-sm px-3"
                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer la catégorie \'<?= htmlspecialchars(addslashes($c['Nom'])) ?>\' ?')"
                                               data-bs-toggle="tooltip"
                                               title="Supprimer cette catégorie">
                                                <i class="fas fa-trash me-1"></i>Supprimer
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-tags fa-4x text-muted mb-3"></i>
                        </div>
                        <h4 class="text-muted mb-3">Aucune catégorie trouvée</h4>
                        <p class="text-muted mb-4">Commencez par ajouter votre première catégorie</p>
                        <a href="categorie_ajout.php" class="btn btn-success btn-lg">
                            <i class="fas fa-plus-circle me-2"></i>Ajouter une catégorie
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="css/categories.css">

<script>
// Activation des tooltips Bootstrap
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
});
</script>

