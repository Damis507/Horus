<?php

class Paniers extends Controller {

    public function index(){
        if (!empty($_SESSION['cart'])){
            $this->loadModel('Panier');
            $panier = $this->Panier->getCartArticles();
            $this->render('index', compact("panier"));
        } else {
            $this->render('index');
        }
    }

    public function checkout(){
        $this->forConnected();
        $this->loadModel('Panier');

        if (empty($_SESSION['cart'])) {
            header('Location: ' . BASE_DIR . '/paniers');
            exit;
        }

        $check = $this->Panier->getCartArticles();
        
        // Calculer les totaux
        $totalHt = 0;
        foreach ($check as $article) {
            $totalHt += $article['prix'] * $_SESSION['cart'][$article['id']]['quantite'];
        }
        $totalTtc = $totalHt * 1.2;

        $this->render('checkout', compact("check", "totalHt", "totalTtc"));
    }

    public function valider(){
        $this->forConnected();
        $this->loadModel('Panier');
        $this->loadModel('Commande');

        if (empty($_SESSION['cart'])) {
            header('Location: ' . BASE_DIR . '/paniers');
            exit;
        }

        $articles = $this->Panier->getCartArticles();
        
        $totalHt = 0;
        foreach ($articles as $article) {
            $totalHt += $article['prix'] * $_SESSION['cart'][$article['id']]['quantite'];
        }
        $totalTtc = $totalHt * 1.2;

        $commande = $this->Commande->creerCommande($_SESSION['user']['id'], $totalHt, $totalTtc);

        foreach ($articles as $article) {
            $this->Commande->ajouterDetail(
                $commande['id'],
                $article['id'],
                $_SESSION['cart'][$article['id']]['quantite'],
                $article['prix']
            );
        }

        $_SESSION['cart'] = array();

        $_SESSION['success'] = "Votre commande " . $commande['numero'] . " a été validée avec succès !";
        header('Location: ' . BASE_DIR . '/paniers/confirmation/' . $commande['id']);
        exit;
    }

    public function confirmation(int $idCommande){
        $this->forConnected();
        $this->loadModel('Commande');

        $commande = $this->Commande->getCommandeById($idCommande);
        
        if (!$commande || $commande['id_utilisateur'] != $_SESSION['user']['id']) {
            header('Location: ' . BASE_DIR . '/commandes');
            exit;
        }

        $details = $this->Commande->getDetailsCommande($idCommande);

        $this->render('confirmation', compact("commande", "details"));
    }

    public function delete(int $id){
        $this->render('delete', compact("id"));
    }
}