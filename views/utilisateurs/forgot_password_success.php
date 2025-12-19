<div class="content p-5" style="width: 40%">
    <h1 class="h1 text-center">Réinitialisation</h1>
    
    <?php if (isset($resetLink)): ?>
        <div class="alert alert-info mt-4">
            <p><strong>Mode démo :</strong> En production, ce lien serait envoyé par email.</p>
            <p>Cliquez ici pour réinitialiser votre mot de passe :</p>
            <a href="<?= $resetLink ?>"><?= $resetLink ?></a>
        </div>
    <?php else: ?>
        <p class="text-center mt-4"><?= $message ?></p>
    <?php endif; ?>
    
    <p class="mt-3"><a href="<?= BASE_DIR ?>/utilisateurs/login">Retour à la connexion</a></p>
</div>