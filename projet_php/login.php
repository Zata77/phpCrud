<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="text-center">Connexion</h2>
                <?php
                if(isset($_POST['login'])){
                    $email = $_POST['email'];
                    $password = $_POST['password'];
                    
                    $sql = "SELECT * FROM utilisateurs WHERE email = ?";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$email]);
                    $user = $stmt->fetch();
                    
                    if($user && password_verify($password, $user['password'])){
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_nom'] = $user['nom'];
                        header('Location: home.php');
                        exit;
                    } else {
                        echo '<div class="alert alert-danger">Identifiants incorrects</div>';
                    }
                }
                ?>
                <form method="POST">
                    <div class="mb-3">
                        <label>Email:</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Mot de passe:</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-primary w-100">Se connecter</button>
                </form>
                <div class="text-center mt-3">
                    <a href="register.php">Créer un compte</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>