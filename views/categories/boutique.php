<!--<div class="content">
    <div class="video-container">
        <video id="video_bg" class="video-player img-fluid" autoplay disableremoteplayback="" style="width: 100%; height: 100%;" spellcheck="false" muted>
            <source src="<?= BASE_DIR ?>/staticfiles/medias/image_fond_flip.webm" type="video/mp4">
        </video>
        <h1 class="video-overlay h1-lst_articles" style="color: white;">Liste des <br> Templates</h1>
    </div>

    <?php $idCateg = $nameCategorie[str_replace("categories/boutique/", "", $_GET["p"]) - 1]; ?>

    <div class="container">
        <!-- Filtres par catégorie (logiciel) -->
        <div class="filtres-section">
            <h4 class="filtres-titre">Logiciels</h4>
            <div class="filtres-boutons">
                <a href="<?= BASE_DIR ?>/articles" class="btn btn-filtre">Tous</a>
                <?php foreach($nameCategorie as $categorie): ?>
                    <a href="<?= BASE_DIR ?>/categories/boutique/<?= $categorie['id'] ?>" class="btn btn-filtre <?= $idCateg['id'] == $categorie['id'] ? 'actif' : '' ?>"><?= $categorie['nom'] ?></a>
                <?php endforeach ?>
            </div>
        </div>

        <!-- Filtres par type -->
        <div class="filtres-section">
            <h4 class="filtres-titre">Types</h4>
            <div class="filtres-boutons">
                <a href="<?= BASE_DIR ?>/categories/boutique/<?= $idCateg['id'] ?>" class="btn btn-filtre-type actif">Tous</a>
                <a href="<?= BASE_DIR ?>/articles/filtre/lut" class="btn btn-filtre-type">LUTs</a>
                <a href="<?= BASE_DIR ?>/articles/filtre/transition" class="btn btn-filtre-type">Transitions</a>
                <a href="<?= BASE_DIR ?>/articles/filtre/title" class="btn btn-filtre-type">Titres</a>
                <a href="<?= BASE_DIR ?>/articles/filtre/motion-graphic" class="btn btn-filtre-type">Motion Graphics</a>
                <a href="<?= BASE_DIR ?>/articles/filtre/logo" class="btn btn-filtre-type">Logos</a>
            </div>
        </div>

<!--        <div class="row row-cols-auto" style="justify-content: center;">
            <?php if ($categories != array()): ?>
                <?php foreach($categories as $article): ?>
                    <div class="col">
                        <a href="<?= BASE_DIR ?>/articles/details/<?= $article['slug'] ?>" style="text-decoration: none; color: black">
                            <div class="card" style="width: 18rem;">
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
                            </div>
                        </a>
                    </div>
                <?php endforeach ?>
            <?php else: ?>
                <h5 class="h4 text-center">Pas de produit dans cette catégorie.</h5>
            <?php endif; ?>
        </div>
    </div>
</div>-->