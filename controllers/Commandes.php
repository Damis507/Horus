<?php

class Commandes extends Controller {

    public function index() {
        $this->forConnected();
        $this->loadModel('Commande');
        
        $commandes = $this->Commande->getCommandesUtilisateur($_SESSION['user']['id']);
        
        $this->render('index', compact('commandes'));
    }

    public function details(int $id) {
        $this->forConnected();
        $this->loadModel('Commande');
        $this->loadModel('Note');
        
        $commande = $this->Commande->getCommandeById($id);
        
        if (!$commande || $commande['id_utilisateur'] != $_SESSION['user']['id']) {
            header('Location: ' . BASE_DIR . '/commandes');
            exit;
        }
        
        $details = $this->Commande->getDetailsCommande($id);
        
        foreach ($details as &$detail) {
            $detail['note_utilisateur'] = $this->Note->getNoteUtilisateur($_SESSION['user']['id'], $detail['id_article']);
        }
        
        $this->render('details', compact('commande', 'details'));
    }

    
    public function noter(int $idArticle, int $note) {
        $this->forConnected();
        $this->loadModel('Note');
        $this->loadModel('Commande');
        
        
        if (!$this->Commande->aAcheteArticle($_SESSION['user']['id'], $idArticle)) {
            $_SESSION['error'] = "Vous devez acheter ce produit pour le noter.";
            header('Location: ' . BASE_DIR . '/commandes');
            exit;
        }
        
        
        if ($note < 1 || $note > 5) {
            $_SESSION['error'] = "Note invalide.";
            header('Location: ' . BASE_DIR . '/commandes');
            exit;
        }
        
        $this->Note->noterArticle($_SESSION['user']['id'], $idArticle, $note);
        
        $_SESSION['success'] = "Merci pour votre note !";
        header('Location: ' . $_SERVER['HTTP_REFERER'] ?? BASE_DIR . '/commandes');
        exit;
    }

    public function admin() {
        $this->forAdmin();
        $this->loadModel('Commande');
        
        $commandes = $this->Commande->getAllCommandes();
        
        $this->render('admin', compact('commandes'));
    }

    public function admin_details(int $id) {
        $this->forAdmin();
        $this->loadModel('Commande');
        
        $commande = $this->Commande->getCommandeById($id);
        $details = $this->Commande->getDetailsCommande($id);
        
        $this->render('admin_details', compact('commande', 'details'));
    }
}