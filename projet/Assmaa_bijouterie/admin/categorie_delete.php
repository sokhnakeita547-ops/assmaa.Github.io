<?php
include 'config.php';
$id = $_GET['id'];
$pdo->query("DELETE FROM categories WHERE CategorieId = $id");
header("Location: categories.php");
