<div class="content p-5">
    <h1 class="h1 text-center mb-5">
        <i class="fas fa-heart text-danger"></i> Ma Wishlist
    </h1>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success text-center"><?= $_SESSION['success'] ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger text-center"><?= $_SESSION['error'] ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (!empty($articles)): ?>
        <p class="text-center text-muted mb-4"><?= count($articles) ?> article<?= count($articles) > 1 ? 's' : '' ?> dans votre wishlist</p>
        
        <div class="row row-cols-auto" style="justify-content: center;">
            <?php foreach($articles as $article): ?>
                <div class="col mb-4">
                    <div class="card" style="width: 18rem; position: relative;">
                        <!-- Bouton supprimer -->
                        <a href="<?= BASE_DIR ?>/wishlists/supprimer/<?= $article['article_id'] ?>" 
                           class="btn btn-danger btn-sm" 
                           style="position: absolute; top: 10px; right: 10px; z-index: 10;"
                           title="Retirer de la wishlist">
                            <i class="fas fa-times"></i>
                        </a>
                        
                        <a href="<?= BASE_DIR ?>/articles/details/<?= $article['slug'] ?>" style="text-decoration: none; color: black">
                            <img class="card-img-top" src="<?= BASE_DIR ?>/<?= $article['images'] ?>" alt="<?= $article['nom'] ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?= $article['nom'] ?></h5>
                                <p class="card-text content-shortDesc">
                                    <?php
                                    $maxLength = 60;
                                    if (strlen($article['content']) > $maxLength) {
                                        $lastSpace = strrpos(substr($article['content'], 0, $maxLength), ' ');
                                        $truncatedString = substr($article['content'], 0, $lastSpace);
                                        echo $truncatedString . '...';
                                    } else {
                                        echo $article['content'];
                                    }
                                    ?>
                                </p>
                            </div>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item h6"><?= $article['prix'] ?>,00 €</li>
                            </ul>
                        </a>
                        <div class="card-footer">
                            <button type="button" class="btn button2 w-100" onclick="addToCartFromWishlist(<?= $article['article_id'] ?>)">
                                <i class="fas fa-cart-plus"></i> Ajouter au panier
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    <?php else: ?>
        <div class="text-center">
            <i class="far fa-heart fa-5x text-muted mb-4"></i>
            <h5 class="text-muted">Votre wishlist est vide</h5>
            <p class="text-muted">Ajoutez des articles que vous aimez pour les retrouver ici</p>
            <a href="<?= BASE_DIR ?>/articles" class="btn button2 mt-3">Découvrir nos templates</a>
        </div>
    <?php endif; ?>
</div>

<script>
function addToCartFromWishlist(articleId) {
    $.ajax({
        url: '<?= BASE_DIR ?>/views/paniers/add-to-cart.php',
        type: 'POST',
        data: {
            articleId: articleId,
            quantite: 1
        },
        success: function(response) {
            Swal.fire({
                position: 'center',
                icon: 'success',
                title: 'Article ajouté au panier',
                showConfirmButton: false,
                timer: 1000
            });
        }
    });
}
</script>