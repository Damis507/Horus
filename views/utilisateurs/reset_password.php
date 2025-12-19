<form method="POST" action="<?= BASE_DIR ?>/utilisateurs/resetPassword" class="mt-4">
    <input type="hidden" name="token" value="<?= $token ?>">
    
    <div class="form-group mb-4">
        <label for="password">Nouveau mot de passe</label>
        <div class="input-group">
            <input type="password" class="form-control mt-2" id="password" name="password" minlength="8" required>
            <div class="input-group-append">
                <div class="input-group-text">
                    <a class="password-toggle" data-toggle="password-toggle"><i class="far fa-eye"></i></a>
                </div>
            </div>
        </div>
        <small class="text-muted">Minimum 8 caractères, 1 majuscule et 1 chiffre</small>
    </div>
    <div class="form-group mb-4">
        <label for="confirm_password">Confirmer le mot de passe</label>
        <div class="input-group">
            <input type="password" class="form-control mt-2" id="confirm_password" name="confirm_password" minlength="8" required>
            <div class="input-group-append">
                <div class="input-group-text">
                    <a class="password-toggle-confirm" data-toggle="password-toggle"><i class="far fa-eye"></i></a>
                </div>
            </div>
        </div>
    </div>
    <button type="submit" class="btn button2">Changer le mot de passe</button>
</form>

<script>
    document.querySelector('.password-toggle').addEventListener('click', function(e) {
        e.preventDefault();
        var input = document.getElementById('password');
        if (input.type === 'password') {
            input.type = 'text';
        } else {
            input.type = 'password';
        }
    });

    document.querySelector('.password-toggle-confirm').addEventListener('click', function(e) {
        e.preventDefault();
        var input = document.getElementById('confirm_password');
        if (input.type === 'password') {
            input.type = 'text';
        } else {
            input.type = 'password';
        }
    });
</script>