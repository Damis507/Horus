<?php

class Wishlists extends Controller {

    public function index() {
        $this->forConnected();
        $this->loadModel('Wishlist');
        
        $articles = $this->Wishlist->getWishlistUtilisateur($_SESSION['user']['id']);
        
        $this->render('index', compact('articles'));
    }

    public function ajouter(int $idArticle) {
        $this->forConnected();
        $this->loadModel('Wishlist');
        
        $result = $this->Wishlist->ajouter($_SESSION['user']['id'], $idArticle);
        
        if ($result) {
            $_SESSION['success'] = "Article ajouté à votre wishlist !";
        } else {
            $_SESSION['error'] = "Cet article est déjà dans votre wishlist.";
        }
        
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? BASE_DIR . '/articles'));
        exit;
    }

    public function supprimer(int $idArticle) {
        $this->forConnected();
        $this->loadModel('Wishlist');
        
        $this->Wishlist->supprimer($_SESSION['user']['id'], $idArticle);
        
        $_SESSION['success'] = "Article retiré de votre wishlist.";
        
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? BASE_DIR . '/wishlists'));
        exit;
    }

    public function toggle(int $idArticle) {
        if (!isset($_SESSION['user'])) {
            echo json_encode(['success' => false, 'message' => 'Non connecté']);
            exit;
        }
        
        $this->loadModel('Wishlist');
        
        if ($this->Wishlist->estDansWishlist($_SESSION['user']['id'], $idArticle)) {
            $this->Wishlist->supprimer($_SESSION['user']['id'], $idArticle);
            echo json_encode(['success' => true, 'action' => 'removed', 'message' => 'Retiré de la wishlist']);
        } else {
            $this->Wishlist->ajouter($_SESSION['user']['id'], $idArticle);
            echo json_encode(['success' => true, 'action' => 'added', 'message' => 'Ajouté à la wishlist']);
        }
        exit;
    }
}