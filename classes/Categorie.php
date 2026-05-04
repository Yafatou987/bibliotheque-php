<?php
require_once("../config/database.php");

class Categorie {

    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function ajouter($libelle) {
        $sql = "INSERT INTO categories(libelle) VALUES(?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$libelle]);
    }

    public function afficher() {
        return $this->conn->query("SELECT * FROM categories");
    }

    public function supprimer($id) {
        $stmt = $this->conn->prepare("DELETE FROM categories WHERE id=?");
        return $stmt->execute([$id]);
    }
}