<?php
// Paramètres de connexion à la base de données
$host = "localhost";
$db   = "assmaa";
$user = "root";
$pass = "";
$charset = "utf8mb4";

// Options PDO pour sécurité et performance
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Affiche les erreurs
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Retourne les résultats sous forme de tableau associatif
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Prépare les requêtes correctement
];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=$charset", $user, $pass, $options);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// Démarrage de la session si nécessaire
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Fonctions pour l’admin (à mettre UNE SEULE FOIS)

if (!function_exists('isAdmin')) {
    function isAdmin() {
        return isset($_SESSION['Role']) && $_SESSION['Role'] === 'administrateur';
    }
}

if (!function_exists('checkAdmin')) {
    function checkAdmin() {
        if (!isAdmin()) {
            header("Location: login.php");
            exit;
        }
    }
}
