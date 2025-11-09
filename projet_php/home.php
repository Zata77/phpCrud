<?php
include 'config.php';
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$sql = "SELECT p.*, u.nom as proprietaire 
        FROM produits p 
        JOIN utilisateurs u ON p.user_id = u.id 
        ORDER BY p.id DESC";
$stmt = $pdo->query($sql);
$produits = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Mon Site</a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    Bienvenue, <?= $_SESSION['user_nom'] ?>
                </span>
                <a class="nav-link" href="logout.php">Déconnexion</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Liste des produits</h2>
            <a href="create.php" class="btn btn-success">+ Ajouter un produit</a>
        </div>
        
        <?php if(empty($produits)): ?>
            <div class="alert alert-info">Aucun produit trouvé.</div>
        <?php else: ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Description</th>
                        <th>Prix</th>
                        <th>Propriétaire</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($produits as $produit): ?>
                    <tr>
                        <td><?= $produit['id'] ?></td>
                        <td><?= $produit['nom'] ?></td>
                        <td><?= $produit['description'] ?></td>
                        <td><?= $produit['prix'] ?>DH</td>
                        <td><?= $produit['proprietaire'] ?></td>
                        <td>
                            <?php if($produit['user_id'] == $_SESSION['user_id']): ?>
                                <a href="edit.php?id=<?= $produit['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                                <a href="delete.php?id=<?= $produit['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr?')">Supprimer</a>
                            <?php else: ?>
                                <span class="text-muted">Non autorisé</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>