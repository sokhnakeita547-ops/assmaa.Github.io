<?php
include 'config.php';
$id = $_GET['id'];
$pdo->query("DELETE FROM produit WHERE ProduitId = $id");
header("Location: produit.php");
