<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Assmaa Bijouterie</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">
      <!-- Logo et nom de la marque -->
      <a class="navbar-brand" href="index.php">
        <div class="brand-container">
          <i class="fas fa-gem brand-icon"></i>
          <span class="brand-text">Assmaa Bijouterie</span>
        </div>
      </a>

      <!-- Bouton toggle pour mobile -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
              aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Menu de navigation -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a href="index.php" class="nav-link">
              <i class="fas fa-home nav-icon"></i>
              <span>Accueil</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="boutique.php" class="nav-link">
              <i class="fas fa-shopping-bag nav-icon"></i>
              <span>Boutique</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="mes_commandes.php" class="nav-link">
              <i class="fas fa-box nav-icon"></i>
              <span>Mes commandes</span>
            </a>
          </li>
          
          <!-- Section utilisateur connecté/déconnecté -->
          <?php if(isset($_SESSION['UtilisateurId'])) : ?>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" 
                 data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-user-circle nav-icon"></i>
                <span>Profil</span>
              </a>
              <ul class="dropdown-menu dropdown-menu-custom" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="login.php">
                  <i class="fas fa-sign-out-alt me-2"></i>
                  Déconnexion
                </a></li>
              </ul>
            </li>
          <?php else: ?>
            <li class="nav-item">
              <a href="login.php" class="nav-link">
                <i class="fas fa-sign-in-alt nav-icon"></i>
                <span>Connexion</span>
              </a>
            </li>
            <li class="nav-item">
              <a href="inscription.php" class="nav-link signup-btn">
                <i class="fas fa-user-plus nav-icon"></i>
                <span>Inscription</span>
              </a>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

<div class="container mt-4">

<!-- Scripts Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

