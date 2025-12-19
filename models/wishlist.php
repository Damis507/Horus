<?php

class Wishlist extends Model {

    public function __construct() {
        $this->table = "wishlist";
        $this->getConnection();
    }

    // Ajouter un article à la wishlist
    public function ajouter(int $idUtilisateur, int $idArticle) {
        $this->getConnection();
        
        // Vérifier si l'article est déjà dans la wishlist
        if ($this->estDansWishlist($idUtilisateur, $idArticle)) {
            return false;
        }
        
        $stmt = $this->_connexion->prepare("INSERT INTO wishlist (id_utilisateur, id_article) VALUES (:id_user, :id_article)");
        $stmt->bindValue(':id_user', $idUtilisateur, PDO::PARAM_INT);
        $stmt->bindValue(':id_article', $idArticle, PDO::PARAM_INT);
        $stmt->execute();
        return true;
    }

    // Supprimer un article de la wishlist
    public function supprimer(int $idUtilisateur, int $idArticle) {
        $this->getConnection();
        $stmt = $this->_connexion->prepare("DELETE FROM wishlist WHERE id_utilisateur = :id_user AND id_article = :id_article");
        $stmt->bindValue(':id_user', $idUtilisateur, PDO::PARAM_INT);
        $stmt->bindValue(':id_article', $idArticle, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    // Vérifier si un article est dans la wishlist
    public function estDansWishlist(int $idUtilisateur, int $idArticle) {
        $this->getConnection();
        $stmt = $this->_connexion->prepare("SELECT COUNT(*) as count FROM wishlist WHERE id_utilisateur = :id_user AND id_article = :id_article");
        $stmt->bindValue(':id_user', $idUtilisateur, PDO::PARAM_INT);
        $stmt->bindValue(':id_article', $idArticle, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }

    // Récupérer la wishlist d'un utilisateur
    public function getWishlistUtilisateur(int $idUtilisateur) {
        $this->getConnection();
        $stmt = $this->_connexion->prepare("SELECT w.*, a.id as article_id, a.slug, a.nom, a.content, a.images, a.prix, a.video, a.type FROM wishlist w INNER JOIN article a ON w.id_article = a.id WHERE w.id_utilisateur = :id_user ORDER BY w.date_ajout DESC");
        $stmt->bindValue(':id_user', $idUtilisateur, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Compter le nombre d'articles dans la wishlist
    public function compterWishlist(int $idUtilisateur) {
        $this->getConnection();
        $stmt = $this->_connexion->prepare("SELECT COUNT(*) as count FROM wishlist WHERE id_utilisateur = :id_user");
        $stmt->bindValue(':id_user', $idUtilisateur, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['count'];
    }
}