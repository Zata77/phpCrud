<?php
class User {
    private $db;
    private $id;
    private $nom;
    private $email;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function register($nom, $email, $password) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO utilisateurs (nom, email, password) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nom, $email, $hashed_password]);
    }

    public function login($email, $password) {
        $sql = "SELECT * FROM utilisateurs WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $this->id = $user['id'];
            $this->nom = $user['nom'];
            $this->email = $user['email'];
            
            $_SESSION['user_id'] = $this->id;
            $_SESSION['user_nom'] = $this->nom;
            return true;
        }
        return false;
    }

    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public static function getCurrentUserId() {
        return $_SESSION['user_id'] ?? null;
    }

    public static function getCurrentUserName() {
        return $_SESSION['user_nom'] ?? null;
    }

    // Getters
    public function getId() { return $this->id; }
    public function getNom() { return $this->nom; }
    public function getEmail() { return $this->email; }
}
?>