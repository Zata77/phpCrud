<?php
session_start();

// Autoloader pour les classes
spl_autoload_register(function ($class_name) {
    include 'classes/' . $class_name . '.php';
});

// Inclure la base de données
$database = Database::getInstance();
?>