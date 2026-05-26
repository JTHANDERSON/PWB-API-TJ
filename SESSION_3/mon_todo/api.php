<?php
header('Content-Type: application/json');
require_once 'connexion.php';

$sql = "SELECT * FROM taches";

// ... ici du code viendra pour filtrer

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$taches = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($taches, JSON_PRETTY_PRINT);
?>