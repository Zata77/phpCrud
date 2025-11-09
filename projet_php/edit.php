<?php
include 'config.php';
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM produits WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $produit = $stmt->fetch();

    // Vérifier si l'utilisateur est le propriétaire
    if($produit['user_id'] != $_SESSION['user_id']) {
        header('Location: home.php');
        exit;
    }
}

if(isset($_POST['update'])) {
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    
    $sql = "UPDATE produits SET nom = ?, description = ?, prix = ? WHERE id = ? AND user_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $description, $prix, $id, $_SESSION['user_id']]);
    header('Location: home.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Modifier le produit</h2>
        <form method="POST">
            <div class="mb-3">
                <label>Nom:</label>
                <input type="text" name="nom" class="form-control" value="<?= $produit['nom'] ?>" required>
            </div>
            <div class="mb-3">
                <label>Description:</label>
                <textarea name="description" class="form-control"><?= $produit['description'] ?></textarea>
            </div>
            <div class="mb-3">
                <label>Prix:</label>
                <input type="number" step="0.01" name="prix" class="form-control" value="<?= $produit['prix'] ?>" required>
            </div>
            <button type="submit" name="update" class="btn btn-primary">Modifier</button>
            <a href="home.php" class="btn btn-secondary">Retour</a>
        </form>
    </div>
</body>
</html>