<?php

class Utilisateur extends Model{
    public function __construct()
    {
        $this->table = "utilisateur";
        $this->getConnection();
    }

    public function getConnect(string $email, string $pwd){
        $this->getConnection();
        
        // On récupère l'utilisateur par email uniquement
        $stmt = $this->_connexion->prepare("SELECT * FROM ". $this->table ." WHERE email = :email");
        $stmt->bindValue(":email", $email, PDO::PARAM_STR);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // On vérifie le mot de passe avec password_verify()
        if ($user && password_verify($pwd, $user['password'])){
            return $user;
        }
        
        return null;
    }

    public function createUser(string $name, string $email, string $pwd){
        $this->getConnection();
        
        // On hash le mot de passe avant de l'enregistrer
        $hashedPwd = password_hash($pwd, PASSWORD_DEFAULT);
        
        $stmt = $this->_connexion->prepare("INSERT INTO ". $this->table ." (name, email, password, power) VALUES (:name, :email, :pwd, 'user')");
        $stmt->bindValue(":email", $email, PDO::PARAM_STR);
        $stmt->bindValue(":name", $name, PDO::PARAM_STR);
        $stmt->bindValue(":pwd", $hashedPwd, PDO::PARAM_STR);
        $stmt->execute();
    }

    public function ifEmailExist(string $email){
        $this->getConnection();
        $stmt = $this->_connexion->prepare("SELECT email FROM ". $this->table ." WHERE email = :email");
        $stmt->bindValue(":email", $email, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

   // Générer un token de réinitialisation
    public function createResetToken($email) {
    $this->getConnection();
    
    // Récupérer l'utilisateur complet (avec son id)
    $stmt = $this->_connexion->prepare("SELECT * FROM " . $this->table . " WHERE email = :email");
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user === null || $user === false) {
        return null;
    }
    
    // Générer un token sécurisé
    $token = bin2hex(random_bytes(32));
    
    // Utiliser DATE_ADD de MySQL pour éviter les problèmes de fuseau horaire
    $sql = "UPDATE " . $this->table . " SET reset_token = :token, reset_token_expire = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE id = :id";
    $stmt = $this->_connexion->prepare($sql);
    $stmt->bindValue(':token', $token, PDO::PARAM_STR);
    $stmt->bindValue(':id', $user['id'], PDO::PARAM_INT);
    $stmt->execute();
    
    return $token;
}

    // Vérifier si un token est valide
    public function verifyResetToken($token) {
    $this->getConnection();
    
    
    // Vérifions d'abord si le token existe (sans la condition de date)
    $sql1 = "SELECT reset_token, reset_token_expire FROM " . $this->table . " WHERE reset_token = :token";
    $stmt1 = $this->_connexion->prepare($sql1);
    $stmt1->bindValue(':token', $token, PDO::PARAM_STR);
    $stmt1->execute();
    
    $sql = "SELECT * FROM " . $this->table . " WHERE reset_token = :token AND reset_token_expire > NOW()";
    $stmt = $this->_connexion->prepare($sql);
    $stmt->bindValue(':token', $token, PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

    // Réinitialiser le mot de passe
    public function resetPassword($token, $newPassword) {
        $this->getConnection();
        
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $sql = "UPDATE " . $this->table . " SET password = :password, reset_token = NULL, reset_token_expire = NULL WHERE reset_token = :token";
        $stmt = $this->_connexion->prepare($sql);
        $stmt->bindValue(':password', $hashedPassword, PDO::PARAM_STR);
        $stmt->bindValue(':token', $token, PDO::PARAM_STR);
        return $stmt->execute();
    }
}