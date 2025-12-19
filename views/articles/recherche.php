<div class="search-page">
    <div class="search-header">
        <h1 class="search-title">Résultats de recherche</h1>
        <?php if (!empty($q)): ?>
            <p class="search-info">Recherche pour : "<strong><?= $q ?></strong>" - <?= count($articles) ?> résultat<?= count($articles) > 1 ? 's' : '' ?></p>
        <?php endif; ?>

        <div class="search-bar-container">
            <form class="search-form" action="<?= BASE_DIR ?>/articles/recherche" method="GET">
                <input class="search-input" type="search" name="q" value="<?= $q ?>" placeholder="Rechercher un template..." required>
                <button class="search-btn" type="submit">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>
    </div>

    <div class="search-content">
        <?php if (!empty($articles)): ?>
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
                                    <span class="card-category"><?= $article['categorie'] ?? 'Template' ?></span>
                                    <span class="card-price"><?= $article['prix'] ?>,00 €</span>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach ?>
            </div>
        <?php else: ?>
            <div class="no-results">
                <i class="fas fa-search fa-3x"></i>
                <h5>Aucun résultat trouvé pour "<?= $q ?>"</h5>
                <p>Essayez avec d'autres mots-clés</p>
                <a href="<?= BASE_DIR ?>/articles" class="btn button2 mt-3">Voir tous les templates</a>
            </div>
        <?php endif; ?>
    </div>
</div>