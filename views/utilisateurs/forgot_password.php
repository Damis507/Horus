<div class="content p-5" style="width: 40%">
    <h1 class="h1 text-center">Mot de passe oublié</h1>
    
    <?php if (isset($error)): ?>
        <p class="text-danger text-center"><?= $error ?></p>
    <?php endif; ?>
    
    <form method="POST" action="<?= BASE_DIR ?>/utilisateurs/forgotPassword" class="mt-4">
        <div class="form-group mb-4">
            <label for="email">Adresse email</label>
            <input type="email" class="form-control mt-2" id="email" name="email" placeholder="Entrez votre email" required>
        </div>
        <button type="submit" class="btn button2">Envoyer</button>
    </form>
    
    <p class="mt-3"><a href="<?= BASE_DIR ?>/utilisateurs/login">Retour à la connexion</a></p>
</div>