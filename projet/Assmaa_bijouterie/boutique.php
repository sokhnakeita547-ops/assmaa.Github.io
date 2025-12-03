<?php
session_start();
include 'config.php';

if(!isset($_SESSION['UtilisateurId'])){
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: login.php");
    exit;
}

// Récupération des produits avec catégorie
$stmt = $pdo->query("
    SELECT p.*, c.Nom AS NomCategorie
    FROM produit p
    LEFT JOIN categories c ON p.CategorieId = c.CategorieId
    ORDER BY p.ProduitId DESC
");
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<div class="boutique-container">
    <div class="container">
        <!-- En-tête de la boutique -->
        <div class="boutique-header text-center">
            <h1 class="boutique-title">Notre Boutique</h1>
            <p class="boutique-subtitle">Découvrez notre collection exclusive de bijoux</p>
        </div>

        <?php if(empty($produits)): ?>
            <div class="empty-state text-center">
                <div class="empty-icon">
                    <i class="fas fa-gem"></i>
                </div>
                <h3>Aucun produit disponible</h3>
                <p>Revenez bientôt pour découvrir nos nouvelles collections</p>
            </div>
        <?php else: ?>
        
        <form method="post" action="commandes.php" class="boutique-form">
            <div class="products-grid">
                <div class="row">
                    <?php foreach($produits as $p): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="product-card">
                            <!-- Image du produit -->
                            <div class="product-image">
                                <?php if($p['Image']): ?>
                                    <img src="images/<?= htmlspecialchars($p['Image']) ?>" alt="<?= htmlspecialchars($p['Nom']) ?>">
                                <?php else: ?>
                                    <div class="no-image">
                                        <i class="fas fa-gem"></i>
                                        <span>Image non disponible</span>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Badge de catégorie -->
                                <div class="product-badge">
                                    <?= htmlspecialchars($p['NomCategorie'] ?? 'Non définie') ?>
                                </div>
                                
                                <!-- Badge de stock -->
                                <?php if($p['Stock'] <= 0): ?>
                                    <div class="stock-badge out-of-stock">
                                        <i class="fas fa-times-circle"></i>
                                        Rupture
                                    </div>
                                <?php elseif($p['Stock'] < 5): ?>
                                    <div class="stock-badge low-stock">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        Stock faible
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Contenu du produit -->
                            <div class="product-content">
                                <h3 class="product-title"><?= htmlspecialchars($p['Nom']) ?></h3>
                                <p class="product-description"><?= htmlspecialchars($p['Description']) ?></p>
                                
                                <div class="product-details">
                                    <div class="product-price">
                                        <?= number_format($p['Prix_unitaire'], 2) ?> FCFA
                                    </div>
                                    <div class="product-stock">
                                        <i class="fas fa-box"></i>
                                        <?= $p['Stock'] ?> en stock
                                    </div>
                                </div>

                                <!-- Sélection et quantité -->
                                <?php if($p['Stock'] > 0): ?>
                                    <div class="product-selection">
                                        <div class="selection-checkbox">
                                            <input type="checkbox" 
                                                   name="produits[<?= $p['ProduitId'] ?>][selected]" 
                                                   value="1" 
                                                   id="prod<?= $p['ProduitId'] ?>"
                                                   class="selection-input">
                                            <label for="prod<?= $p['ProduitId'] ?>" class="selection-label">
                                                <i class="fas fa-check"></i>
                                                Sélectionner
                                            </label>
                                        </div>
                                        
                                        <div class="quantity-selector">
                                            <label class="quantity-label">Quantité :</label>
                                            <div class="quantity-controls">
                                                <button type="button" class="quantity-btn minus" onclick="decreaseQuantity(<?= $p['ProduitId'] ?>)">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <input type="number" 
                                                       name="produits[<?= $p['ProduitId'] ?>][quantite]" 
                                                       value="1" 
                                                       min="1" 
                                                       max="<?= $p['Stock'] ?>" 
                                                       class="quantity-input"
                                                       id="quantity-<?= $p['ProduitId'] ?>">
                                                <button type="button" class="quantity-btn plus" onclick="increaseQuantity(<?= $p['ProduitId'] ?>, <?= $p['Stock'] ?>)">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="out-of-stock-message">
                                        <i class="fas fa-times-circle"></i>
                                        Produit indisponible
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Bouton de commande -->
            <div class="order-section">
                <button type="submit" class="btn order-btn">
                    <i class="fas fa-shopping-bag"></i>
                    Passer la commande sélectionnée
                </button>
            </div>
        </form>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>

<script>
// Gestion des quantités
function increaseQuantity(productId, maxStock) {
    const input = document.getElementById('quantity-' + productId);
    const currentValue = parseInt(input.value);
    if (currentValue < maxStock) {
        input.value = currentValue + 1;
    }
}

function decreaseQuantity(productId) {
    const input = document.getElementById('quantity-' + productId);
    const currentValue = parseInt(input.value);
    if (currentValue > 1) {
        input.value = currentValue - 1;
    }
}

// Animation au survol des cartes
document.addEventListener('DOMContentLoaded', function() {
    const productCards = document.querySelectorAll('.product-card');
    
    productCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});
</script>