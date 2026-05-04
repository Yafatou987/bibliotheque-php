<?php
require_once("../config/database.php");

class Livre {

    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function ajouter($titre, $isbn, $annee, $quantite, $auteur_id, $categorie_id) {
        $sql = "INSERT INTO livres(titre, isbn, annee, quantite, auteur_id, categorie_id)
                VALUES(?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$titre, $isbn, $annee, $quantite, $auteur_id, $categorie_id]);
    }

    public function afficher() {
        $sql = "SELECT l.*, a.nom, c.libelle 
                FROM livres l
                JOIN auteurs a ON l.auteur_id = a.id
                JOIN categories c ON l.categorie_id = c.id";
        return $this->conn->query($sql);
    }

    public function supprimer($id) {
        $stmt = $this->conn->prepare("DELETE FROM livres WHERE id=?");
        return $stmt->execute([$id]);
    }
}