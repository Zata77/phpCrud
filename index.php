<?php
include 'config.php';

// Rediriger vers la page appropriée
if (User::isLoggedIn()) {
    header('Location: home.php');
} else {
    header('Location: login.php');
}
exit;
?>