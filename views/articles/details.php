<div class="content">
    <div class="row justify-content-center">
        <div class="col-6 col-lg-8">
            <div class="beauty-card text-center shadow">
                <div id="carouselProduit" class="carousel slide" data-bs-ride="false">
                    <div class="carousel-inner">
                        <?php if (!empty($article['video'])): ?>
                        <div class="carousel-item active">
                            <video class="d-block w-100" controls autoplay muted loop>
                                <source src="<?= BASE_DIR ?>/<?= $article['video'] ?>" type="video/mp4">
                                Votre navigateur ne supporte pas la vidéo.
                            </video>
                        </div>
                        <div class="carousel-item">
                            <img class="d-block w-100" src="<?= BASE_DIR ?>/<?= $article['images'] ?>" alt="<?= $article['nom'] ?>">
                        </div>
                        <?php else: ?>
                        <div class="carousel-item active">
                            <img class="d-block w-100" src="<?= BASE_DIR ?>/<?= $article['images'] ?>" alt="<?= $article['nom'] ?>">
                        </div>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($article['video'])): ?>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselProduit" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Précédent</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselProduit" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Suivant</span>
                    </button>
                    <?php endif; ?>
                </div>
            </div>

        <div class="text-center mt-3">
            <div class="btn-group" role="group" aria-label="Actions">
                <button type="button" class="btn button2" data-bs-toggle="modal" data-bs-target="#idAddToCart" onclick="prepareConfirm($('#quantite').val())">
                    Ajouter au panier <i class="fa fa-cart-shopping"></i>
                </button>
                <input value="1" min="1" type="number" name="quantite" id="quantite" class="form-control form-control-sm" style="width: 60px;">
                
                <?php if (isset($_SESSION['user'])): ?>
                    <?php 
                    $this->loadModel('Wishlist');
                    $dansWishlist = $this->Wishlist->estDansWishlist($_SESSION['user']['id'], $article['id']);
                    ?>
                    <a href="<?= BASE_DIR ?>/wishlists/<?= $dansWishlist ? 'supprimer' : 'ajouter' ?>/<?= $article['id'] ?>" 
                    class="btn <?= $dansWishlist ? 'btn-danger' : 'btn-outline-danger' ?>" 
                    title="<?= $dansWishlist ? 'Retirer de la wishlist' : 'Ajouter à la wishlist' ?>">
                        <i class="<?= $dansWishlist ? 'fas' : 'far' ?> fa-heart"></i>
                    </a>
                <?php else: ?>
                    <a href="<?= BASE_DIR ?>/utilisateurs/login" class="btn btn-outline-danger" title="Connectez-vous pour ajouter à la wishlist">
                        <i class="far fa-heart"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>


    
        <div class="container">
            <div class="beauty-card text-start div-content-text p-5 fadeIn shadow">
                <h1 class="h1 mb-0 text-primary"><?= $article['nom'] ?></h1>
                
                <div class="rating-section my-3">
                    <div class="stars-display">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <?php if ($i <= floor($statsNote['moyenne'])): ?>
                                <i class="fas fa-star text-warning"></i>
                            <?php elseif ($i - 0.5 <= $statsNote['moyenne']): ?>
                                <i class="fas fa-star-half-alt text-warning"></i>
                            <?php else: ?>
                                <i class="far fa-star text-warning"></i>
                            <?php endif; ?>
                        <?php endfor; ?>
                        <span class="ms-2"><?= $statsNote['moyenne'] ?>/5 (<?= $statsNote['nombre'] ?> avis)</span>
                    </div>
                    
                    <?php if ($peutNoter): ?>
                        <div class="user-rating mt-3">
                            <p class="mb-2"><?= $noteUtilisateur ? 'Modifier votre note :' : 'Notez ce produit :' ?></p>
                            <div class="stars-input">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <a href="<?= BASE_DIR ?>/articles/noter/<?= $article['id'] ?>/<?= $i ?>" class="star-link">
                                        <i class="<?= ($noteUtilisateur && $i <= $noteUtilisateur) ? 'fas' : 'far' ?> fa-star fa-lg text-warning star-hover"></i>
                                    </a>
                                <?php endfor; ?>
                            </div>
                        </div>
                    <?php elseif (isset($_SESSION['user'])): ?>
                        <p class="text-muted mt-2"><small>Achetez ce produit pour pouvoir le noter</small></p>
                    <?php else: ?>
                        <p class="text-muted mt-2"><small><a href="<?= BASE_DIR ?>/utilisateurs/login">Connectez-vous</a> pour noter ce produit</small></p>
                    <?php endif; ?>
                </div>
                
                <p class="mb-1 mt-2"><?= $article['content'] ?></p>
                <h5 class="h5 mb-3 text-primary"><?= $article['prix'] ?>,00€</h5>
                <p><?= $article['description'] ?></p>
            </div>
            
        </div>
    </div>
</div>

<!-- Confirmation -->
<div class="modal fade" id="idAddToCart" tabindex="-1" aria-labelledby="addToCart" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="addToCart">Confirmer l'ajout au panier ?</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <img class="img-fluid" src="<?= BASE_DIR ?>/<?= $article['images'] ?>" alt="image article <?= $article['nom'] ?>">
                    </div>
                    <div class="col-md-6">
                        <h1 class="h1"><?= $article['nom'] ?></h1>
                        <h5>Quantité : <span id="quantite-affichage"></span></h5>
                        <h4 id="prix-total"></h4>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn button2" onclick="addToCart(<?= $article['id'] ?>)">Confirmer <i class="fa fa-cart-shopping"></i></button>
            </div>
        </div>
    </div>
</div>


<script>
    function prepareConfirm(quantite) {
        $('#quantite-affichage').text(quantite);
        const prix = <?= $article['prix'] ?>;
        const prixTotal = quantite * prix;
        $('#prix-total').text(prixTotal + " €");
    }

    function addToCart(articleId){
        $.ajax({
            url: '<?= BASE_DIR ?>/views/paniers/add-to-cart.php',
            type: 'POST',
            data: {
                articleId: articleId,
                quantite: $('#quantite').val()
            },
            success: function(response){
                Swal.fire({
                    position: 'center',
                    icon: 'success',
                    title: 'Article ajouté',
                    showConfirmButton: false,
                    timer: 1000
                })
                setTimeout(function() {
                    window.location.replace("<?= BASE_DIR ?>/paniers");
                }, 1200);
            }
        });
    }
</script>