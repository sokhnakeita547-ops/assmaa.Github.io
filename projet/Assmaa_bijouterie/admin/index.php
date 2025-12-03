<?php
include 'header.php'; // vérifie la session admin
?>

<div class="container mt-5">
    <h2>Bienvenue sur le Dashboard Admin</h2>

    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Produits</h5>
                    <p>Gérer les bijoux</p>
                    <a href="produit.php" class="btn btn-primary">Voir</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Commandes</h5>
                    <p>Voir les commandes</p>
                    <a href="commandes.php" class="btn btn-primary">Voir</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Utilisateurs</h5>
                    <p>Gérer les clients</p>
                    <a href="utilisateur.php" class="btn btn-primary">Voir</a>
                </div>
            </div>
        </div>
    </div>
</div>
