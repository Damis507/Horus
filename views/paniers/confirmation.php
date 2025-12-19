<main class="content p-5">
    <div class="text-center mb-5">
        <i class="fas fa-check-circle text-success" style="font-size: 5rem;"></i>
        <h1 class="h1 mt-3">Commande validée !</h1>
        <p class="lead">Merci pour votre achat</p>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success text-center"><?= $_SESSION['success'] ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5>Détails de la commande</h5>
                    <p><strong>N° de commande :</strong> <?= $commande['numero_commande'] ?></p>
                    <p><strong>Date :</strong> <?= date('d/m/Y à H:i', strtotime($commande['date_commande'])) ?></p>
                </div>
                <div class="col-md-6 text-end">
                    <p><strong>Total HT :</strong> <?= number_format($commande['total_ht'], 2, ',', ' ') ?> €</p>
                    <p><strong>Total TTC :</strong> <?= number_format($commande['total_ttc'], 2, ',', ' ') ?> €</p>
                </div>
            </div>
        </div>
    </div>

    <h3 class="h3 mb-3">Articles achetés</h3>
    <p class="text-muted mb-4">Vous pouvez maintenant noter les produits que vous avez achetés !</p>

    <div class="row">
        <?php foreach ($details as $article): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="<?= BASE_DIR ?>/<?= $article['images'] ?>" class="card-img-top" alt="<?= $article['nom'] ?>" style="height: 150px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?= $article['nom'] ?></h5>
                        <p class="card-text">
                            Quantité : <?= $article['quantite'] ?><br>
                            <strong><?= number_format($article['prix_unitaire'] * $article['quantite'], 2, ',', ' ') ?> €</strong>
                        </p>
                        <a href="<?= BASE_DIR ?>/articles/details/<?= $article['slug'] ?>" class="btn btn-sm button2">
                            Voir le produit <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="text-center mt-5">
        <a href="<?= BASE_DIR ?>/commandes" class="btn button2 me-2">
            <i class="fas fa-list"></i> Voir mes commandes
        </a>
        <a href="<?= BASE_DIR ?>/articles" class="btn btn-outline-secondary">
            Continuer mes achats
        </a>
    </div>
</main>