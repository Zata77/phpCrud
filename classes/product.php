<?php
class Product {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // CRUD Methods
    public function create($nom, $description, $prix, $user_id) {
        $sql = "INSERT INTO produits (nom, description, prix, user_id) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nom, $description, $prix, $user_id]);
    }

    public function getAll() {
        $sql = "SELECT p.*, u.nom as proprietaire 
                FROM produits p 
                JOIN utilisateurs u ON p.user_id = u.id 
                ORDER BY p.id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT * FROM produits WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $nom, $description, $prix, $user_id) {
        $sql = "UPDATE produits SET nom = ?, description = ?, prix = ? WHERE id = ? AND user_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nom, $description, $prix, $id, $user_id]);
    }

    public function delete($id, $user_id) {
        // Vérifier la propriété avant suppression
        $product = $this->getById($id);
        if ($product && $product['user_id'] == $user_id) {
            $sql = "DELETE FROM produits WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$id]);
        }
        return false;
    }

    public function isOwner($product_id, $user_id) {
        $product = $this->getById($product_id);
        return $product && $product['user_id'] == $user_id;
    }

    public function getUserProducts($user_id) {
        $sql = "SELECT * FROM produits WHERE user_id = ? ORDER BY id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>