<?php
require_once 'connexion.php';

$action = $_GET['action'] ?? '';

if($action === 'changer_statut') {
    $id = intval($_GET['id'] ?? 0);
    $nouveau = $_GET['nouveau'] ?? '';
    
    $statuts_valides = ['todo', 'progress', 'done'];
    
    if($id > 0 && in_array($nouveau, $statuts_valides)) {
        $stmt = $pdo->prepare("UPDATE taches SET statut = :statut WHERE id = :id");
        $stmt->execute(['statut' => $nouveau, 'id' => $id]);
    }
}

header('Location: index.php');
exit;
?>