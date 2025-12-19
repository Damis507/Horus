<div class="carousel-content">
    <div id="carouselPresentation" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselPresentation" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselPresentation" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselPresentation" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="<?= BASE_DIR ?>/staticfiles/medias/matchcut.png" class="d-block w-100" alt="image de présentation">
            </div>
            <div class="carousel-item">
                <img src="<?= BASE_DIR ?>/staticfiles/medias/photocam.webp" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="<?= BASE_DIR ?>/staticfiles/medias/Luts_Pack_Preview.webp" class="d-block w-100" alt="...">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselPresentation" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselPresentation" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>

<main class="home-page">
    <div class="video-container">
        <video id="video_bg" class="video-player" autoplay disableremoteplayback muted loop width="100%">
            <source src="<?= BASE_DIR ?>/staticfiles/medias/image_fond_fold.webm" type="video/webm">
        </video>
        <h3 class="video-overlay h3-lst_articles">Découvrez nos articles <br> directement dans <br> notre boutique</h3>
    </div>

    <div class="home-content">
        <div class="articles-grid">
            <?php foreach($articles as $article): ?>
                <div class="article-card">
                    <a href="<?= BASE_DIR ?>/articles/details/<?= $article['slug'] ?>">
                        <div class="card-image">
                            <img src="<?= BASE_DIR ?>/<?= $article['images'] ?>" alt="<?= $article['nom'] ?>">
                        </div>
                        <div class="card-content">
                            <h5 class="card-title"><?= $article['nom'] ?></h5>
                            <p class="card-desc">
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
                            <div class="card-footer-custom">
                                <a href="<?= BASE_DIR ?>/categories/boutique/<?= $article['idCat'] ?>" class="card-category"><?= $article['categorie'] ?></a>
                                <span class="card-price"><?= $article['prix'] ?>,00 €</span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</main>