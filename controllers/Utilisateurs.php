<?php

class Utilisateurs extends Controller {
    public function index(){
        $this->forAdmin();
        $this->loadModel('Utilisateur');

        $users = $this->Utilisateur->getAll();
        $this->render('index', compact('users'));
    }

    public function login(){
    $this->loadModel('Utilisateur');

    if (isset($_SESSION['user'])){
        header('Location: '.BASE_DIR);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST'){
        $email = filter_var($_POST['inputEmail'] ?? '', FILTER_SANITIZE_EMAIL);
        $pwd = $_POST['inputPassword'] ?? '';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $error = "Format d'adresse e-mail invalide";
            $this->render('login', compact("error"));
            return;
        }

        if (empty($email) || empty($pwd)){
            $error = "Veuillez remplir tous les champs";
            $this->render('login', compact("error"));
            return;
        }

        $user = $this->Utilisateur->getConnect($email, $pwd);

        if ($user === null){
            $error = "Identifiants incorrects";
            $this->render('login', compact("error"));
        } else {
            session_regenerate_id(true);
            $_SESSION['user'] = $user;

            $redirect = BASE_DIR;
            if (isset($_SESSION['redirect_after_login'])){
                $redirect = $_SESSION['redirect_after_login'];
                unset($_SESSION['redirect_after_login']);
            }
            header('Location: ' . $redirect);
            exit;
        }

    } else {
        $this->render('login');
    }
}

    public function signup(){
        $this->loadModel("Utilisateur");

        if (isset($_POST['nomUser']) && isset($_POST['mailUser']) && isset($_POST['inputPassword'])) {
            
            if ($this->Utilisateur->ifEmailExist($_POST['mailUser']) == null){
                $nom = $_POST['nomUser'];
                $mail = $_POST['mailUser'];
                $pwd = $_POST['inputPassword'];

                $this->Utilisateur->createUser($nom, $mail, $pwd);
                header("location:". BASE_DIR . "/utilisateurs/login");
                exit;
            }else{
                $error = "Cette adresse mail est déjà enregistrée";
                $this->render('add_user', compact('error'));
            }
        } else {
            $error = "";
            $this->render('add_user', compact('error'));
        }
    }

    public function logout(){
        $_SESSION = array();
        
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        session_destroy();
        
        header('Location: '.BASE_DIR);
        exit;
    }

public function forgotPassword() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $this->loadModel('Utilisateur');
        $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Format d'email invalide";
            $this->render('forgot_password', compact('error'));
            return;
        }
        
        $token = $this->Utilisateur->createResetToken($email);
        
        if ($token) {
            $resetLink = BASE_DIR . "/utilisateurs/resetPassword?token=" . $token;
            $this->render('forgot_password_success', compact('resetLink'));
        } else {
            $message = "Si cette adresse existe, un lien de réinitialisation a été envoyé.";
            $this->render('forgot_password_success', compact('message'));
        }
    } else {
        $this->render('forgot_password');
    }
}

    public function resetPassword() {
    $this->loadModel('Utilisateur');
    
    $token = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['token'])) {
        $token = $_POST['token'];
    } elseif (isset($_GET['token'])) {
        $token = $_GET['token'];
    } else {
        $queryString = parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY);
        parse_str($queryString ?? '', $params);
        $token = $params['token'] ?? '';
    }
    
    $user = $this->Utilisateur->verifyResetToken($token);
    
    if (!$user) {
        $error = "Lien invalide ou expiré";
        $this->render('reset_password_error', compact('error'));
        return;
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        if (strlen($password) < 8) {
            $error = "Le mot de passe doit contenir au moins 8 caractères";
            $this->render('reset_password', compact('error', 'token'));
            return;
        }
        
        if ($password !== $confirmPassword) {
            $error = "Les mots de passe ne correspondent pas";
            $this->render('reset_password', compact('error', 'token'));
            return;
        }
        
        $this->Utilisateur->resetPassword($token, $password);
        $success = "Mot de passe modifié avec succès !";
        $this->render('login', compact('success'));
    } else {
        $this->render('reset_password', compact('token'));
    }
}
}