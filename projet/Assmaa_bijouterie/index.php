<?php include 'header.php'; ?>

<!-- ======================= HERO SECTION ======================= -->
<section class="hero">
    <div class="hero-overlay"></div>
    
    <div class="container-fluid">
        <div class="row align-items-center justify-content-center hero-content">
            
            <!-- Partie Image (3/4 de l'écran) -->
            <div class="col-lg-9 col-md-12 hero-image-section">
                <div class="hero-image-container text-center">
                    <!-- Cadre décoratif autour de l'image -->
                    <div class="image-frame">
                        <div class="frame-border frame-border-top"></div>
                        <div class="frame-border frame-border-right"></div>
                        <div class="frame-border frame-border-bottom"></div>
                        <div class="frame-border frame-border-left"></div>
                        
                        <!-- Image avec overlay et effet de brillance -->
                        <div class="image-wrapper">
                            <img src="images/img11.png" alt="Bijoux Assmaa" class="hero-image">
                            <div class="image-overlay"></div>
                            <div class="image-shine"></div>
                        </div>
                        
                        <!-- Éléments décoratifs -->
                        <div class="decorative-corner corner-top-left">
                            <i class="fas fa-gem"></i>
                        </div>
                        <div class="decorative-corner corner-top-right">
                            <i class="fas fa-gem"></i>
                        </div>
                        <div class="decorative-corner corner-bottom-left">
                            <i class="fas fa-gem"></i>
                        </div>
                        <div class="decorative-corner corner-bottom-right">
                            <i class="fas fa-gem"></i>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bouton Explorer centré en dessous de l'image -->
        <div class="row justify-content-center mt-6">
            <div class="col-12 text-center">
                <a href="boutique.php" class="btn-primary hero-btn">Explorer la Boutique</a>
            </div>
        </div>

<!-- ======================= A PROPOS ======================= -->
<section class="about container">
    <div class="section-header">
        <h2 class="section-title">À propos de nous</h2>
        <div class="section-divider"></div>
    </div>
    <div class="about-content">
        <p class="about-text">
            Assmaa Bijouterie est une plateforme de vente en ligne spécialisée dans les bijoux haut de gamme.
            Notre objectif est d'offrir aux clients des produits de qualité, un design unique et un service irréprochable.
            Chaque pièce a été soigneusement sélectionnée pour ajouter éclat et élégance à votre style.
        </p>
    </div>
</section>

<!-- ======================= PRODUITS PHARES ======================= -->
<section class="featured container">
    <div class="section-header">
        <h2 class="section-title">Nos Produits Phares</h2>
        <div class="section-divider"></div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card h-100 shadow-sm product-card">
                <div class="card-img-container">
                    <img src="images/img03.jpg" class="product-img" alt="Collier en Or 18K">
                </div>
                <div class="card-body">
                    <h5 class="card-title">Boucles d'oreilles</h5>
                    <p class="card-text">Des bijoux élégants et intemporels.</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card h-100 shadow-sm product-card">
                <div class="card-img-container">
                    <img src="images/img3.jpg" class="product-img" alt="Bracelet Diamanté">
                </div>
                <div class="card-body">
                    <h5 class="card-title">Bague Diamantée</h5>
                    <p class="card-text">Brillez de mille feux.</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card h-100 shadow-sm product-card">
                <div class="card-img-container">
                    <img src="images/img9.jpg" class="product-img" alt="Boucles d'oreilles">
                </div>
                <div class="card-body">
                    <h5 class="card-title">Bracelets</h5>
                    <p class="card-text">Une touche de finesse.</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card h-100 shadow-sm product-card">
                <div class="card-img-container">
                    <video class="product-video" controls>
                        <source src="videos/video3.mp4" type="video/mp4">
                        Votre navigateur ne supporte pas la lecture de vidéos.
                    </video>
                </div>
                <div class="card-body">
                    <h5 class="card-title">Bracelets</h5>
                    <p class="card-text">Une touche de finesse.</p>
                </div>
            </div>
        </div>

         <div class="col-md-3 col-sm-6 mb-4">
            <div class="card h-100 shadow-sm product-card">
                <div class="card-img-container">
                    <video class="product-video" controls>
                        <source src="videos/video5.mp4" type="video/mp4">
                        Votre navigateur ne supporte pas la lecture de vidéos.
                    </video>
                </div>
                <div class="card-body">
                    <h5 class="card-title">Bracelets</h5>
                    <p class="card-text">Bracelet manchette en or poli, moderne et chic, idéal pour ajouter une touche de luxe à votre poignet.</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card h-100 shadow-sm product-card">
                <div class="card-img-container">
                    <video class="product-video" controls>
                        <source src="videos/video9.mp4" type="video/mp4">
                        Votre navigateur ne supporte pas la lecture de vidéos.
                    </video>
                </div>
                <div class="card-body">
                    <h5 class="card-title">Colliers</h5>
                    <p class="card-text">Des colliers élégants , parfaits pour sublimer vos tenues de soirée avec une touche de raffinement intemporel.</p>
                </div>
            </div>
        </div>
    </div>
</section>

