<div class="content p-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h1">Commande <?= $commande['numero_commande'] ?></h1>
        <a href="<?= BASE_DIR ?>/commandes/admin" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5>Informations client</h5>
                    <p><strong>Nom :</strong> <?= $commande['nom_utilisateur'] ?></p>
                    <p><strong>Email :</strong> <?= $commande['email'] ?></p>
                </div>
                <div class="col-md-6">
                    <h5>Informations commande</h5>
                    <p><strong>Date :</strong> <?= date('d/m/Y à H:i', strtotime($commande['date_commande'])) ?></p>
                    <p><strong>Statut :</strong> <span class="badge bg-success"><?= $commande['statut'] ?></span></p>
                    <p><strong>Total HT :</strong> <?= number_format($commande['total_ht'], 2, ',', ' ') ?> €</p>
                    <p><strong>Total TTC :</strong> <?= number_format($commande['total_ttc'], 2, ',', ' ') ?> €</p>
                </div>
            </div>
        </div>
    </div>

    <h3 class="h3 mb-3">Articles commandés</h3>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Image</th>
                <th>Article</th>
                <th>Prix unitaire</th>
                <th>Quantité</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($details as $article): ?>
                <tr>
                    <td>
                        <img src="<?= BASE_DIR ?>/<?= $article['images'] ?>" alt="<?= $article['nom'] ?>" width="60" style="border-radius: 5px;">
                    </td>
                    <td><?= $article['nom'] ?></td>
                    <td><?= number_format($article['prix_unitaire'], 2, ',', ' ') ?> €</td>
                    <td><?= $article['quantite'] ?></td>
                    <td><strong><?= number_format($article['prix_unitaire'] * $article['quantite'], 2, ',', ' ') ?> €</strong></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>