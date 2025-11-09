<?php
include 'config.php';
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if(isset($_POST['create'])) {
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    $user_id = $_SESSION['user_id'];
    
    if(!empty($nom) && !empty($prix)) {
        $sql = "INSERT INTO produits (nom, description, prix, user_id) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        if($stmt->execute([$nom, $description, $prix, $user_id])) {
            header('Location: home.php');
            exit;
        } else {
            $error = "Erreur lors de la création du produit";
        }
    } else {
        $error = "Le nom et le prix sont obligatoires";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un produit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Ajouter un nouveau produit</h2>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="mb-3">
                <label>Nom:</label>
                <input type="text" name="nom" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Description:</label>
                <textarea name="description" class="form-control" rows="4"></textarea>
            </div>
            <div class="mb-3">
                <label>Prix :</label>
                <input type="number" step="0.01" min="0" name="prix" class="form-control" required>
            </div>
            <button type="submit" name="create" class="btn btn-success">Créer</button>
            <a href="home.php" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</body>
</html>