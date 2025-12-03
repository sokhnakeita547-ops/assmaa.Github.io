<?php
include 'config.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM utilisateur WHERE UtilisateurId = ?");
    $stmt->execute([$id]);
}

header("Location: utilisateur.php");
exit;
