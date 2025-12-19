<?php
class Commande extends Model {

    public function __construct() {
        $this->table = "commande";
        $this->getConnection();
    }

    // Générer un numéro de commande unique
    private function genererNumeroCommande() {
        return 'HOR-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
    }

    // Créer une commande
    public function creerCommande(int $idUtilisateur, float $totalHt, float $totalTtc) {
        $this->getConnection();
        $numeroCommande = $this->genererNumeroCommande();
        
        $stmt = $this->_connexion->prepare("INSERT INTO commande (numero_commande, id_utilisateur, total_ht, total_ttc) VALUES (:numero, :id_user, :total_ht, :total_ttc)");
        $stmt->bindValue(':numero', $numeroCommande, PDO::PARAM_STR);
        $stmt->bindValue(':id_user', $idUtilisateur, PDO::PARAM_INT);
        $stmt->bindValue(':total_ht', $totalHt);
        $stmt->bindValue(':total_ttc', $totalTtc);
        $stmt->execute();
        
        return [
            'id' => $this->_connexion->lastInsertId(),
            'numero' => $numeroCommande
        ];
    }

    // Ajouter un article à une commande
    public function ajouterDetail(int $idCommande, int $idArticle, int $quantite, float $prixUnitaire) {
        $this->getConnection();
        $stmt = $this->_connexion->prepare("INSERT INTO commande_detail (id_commande, id_article, quantite, prix_unitaire) VALUES (:id_commande, :id_article, :quantite, :prix)");
        $stmt->bindValue(':id_commande', $idCommande, PDO::PARAM_INT);
        $stmt->bindValue(':id_article', $idArticle, PDO::PARAM_INT);
        $stmt->bindValue(':quantite', $quantite, PDO::PARAM_INT);
        $stmt->bindValue(':prix', $prixUnitaire);
        $stmt->execute();
    }

    // Récupérer les commandes d'un utilisateur
    public function getCommandesUtilisateur(int $idUtilisateur) {
        $this->getConnection();
        $stmt = $this->_connexion->prepare("SELECT * FROM commande WHERE id_utilisateur = :id ORDER BY date_commande DESC");
        $stmt->bindValue(':id', $idUtilisateur, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer les détails d'une commande
    public function getDetailsCommande(int $idCommande) {
        $this->getConnection();
        $stmt = $this->_connexion->prepare("SELECT cd.*, a.nom, a.images, a.slug FROM commande_detail cd INNER JOIN article a ON cd.id_article = a.id WHERE cd.id_commande = :id");
        $stmt->bindValue(':id', $idCommande, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer toutes les commandes (admin)
    public function getAllCommandes() {
        $this->getConnection();
        $stmt = $this->_connexion->prepare("SELECT c.*, u.name as nom_utilisateur, u.email FROM commande c INNER JOIN utilisateur u ON c.id_utilisateur = u.id ORDER BY c.date_commande DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Vérifier si un utilisateur a acheté un article
    public function aAcheteArticle(int $idUtilisateur, int $idArticle) {
        $this->getConnection();
        $stmt = $this->_connexion->prepare("SELECT COUNT(*) as count FROM commande c INNER JOIN commande_detail cd ON c.id = cd.id_commande WHERE c.id_utilisateur = :id_user AND cd.id_article = :id_article");
        $stmt->bindValue(':id_user', $idUtilisateur, PDO::PARAM_INT);
        $stmt->bindValue(':id_article', $idArticle, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }

        // Récupérer une commande par son ID
    public function getCommandeById(int $id) {
        $this->getConnection();
        $stmt = $this->_connexion->prepare("SELECT c.*, u.name as nom_utilisateur, u.email FROM commande c INNER JOIN utilisateur u ON c.id_utilisateur = u.id WHERE c.id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}