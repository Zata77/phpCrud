<?php
class Auth {
    public static function check() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: login.php');
            exit;
        }
    }

    public static function redirectIfLoggedIn() {
        if (isset($_SESSION['user_id'])) {
            header('Location: home.php');
            exit;
        }
    }

    public static function logout() {
        session_destroy();
        header('Location: login.php');
        exit;
    }
}
?>