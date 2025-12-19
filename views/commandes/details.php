<div class="content p-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h1">Commande <?= $commande['numero_commande'] ?></h1>
        <a href="<?= BASE_DIR ?>/commandes" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success text-center"><?= $_SESSION['success'] ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Date :</strong> <?= date('d/m/Y à H:i', strtotime($commande['date_commande'])) ?></p>
                    <p><strong>Statut :</strong> <span class="badge bg-success"><?= $commande['statut'] ?></span></p>
                </div>
                <div class="col-md-6 text-end">
                    <p><strong>Total HT :</strong> <?= number_format($commande['total_ht'], 2, ',', ' ') ?> €</p>
                    <p><strong>Total TTC :</strong> <?= number_format($commande['total_ttc'], 2, ',', ' ') ?> €</p>
                </div>
            </div>
        </div>
    </div>

    <h3 class="h3 mb-3">Articles commandés</h3>

    <div class="row">
        <?php foreach ($details as $article): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="row g-0">
                        <div class="col-4">
                            <a href="<?= BASE_DIR ?>/articles/details/<?= $article['slug'] ?>">
                                <img src="<?= BASE_DIR ?>/<?= $article['images'] ?>" class="img-fluid rounded-start" alt="<?= $article['nom'] ?>" style="height: 100%; object-fit: cover;">
                            </a>
                        </div>
                        <div class="col-8">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="<?= BASE_DIR ?>/articles/details/<?= $article['slug'] ?>" class="text-decoration-none text-dark">
                                        <?= $article['nom'] ?>
                                    </a>
                                </h5>
                                <p class="card-text">
                                    <small class="text-muted">Quantité : <?= $article['quantite'] ?></small><br>
                                    <strong><?= number_format($article['prix_unitaire'] * $article['quantite'], 2, ',', ' ') ?> €</strong>
                                </p>
                                
                                <!-- Section notation -->
                                <div class="rating-section mt-3">
                                    <p class="mb-1"><small><?= $article['note_utilisateur'] ? 'Votre note :' : 'Notez ce produit :' ?></small></p>
                                    <div class="stars-input">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <a href="<?= BASE_DIR ?>/commandes/noter/<?= $article['id_article'] ?>/<?= $i ?>" class="star-link" title="<?= $i ?> étoile<?= $i > 1 ? 's' : '' ?>">
                                                <i class="<?= ($article['note_utilisateur'] && $i <= $article['note_utilisateur']) ? 'fas' : 'far' ?> fa-star text-warning star-hover"></i>
                                            </a>
                                        <?php endfor; ?>
                                    </div>
                                    <?php if ($article['note_utilisateur']): ?>
                                        <small class="text-success"><i class="fas fa-check"></i> Noté</small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
.stars-input .star-link {
    text-decoration: none;
    cursor: pointer;
    margin-right: 2px;
}

.stars-input .star-hover:hover {
    transform: scale(1.3);
    transition: transform 0.2s ease;
}

.rating-section {
    padding: 10px;
    background: #f8f9fa;
    border-radius: 8px;
}
</style>