<?php if (!empty($articles)): ?>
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
                        <a href="<?= BASE_DIR ?>/categories/boutique/<?= $article['idCat'] ?? $article['idCategorie'] ?>" class="card-category"><?= $article['categorie'] ?? 'Template' ?></a>
                        <span class="card-price"><?= $article['prix'] ?>,00 €</span>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach ?>
<?php else: ?>
    <div class="no-results">
        <i class="fas fa-search fa-3x"></i>
        <h5>Aucun produit trouvé</h5>
    </div>
<?php endif; ?>