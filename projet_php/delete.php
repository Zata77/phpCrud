<?php
include 'config.php';
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Vérifier si l'utilisateur est le propriétaire avant de supprimer
    $sql = "SELECT * FROM produits WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $produit = $stmt->fetch();
    
    if($produit && $produit['user_id'] == $_SESSION['user_id']) {
        $sql = "DELETE FROM produits WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
    }
}

header('Location: home.php');
exit;
?>