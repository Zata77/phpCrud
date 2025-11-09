<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="text-center">Créer un compte</h2>
                <?php
                if(isset($_POST['register'])){
                    $nom = $_POST['nom'];
                    $email = $_POST['email'];
                    $password = $_POST['password'];
                    $confirm_password = $_POST['confirm_password'];
                    
                    $email_regex = '/^[a-zA-Z0-9._%+-]+@gmail\.com$/';
                    $password_regex = '/^.{8,}$/';
                    
                    $errors = [];
                    
                    if(empty($nom) || empty($email) || empty($password)) {
                        $errors[] = "Tous les champs sont obligatoires";
                    }
                    
                    if(!preg_match($email_regex, $email)) {
                        $errors[] = "L'email doit être un email Gmail valide";
                    }
                    
                    if(!preg_match($password_regex, $password)) {
                        $errors[] = "Le mot de passe doit contenir au moins 8 caractères";
                    }
                    
                    if($password !== $confirm_password) {
                        $errors[] = "Les mots de passe ne correspondent pas";
                    }
                    
                    $sql = "SELECT id FROM utilisateurs WHERE email = ?";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$email]);
                    
                    if($stmt->fetch()) {
                        $errors[] = "Cet email est déjà utilisé";
                    }
                    
                    if(empty($errors)) {
                        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                        $sql = "INSERT INTO utilisateurs (nom, email, password) VALUES (?, ?, ?)";
                        $stmt = $pdo->prepare($sql);
                        
                        if($stmt->execute([$nom, $email, $hashed_password])) {
                            echo '<div class="alert alert-success">Compte créé avec succès! <a href="login.php">Se connecter</a></div>';
                        } else {
                            $errors[] = "Erreur lors de la création du compte";
                        }
                    }
                    
                    if(!empty($errors)) {
                        foreach($errors as $error) {
                            echo '<div class="alert alert-danger">'.$error.'</div>';
                        }
                    }
                }
                ?>
                <form method="POST">
                    <div class="mb-3">
                        <label>Nom complet:</label>
                        <input type="text" name="nom" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Email:</label>
                        <input type="email" name="email" class="form-control" required>
                        <div class="form-text">Doit être un email Gmail</div>
                    </div>
                    <div class="mb-3">
                        <label>Mot de passe:</label>
                        <input type="password" name="password" class="form-control" required>
                        <div class="form-text">Au moins 8 caractères</div>
                    </div>
                    <div class="mb-3">
                        <label>Confirmer le mot de passe:</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    <button type="submit" name="register" class="btn btn-success w-100">Créer le compte</button>
                </form>
                <div class="text-center mt-3">
                    <a href="login.php">Déjà un compte? Se connecter</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>