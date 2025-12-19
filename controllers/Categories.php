<?php

class Categories extends Controller{
    /**
     * Cette méthode affiche la liste des categories
     *
     * @return void
     */
    public function index(){
        $this->loadModel('Categorie');

        $categories = $this->Categorie->getAll();

        $this->render('index', compact('categories'));
    }

    /**
     * Méthode permettant d'afficher la page d'une categorie
     *
     * @param int $id
     * @return void
     */
    public function boutique(int $id){
        $this->loadModel('Categorie');
        $this->loadModel('Article');
        
        $articles = $this->Categorie->getArticleFromCategorie($id);
        $categories = $this->Categorie->getAll();
        $categorieActif = $id;

        ob_start();
        require_once(ROOT.'views/articles/index.php');
        $content = ob_get_clean();
        require_once(ROOT.'views/layout/default.php');
    }
}