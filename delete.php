<?php
include 'config.php';
Auth::check();

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $product = new Product();
    
    // La méthode delete vérifie déjà la propriété
    $product->delete($id, User::getCurrentUserId());
}

header('Location: home.php');
exit;
?>