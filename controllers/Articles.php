<?php

class Articles extends Controller{
    /**
     * Méthode permettant d'afficher la liste des articles
     *
     * @return void
     */
    public function index(){
        $this->loadModel('Article');
        $this->loadModel('Categorie');

        $articles = $this->Article->getArticleWithCategorie();
        $categories = $this->Categorie->getAll();

        $this->render('index', compact('articles', 'categories'));
    }

    /**
     * Méthode permettant d'afficher la page d'ajout d'un article
     *
     * @return void
     */
    public function add_article(){
        $this->forAdmin();
        $this->loadModel('Article');
        $this->loadModel('Categorie');

        if (isset($_POST['nomArticle'])) {
            $nom = $_POST['nomArticle'];
            $content = $_POST['contentArticle'];
            $description = $_POST['descArticle'];
            $prix = (int)$_POST['prixArticle'];
            $idCategorie = (int)$_POST['idCategorie'];
            
            // Gestion des types (checkbox)
            $type = '';
            if (isset($_POST['typeArticle'])) {
                $type = implode(',', $_POST['typeArticle']);
            }

            // Extensions et tailles autorisées
            $allowedImageTypes = ['image/jpeg', 'image/png', 'image/webp'];
            $allowedVideoTypes = ['video/mp4'];
            $maxImageSize = 25 * 1024 * 1024; // 25 Mo
            $maxVideoSize = 100 * 1024 * 1024; // 100 Mo

            // Upload image
            $image = '';
            if (isset($_FILES['imageArticle']) && $_FILES['imageArticle']['error'] === 0) {
                // Vérifier le type
                if (!in_array($_FILES['imageArticle']['type'], $allowedImageTypes)) {
                    $error = "Format d'image non accepté. Utilisez JPG, PNG ou WEBP.";
                    $categories = $this->Categorie->getAll();
                    $this->render('add_article', compact('categories', 'error'));
                    return;
                }
                
                // Vérifier la taille
                if ($_FILES['imageArticle']['size'] > $maxImageSize) {
                    $error = "L'image est trop volumineuse. Taille maximum : 25 Mo.";
                    $categories = $this->Categorie->getAll();
                    $this->render('add_article', compact('categories', 'error'));
                    return;
                }

                $uploadDir = ROOT . 'staticfiles/medias/articles/';
                
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $imageName = uniqid() . '_' . basename($_FILES['imageArticle']['name']);
                $imagePath = $uploadDir . $imageName;
                
                if (move_uploaded_file($_FILES['imageArticle']['tmp_name'], $imagePath)) {
                    $image = 'staticfiles/medias/articles/' . $imageName;
                } else {
                    $error = "Erreur lors de l'upload de l'image.";
                    $categories = $this->Categorie->getAll();
                    $this->render('add_article', compact('categories', 'error'));
                    return;
                }
            }

            // Upload vidéo (optionnel)
            $video = '';
            if (isset($_FILES['videoArticle']) && $_FILES['videoArticle']['error'] === 0) {
                // Vérifier le type
                if (!in_array($_FILES['videoArticle']['type'], $allowedVideoTypes)) {
                    $error = "Format de vidéo non accepté. Utilisez MP4 uniquement.";
                    $categories = $this->Categorie->getAll();
                    $this->render('add_article', compact('categories', 'error'));
                    return;
                }
                
                // Vérifier la taille
                if ($_FILES['videoArticle']['size'] > $maxVideoSize) {
                    $error = "La vidéo est trop volumineuse. Taille maximum : 100 Mo.";
                    $categories = $this->Categorie->getAll();
                    $this->render('add_article', compact('categories', 'error'));
                    return;
                }

                $uploadDir = ROOT . 'staticfiles/medias/videos/';
                
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $videoName = uniqid() . '_' . basename($_FILES['videoArticle']['name']);
                $videoPath = $uploadDir . $videoName;
                
                if (move_uploaded_file($_FILES['videoArticle']['tmp_name'], $videoPath)) {
                    $video = 'staticfiles/medias/videos/' . $videoName;
                } else {
                    $error = "Erreur lors de l'upload de la vidéo.";
                    $categories = $this->Categorie->getAll();
                    $this->render('add_article', compact('categories', 'error'));
                    return;
                }
            } elseif (isset($_FILES['videoArticle']) && $_FILES['videoArticle']['error'] === 1) {
                $error = "La vidéo est trop volumineuse. Taille maximum : 100 Mo.";
                $categories = $this->Categorie->getAll();
                $this->render('add_article', compact('categories', 'error'));
                return;
            }

            // Ajouter l'article
            try {
                $this->Article->addNewArticle($nom, $content, $description, $image, $video, $prix, $idCategorie, $type);
                $_SESSION['success'] = "L'article a été ajouté avec succès !";
                header('Location: ' . BASE_DIR . '/articles/add_article');
                exit;
            } catch (Exception $e) {
                $error = "Erreur lors de l'ajout de l'article.";
                $categories = $this->Categorie->getAll();
                $this->render('add_article', compact('categories', 'error'));
                return;
            }
            
        } else {
            $categories = $this->Categorie->getAll();
            $success = $_SESSION['success'] ?? null;
            unset($_SESSION['success']);
            $this->render('add_article', compact('categories', 'success'));
        }
    }

    /**
     * Méthode permettant d'afficher un article pour le modifier à partir de son slug
     *
     * @param string $slug
     * @return void
     */
    public function modifier_article($slug){
        $this->forAdmin();
        $this->loadModel("Article");
        $this->loadModel("Categorie");

        $categories = $this->Categorie->getAll();
        $article = $this->Article->findBySlug($slug);

        if (isset($_POST['nomArticle'])) {
            $nom = $_POST['nomArticle'];
            $content = $_POST['contentArticle'];
            $description = $_POST['descArticle'];
            $prix = (int)$_POST['prixArticle'];
            $idCategorie = (int)$_POST['idCategorie'];
            
            // Gestion des types
            $type = '';
            if (isset($_POST['typeArticle'])) {
                $type = implode(',', $_POST['typeArticle']);
            }

            // Extensions et tailles autorisées
            $allowedImageTypes = ['image/jpeg', 'image/png', 'image/webp'];
            $allowedVideoTypes = ['video/mp4'];
            $maxImageSize = 25 * 1024 * 1024;
            $maxVideoSize = 100 * 1024 * 1024;

            // Gestion de l'image
            $image = $_POST['currentImage'];
            if (isset($_FILES['imageArticle']) && $_FILES['imageArticle']['error'] === 0) {
                if (!in_array($_FILES['imageArticle']['type'], $allowedImageTypes)) {
                    $error = "Format d'image non accepté. Utilisez JPG, PNG ou WEBP.";
                    $this->render('update_article', compact('categories', 'article', 'error'));
                    return;
                }
                
                if ($_FILES['imageArticle']['size'] > $maxImageSize) {
                    $error = "L'image est trop volumineuse. Taille maximum : 25 Mo.";
                    $this->render('update_article', compact('categories', 'article', 'error'));
                    return;
                }

                $uploadDir = ROOT . 'staticfiles/medias/articles/';
                $imageName = uniqid() . '_' . basename($_FILES['imageArticle']['name']);
                $imagePath = $uploadDir . $imageName;
                
                if (move_uploaded_file($_FILES['imageArticle']['tmp_name'], $imagePath)) {
                    $image = 'staticfiles/medias/articles/' . $imageName;
                }
            }

            // Gestion de la vidéo
            $video = $_POST['currentVideo'] ?? '';
            
            // Supprimer la vidéo si demandé
            if (isset($_POST['deleteVideo']) && $_POST['deleteVideo'] == '1') {
                $video = '';
            } elseif (isset($_FILES['videoArticle']) && $_FILES['videoArticle']['error'] === 0) {
                if (!in_array($_FILES['videoArticle']['type'], $allowedVideoTypes)) {
                    $error = "Format de vidéo non accepté. Utilisez MP4 uniquement.";
                    $this->render('update_article', compact('categories', 'article', 'error'));
                    return;
                }
                
                if ($_FILES['videoArticle']['size'] > $maxVideoSize) {
                    $error = "La vidéo est trop volumineuse. Taille maximum : 100 Mo.";
                    $this->render('update_article', compact('categories', 'article', 'error'));
                    return;
                }

                $uploadDir = ROOT . 'staticfiles/medias/videos/';
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $videoName = uniqid() . '_' . basename($_FILES['videoArticle']['name']);
                $videoPath = $uploadDir . $videoName;
                
                if (move_uploaded_file($_FILES['videoArticle']['tmp_name'], $videoPath)) {
                    $video = 'staticfiles/medias/videos/' . $videoName;
                }
            } elseif (isset($_FILES['videoArticle']) && $_FILES['videoArticle']['error'] === 1) {
                $error = "La vidéo est trop volumineuse. Taille maximum : 100 Mo.";
                $this->render('update_article', compact('categories', 'article', 'error'));
                return;
            }

            $this->Article->updateArticle($article["id"], $nom, $content, $description, $image, $video, $prix, $idCategorie, $type);
            
            $_SESSION['success'] = "L'article a été modifié avec succès !";
            header("Location: " . BASE_DIR . "/articles/back_office");
            exit;
        } else {
            $this->render('update_article', compact('categories', 'article'));
        }
    }

    /**
     * Méthode permettant d'afficher la page de back office
     *
     * @return void
     */
    public function back_office(){
        $this->forAdmin();
        $this->loadModel("Article");

        $articles = $this->Article->getArticleWithCategorie();

        $this->render('back_office', compact('articles'));
    }

    /**
     * Méthode permettant de supprimer un article
     *
     * @param int $id
     * @return void
     */
    public function delete(int $id){
        $this->forAdmin();
        $this->loadModel("Article");

        $deleteSuccess = $this->Article->deleteArticle($id);
        if ($deleteSuccess) {
            $_SESSION['success'] = "L'article a été supprimé avec succès.";
        } else {
            $_SESSION['error'] = "Une erreur s'est produite lors de la suppression de l'article.";
        }

        header("location:". BASE_DIR ."/articles/back_office");
    }

    public function filtre($type = null){
        $this->loadModel('Article');
        $this->loadModel('Categorie');

        if ($type) {
            $articles = $this->Article->getByType($type);
        } else {
            $articles = $this->Article->getAll();
        }

        $categories = $this->Categorie->getAll();
        $typeActif = $type;

        $this->render('index', compact('articles', 'categories', 'typeActif'));
    }

    public function ajaxFiltre(){
        $this->loadModel('Article');
        $this->loadModel('Categorie');

        $categorie = $_POST['categorie'] ?? '';
        $type = $_POST['type'] ?? '';

        if ($categorie && $type) {
            $articles = $this->Article->getByCategorieAndType($categorie, $type);
        } elseif ($categorie) {
            $articles = $this->Article->getArticlesByCategoryId($categorie);
        } elseif ($type) {
            $articles = $this->Article->getByType($type);
        } else {
            $articles = $this->Article->getArticleWithCategorie();
        }

        require_once(ROOT.'views/articles/ajax_liste.php');
        exit;
    }

    public function details(string $slug){
        $this->loadModel('Article');
        $this->loadModel('Note');
        $this->loadModel('Commande');
        $this->loadModel('Wishlist');
        
        $article = $this->Article->findBySlug($slug);
        $statsNote = $this->Note->getStatsArticle($article['id']);
        
        // Vérifier si l'utilisateur peut noter
        $peutNoter = false;
        $noteUtilisateur = null;
        $dansWishlist = false;
        
        if (isset($_SESSION['user'])) {
            $peutNoter = $this->Commande->aAcheteArticle($_SESSION['user']['id'], $article['id']);
            $noteUtilisateur = $this->Note->getNoteUtilisateur($_SESSION['user']['id'], $article['id']);
            $dansWishlist = $this->Wishlist->estDansWishlist($_SESSION['user']['id'], $article['id']);
        }
        
        $this->render('details', compact('article', 'statsNote', 'peutNoter', 'noteUtilisateur', 'dansWishlist'));
    }

// Nouvelle méthode pour noter un article
    public function noter(int $idArticle, int $note){
            $this->loadModel('Note');
            $this->loadModel('Commande');
            $this->loadModel('Article');
            
            if (!isset($_SESSION['user'])) {
                header('Location: ' . BASE_DIR . '/utilisateurs/login');
                exit;
            }
            
            // Vérifier que l'utilisateur a acheté l'article
            if (!$this->Commande->aAcheteArticle($_SESSION['user']['id'], $idArticle)) {
                $_SESSION['error'] = "Vous devez acheter ce produit pour le noter.";
                header('Location: ' . BASE_DIR . '/articles');
                exit;
            }
            
            // Vérifier que la note est entre 1 et 5
            if ($note < 1 || $note > 5) {
                $_SESSION['error'] = "Note invalide.";
                header('Location: ' . BASE_DIR . '/articles');
                exit;
            }
            
            $this->Note->noterArticle($_SESSION['user']['id'], $idArticle, $note);
            
            $article = $this->Article->getOne($idArticle);
            header('Location: ' . BASE_DIR . '/articles/details/' . $article['slug']);
            exit;
        }

        public function recherche(){
        $this->loadModel('Article');
        $this->loadModel('Categorie');
        
        $q = $_GET['q'] ?? '';
        $q = htmlspecialchars(trim($q));
        
        if (!empty($q)) {
            $articles = $this->Article->rechercher($q);
        } else {
            $articles = [];
        }
        
        $categories = $this->Categorie->getAll();
        
        $this->render('recherche', compact('articles', 'categories', 'q'));
    }
}