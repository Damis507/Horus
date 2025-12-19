<?php
class Note extends Model {

    public function __construct() {
        $this->table = "note";
        $this->getConnection();
    }

    // Ajouter ou modifier une note
    public function noterArticle(int $idUtilisateur, int $idArticle, int $note) {
        $this->getConnection();
        
        // Vérifier si l'utilisateur a déjà noté
        $stmt = $this->_connexion->prepare("SELECT id FROM note WHERE id_utilisateur = :id_user AND id_article = :id_article");
        $stmt->bindValue(':id_user', $idUtilisateur, PDO::PARAM_INT);
        $stmt->bindValue(':id_article', $idArticle, PDO::PARAM_INT);
        $stmt->execute();
        $existingNote = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($existingNote) {
            // Modifier la note existante
            $stmt = $this->_connexion->prepare("UPDATE note SET note = :note, date_note = NOW() WHERE id = :id");
            $stmt->bindValue(':note', $note, PDO::PARAM_INT);
            $stmt->bindValue(':id', $existingNote['id'], PDO::PARAM_INT);
        } else {
            // Ajouter une nouvelle note
            $stmt = $this->_connexion->prepare("INSERT INTO note (id_utilisateur, id_article, note) VALUES (:id_user, :id_article, :note)");
            $stmt->bindValue(':id_user', $idUtilisateur, PDO::PARAM_INT);
            $stmt->bindValue(':id_article', $idArticle, PDO::PARAM_INT);
            $stmt->bindValue(':note', $note, PDO::PARAM_INT);
        }
        
        $stmt->execute();
    }

    // Récupérer la moyenne et le nombre de notes d'un article
    public function getStatsArticle(int $idArticle) {
        $this->getConnection();
        $stmt = $this->_connexion->prepare("SELECT AVG(note) as moyenne, COUNT(*) as nombre FROM note WHERE id_article = :id");
        $stmt->bindValue(':id', $idArticle, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return [
            'moyenne' => $result['moyenne'] ? round($result['moyenne'], 1) : 0,
            'nombre' => (int)$result['nombre']
        ];
    }

    // Récupérer la note d'un utilisateur pour un article
    public function getNoteUtilisateur(int $idUtilisateur, int $idArticle) {
        $this->getConnection();
        $stmt = $this->_connexion->prepare("SELECT note FROM note WHERE id_utilisateur = :id_user AND id_article = :id_article");
        $stmt->bindValue(':id_user', $idUtilisateur, PDO::PARAM_INT);
        $stmt->bindValue(':id_article', $idArticle, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? (int)$result['note'] : null;
    }
}