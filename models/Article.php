<?php
class Article extends Model{

    public function __construct()
    {
        $this->table = "article";
        $this->getConnection();
    }

    /**
     * Retourne un article en fonction de son slug
     *
     * @param string $slug
     * @return Article
     */
    public function findBySlug(string $slug){
        $this->getConnection();
        $stmt = $this->_connexion->prepare("SELECT * FROM " . $this->table ." WHERE slug = :slug");
        $stmt->bindValue(':slug', $slug, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getArticleWithCategorie(){
        $this->getConnection();

        $stmt = $this->_connexion->prepare("SELECT a.id, a.slug, a.nom, a.content, a.description, a.images, a.prix, c.nom as categorie, c.id as idCat FROM ". $this->table ." as a INNER JOIN categorie as c ON a.idCategorie = c.id");
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getThreeArticles(){
        $this->getConnection();
        $stmt = $this->_connexion->prepare("SELECT * FROM ". $this->table ." LIMIT 3");
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getArticlesByCategoryId(int $categoryId) {
        $this->getConnection();
        $stmt = $this->_connexion->prepare("SELECT a.id, a.slug, a.nom, a.content, a.description, a.images, a.prix, c.nom as categorie, c.id as idCat FROM ". $this->table ." as a INNER JOIN categorie as c ON a.idCategorie = c.id WHERE c.id = :categoryId");
        $stmt->bindValue(':categoryId', $categoryId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addNewArticle(string $nom, string $content, string $description, string $image, string $video, int $prix, int $idCategorie, string $type){
        $this->getConnection();
        $stmt = $this->_connexion->prepare("INSERT INTO ". $this->table ." (slug, nom, content, description, images, video, prix, idCategorie, type) VALUES (:slug, :nom, :content, :description, :images, :video, :prix, :idCategorie, :type)");
        $stmt->bindValue(':slug', $this->slugify($nom), PDO::PARAM_STR);
        $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
        $stmt->bindValue(':content', $content, PDO::PARAM_STR);
        $stmt->bindValue(':description', $description, PDO::PARAM_STR);
        $stmt->bindValue(':images', $image, PDO::PARAM_STR);
        $stmt->bindValue(':video', $video, PDO::PARAM_STR);
        $stmt->bindValue(':prix', $prix, PDO::PARAM_INT);
        $stmt->bindValue(':idCategorie', $idCategorie, PDO::PARAM_INT);
        $stmt->bindValue(':type', $type, PDO::PARAM_STR);
        $stmt->execute();
    }

    public function updateArticle(int $id, string $nom, string $content, string $description, string $image, string $video, int $prix, int $idCategorie, string $type){
            $this->getConnection();
            $stmt = $this->_connexion->prepare("UPDATE ". $this->table ." SET slug = :slug, nom = :nom, content = :content, description = :description, images = :images, video = :video, prix = :prix, idCategorie = :idCategorie, type = :type WHERE id = :id");
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->bindValue(':slug', $this->slugify($nom), PDO::PARAM_STR);
            $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
            $stmt->bindValue(':content', $content, PDO::PARAM_STR);
            $stmt->bindValue(':description', $description, PDO::PARAM_STR);
            $stmt->bindValue(':images', $image, PDO::PARAM_STR);
            $stmt->bindValue(':video', $video, PDO::PARAM_STR);
            $stmt->bindValue(':prix', $prix, PDO::PARAM_INT);
            $stmt->bindValue(':idCategorie', $idCategorie, PDO::PARAM_INT);
            $stmt->bindValue(':type', $type, PDO::PARAM_STR);
            $stmt->execute();
        }

    public function deleteArticle(int $id) {
        $this->getConnection();
        $stmt = $this->_connexion->prepare("DELETE FROM ". $this->table ." WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        try {
            $deleteSuccess = $stmt->execute();
            if($stmt->rowCount() == 1) {
                return true;
            } else {
                return false;
            }
        } catch (PDOException $e) {
            return false;
        }
    }

    public function getByType(string $type){
        $this->getConnection();
        $stmt = $this->_connexion->prepare("SELECT a.*, c.nom as categorie, c.id as idCat FROM " . $this->table . " a LEFT JOIN categorie c ON a.idCategorie = c.id WHERE a.type LIKE :type");
        $stmt->bindValue(":type", '%' . $type . '%', PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByCategorieAndType(int $idCategorie, string $type){
        $this->getConnection();
        $stmt = $this->_connexion->prepare("SELECT a.*, c.nom as categorie, c.id as idCat FROM " . $this->table . " a LEFT JOIN categorie c ON a.idCategorie = c.id WHERE a.idCategorie = :idCategorie AND a.type LIKE :type");
        $stmt->bindValue(":idCategorie", $idCategorie, PDO::PARAM_INT);
        $stmt->bindValue(":type", '%' . $type . '%', PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function rechercher(string $query){
        $this->getConnection();
        $stmt = $this->_connexion->prepare("SELECT a.*, c.nom as categorie, c.id as idCat FROM " . $this->table . " a LEFT JOIN categorie c ON a.idCategorie = c.id WHERE a.nom LIKE :query OR a.content LIKE :query OR a.description LIKE :query");
        $stmt->bindValue(':query', '%' . $query . '%', PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllWithCategorie(){
        $this->getConnection();
        $stmt = $this->_connexion->prepare("SELECT a.*, c.nom as categorie, c.id as idCat FROM " . $this->table . " a LEFT JOIN categorie c ON a.idCategorie = c.id");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}