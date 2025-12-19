<div class="content p-5">
    <h1 class="h1 text-center">Ajouter un article</h1>

    <?php if (isset($success)): ?>
        <div class="alert alert-success text-center"><?= $success ?></div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger text-center"><?= $error ?></div>
    <?php endif; ?>

    <form class="form mt-4" method="POST" action="<?= BASE_DIR ?>articles/add_article" enctype="multipart/form-data">
        <div class="form-group mb-4">
            <label for="inputNom" class="text-right">Nom de l'article</label>
            <input required maxlength="250" type="text" class="form-control mt-2" id="inputNom" name="nomArticle" placeholder="Entrez le nom de l'article">
        </div>
        <div class="form-group mb-4">
            <label for="inputContent" class="text-right">Courte description de l'article</label>
            <input required maxlength="500" type="text" class="form-control" id="inputContent" name="contentArticle" placeholder="Entrez une courte description de l'article">
        </div>
        <div class="form-group mb-4">
            <label for="inputDescription" class="text-right">Description de l'article</label>
            <textarea required maxlength="500" class="form-control" id="inputDescription" name="descArticle" rows="3" placeholder="Entrez la description de l'article"></textarea>
        </div>
        <div class="form-group mb-4">
            <label for="inputImage" class="text-right">Image de l'article</label>
            <input required type="file" class="form-control" id="inputImage" name="imageArticle" accept=".jpg,.jpeg,.png,.webp">
            <small class="text-muted">Formats acceptés : JPG, PNG, WEBP. Taille max : 25 Mo</small>
        </div>
        <div class="form-group mb-4">
            <label for="inputVideo" class="text-right">Vidéo de l'article (optionnel)</label>
            <input type="file" class="form-control" id="inputVideo" name="videoArticle" accept=".mp4">
            <small class="text-muted">Format accepté : MP4. Taille max : 100 Mo</small>
        </div>
        <div class="form-group mb-4">
            <label for="inputPrix" class="text-right">Prix de l'article</label>
            <input required maxlength="11" type="number" class="form-control" id="inputPrix" name="prixArticle" placeholder="Entrez le prix de l'article">
        </div>
        <div class="form-group mb-4">
            <label for="inputCategorie" class="text-right">Catégorie de l'article</label>
            <select class="form-control" id="inputCategorie" name="idCategorie">
                <?php foreach ($categories as $categorie): ?>
                    <option value="<?= $categorie["id"] ?>"><?= $categorie["nom"] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group mb-4">
            <label class="text-right">Type de l'article</label>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="typeArticle[]" value="lut" id="typeLut">
                <label class="form-check-label" for="typeLut">LUT</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="typeArticle[]" value="transition" id="typeTransition">
                <label class="form-check-label" for="typeTransition">Transition</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="typeArticle[]" value="title" id="typeTitle">
                <label class="form-check-label" for="typeTitle">Titre</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="typeArticle[]" value="motion-graphic" id="typeMotion">
                <label class="form-check-label" for="typeMotion">Motion Graphic</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="typeArticle[]" value="logo" id="typeLogo">
                <label class="form-check-label" for="typeLogo">Logo</label>
            </div>
        </div>
        <div class="d-flex">
            <button type="button" data-bs-toggle="modal" data-bs-target="#idAddArticle" class="btn button2 mt-4 ms-auto">Ajouter l'article</button>
        </div>

        <!-- Confirmation -->
        <div class="modal fade" id="idAddArticle" tabindex="-1" aria-labelledby="addToBdd" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="addToCart">Confirmer l'ajout de l'article ?</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn button2">Confirmer <i class="fa-solid fa-circle-plus"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.querySelector('form').addEventListener('submit', function(e) {
    const imageInput = document.getElementById('inputImage');
    const videoInput = document.getElementById('inputVideo');
    
    // Validation image
    if (imageInput.files.length > 0) {
        const imageFile = imageInput.files[0];
        const imageExtensions = ['image/jpeg', 'image/png', 'image/webp'];
        const maxImageSize = 25 * 1024 * 1024; // 25 Mo
        
        if (!imageExtensions.includes(imageFile.type)) {
            e.preventDefault();
            alert('Format d\'image non accepté. Utilisez JPG, PNG ou WEBP.');
            return false;
        }
        
        if (imageFile.size > maxImageSize) {
            e.preventDefault();
            alert('L\'image est trop volumineuse. Taille maximum : 25 Mo.');
            return false;
        }
    }
    
    // Validation vidéo
    if (videoInput.files.length > 0) {
        const videoFile = videoInput.files[0];
        const maxVideoSize = 100 * 1024 * 1024; // 100 Mo
        
        if (videoFile.type !== 'video/mp4') {
            e.preventDefault();
            alert('Format de vidéo non accepté. Utilisez MP4 uniquement.');
            return false;
        }
        
        if (videoFile.size > maxVideoSize) {
            e.preventDefault();
            alert('La vidéo est trop volumineuse. Taille maximum : 100 Mo.');
            return false;
        }
    }
});
</script>