<?php
include 'header.php';
include 'config.php';

// Récupération de tous les utilisateurs
$stmt = $pdo->query("SELECT * FROM utilisateur ORDER BY UtilisateurId DESC");
$utilisateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="h4 mb-0">
                            <i class="fas fa-users me-2"></i>Gérer les Utilisateurs
                        </h2>
                        <span class="badge bg-light text-primary fs-6">
                            <?= count($utilisateurs) ?> utilisateur(s)
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <a href="utilisateur_ajout.php" class="btn btn-success">
                            <i class="fas fa-user-plus me-2"></i>Ajouter un utilisateur
                        </a>
                        <div class="text-muted small">
                            <i class="fas fa-info-circle me-1"></i>
                            Gestion complète des utilisateurs du système
                        </div>
                    </div>

                    <?php if(!empty($utilisateurs)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th width="80" class="text-center">ID</th>
                                    <th>Nom</th>
                                    <th>Prénom</th>
                                    <th>Email</th>
                                    <th width="140" class="text-center">Téléphone</th>
                                    <th width="120" class="text-center">Rôle</th>
                                    <th width="140" class="text-center">Date d'inscription</th>
                                    <th width="200" class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($utilisateurs as $u): ?>
                                <tr class="transition-all">
                                    <td class="text-center">
                                        <span class="badge bg-secondary">#<?= htmlspecialchars($u['UtilisateurId']) ?></span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">
                                            <i class="fas fa-user text-muted me-2"></i>
                                            <?= htmlspecialchars($u['Nom']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-medium">
                                            <?= htmlspecialchars($u['Prenom']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 200px;" title="<?= htmlspecialchars($u['Email']) ?>">
                                            <i class="fas fa-envelope text-muted me-2"></i>
                                            <?= htmlspecialchars($u['Email']) ?>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-info text-dark">
                                            <i class="fas fa-phone me-1"></i>
                                            <?= htmlspecialchars($u['Telephone']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge role-badge role-<?= strtolower($u['Role']) ?>">
                                            <?= htmlspecialchars($u['Role']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            <?= date('d/m/Y', strtotime($u['Date_inscription'])) ?>
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="utilisateur_edit.php?id=<?= $u['UtilisateurId'] ?>" 
                                               class="btn btn-primary btn-sm px-3"
                                               data-bs-toggle="tooltip" 
                                               title="Modifier cet utilisateur">
                                                <i class="fas fa-edit me-1"></i>Modifier
                                            </a>
                                            <a href="utilisateur_delete.php?id=<?= $u['UtilisateurId'] ?>" 
                                               class="btn btn-danger btn-sm px-3"
                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer l\\'utilisateur <?= htmlspecialchars(addslashes($u['Nom'] . ' ' . $u['Prenom'])) ?> ? Cette action est irréversible.')"
                                               data-bs-toggle="tooltip"
                                               title="Supprimer cet utilisateur">
                                                <i class="fas fa-trash me-1"></i>Supprimer
                                            </a>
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
                            <i class="fas fa-users fa-4x text-muted mb-3"></i>
                        </div>
                        <h4 class="text-muted mb-3">Aucun utilisateur trouvé</h4>
                        <p class="text-muted mb-4">Commencez par ajouter votre premier utilisateur</p>
                        <a href="utilisateur_ajout.php" class="btn btn-success btn-lg">
                            <i class="fas fa-user-plus me-2"></i>Ajouter un utilisateur
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="css/utilisateurs.css">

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
            const userName = this.closest('tr').querySelector('.fw-semibold').textContent.trim();
            if (!confirm(`Êtes-vous sûr de vouloir supprimer l'utilisateur "${userName}" ? Cette action est irréversible.`)) {
                e.preventDefault();
            }
        });
    });
});
</script>

