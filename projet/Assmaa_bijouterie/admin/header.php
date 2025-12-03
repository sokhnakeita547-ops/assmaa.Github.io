<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require 'config.php';
checkAdmin();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .navbar-admin {
        background: #2c3e50;
        padding: 1rem;
    }
    .navbar-admin a {
        color: white;
        margin: 255 10px;
    }
    body {
        padding-top: 70px;
        border: 8px solid #000000; /* Bordure noire épaisse */
        margin: 0;
        min-height: 100vh;
        box-sizing: border-box;
    }
</style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-admin fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-cogs"></i> Admin Panel
            </a>
            <div class="navbar-nav">
                <a class="nav-link" href="dashboard.php">Dashboard</a>
                <a class="nav-link" href="produit.php">Produits</a>
                <a class="nav-link" href="categories.php">Catégories</a>
                <a class="nav-link" href="utilisateur.php">Utilisateurs</a>
                <a class="nav-link" href="commandes.php">Commandes</a>
                <a class="nav-link" href="statistiques.php">Statistiques</a>
                <a class="nav-link text-danger" href="logout.php">Déconnexion</a>
            </div>
        </div>
    </nav>
    <div class="container mt-4">