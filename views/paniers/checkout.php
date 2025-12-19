<?php
$prixTotal = 0;
?>

<main class="content p-5">
    <h1 class="h1 text-center">Récapitulatif de votre commande</h1>
    <hr class="mb-5">
    
    <?php if (isset($check) && !empty($check)): ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Nom</th>
                    <th>Quantité</th>
                    <th>Prix unitaire</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($check as $article): ?>
                    <tr>
                        <td>
                            <img src="<?= BASE_DIR ?>/<?= $article['images'] ?>" alt="<?= $article['nom'] ?>" width="60" style="border-radius: 5px;">
                        </td>
                        <td>
                            <a href="<?= BASE_DIR ?>/articles/details/<?= $article['slug'] ?>" style="text-decoration: none; color: #00002d">
                                <?= $article['nom'] ?>
                            </a>
                        </td>
                        <td><?= $_SESSION['cart'][$article['id']]["quantite"] ?></td>
                        <td><?= $article['prix'] ?>,00 €</td>
                        <td class="fw-bolder"><?= $article['prix'] * $_SESSION['cart'][$article['id']]["quantite"] ?>,00 €</td>
                    </tr>
                    <?php $prixTotal += $article['prix'] * $_SESSION['cart'][$article['id']]["quantite"] ?>
                <?php endforeach ?>
            </tbody>
        </table>

        <div class="row mt-5">
            <div class="col-md-6">
                <a href="<?= BASE_DIR ?>/paniers" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Retour au panier
                </a>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Total de votre commande</h5>
                        <p class="mb-1">Total HT : <strong><?= $prixTotal ?>,00 €</strong></p>
                        <p class="mb-1">TVA (20%) : <strong><?= $prixTotal * 0.2 ?>,00 €</strong></p>
                        <hr>
                        <p class="h4">Total TTC : <strong class="text-primary"><?= $prixTotal * 1.2 ?>,00 €</strong></p>
                        
                        <button type="button" class="btn button2 w-100 mt-3" data-bs-toggle="modal" data-bs-target="#confirmCommande">
                            Valider ma commande <i class="fas fa-check"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="confirmCommande" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirmer votre commande ?</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Vous êtes sur le point de valider votre commande d'un montant de <strong><?= $prixTotal * 1.2 ?>,00 € TTC</strong>.</p>
                        <p class="text-muted"><small>En cliquant sur "Confirmer", votre commande sera enregistrée.</small></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <a href="<?= BASE_DIR ?>/paniers/valider" class="btn button2">
                            Confirmer <i class="fas fa-check"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    <?php else: ?>
        <div class="text-center">
            <h5 class="h5">Le panier est vide.</h5>
            <a href="<?= BASE_DIR ?>/articles" class="btn button2 m-5">Retourner à la boutique</a>
        </div>
    <?php endif; ?>
</main>