<div class="content p-5">
    <h1 class="h1 text-center mb-5">Gestion des commandes</h1>

    <?php if (!empty($commandes)): ?>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>N° Commande</th>
                        <th>Client</th>
                        <th>Email</th>
                        <th>Date</th>
                        <th>Total TTC</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($commandes as $commande): ?>
                        <tr>
                            <td><strong><?= $commande['numero_commande'] ?></strong></td>
                            <td><?= $commande['nom_utilisateur'] ?></td>
                            <td><?= $commande['email'] ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($commande['date_commande'])) ?></td>
                            <td><?= number_format($commande['total_ttc'], 2, ',', ' ') ?> €</td>
                            <td>
                                <span class="badge bg-success"><?= $commande['statut'] ?></span>
                            </td>
                            <td>
                                <a href="<?= BASE_DIR ?>/commandes/admin_details/<?= $commande['id'] ?>" class="btn btn-sm button2">
                                    Voir <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="text-center">
            <p class="text-muted">Aucune commande pour le moment.</p>
        </div>
    <?php endif; ?>
</div>