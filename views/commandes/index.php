<div class="content p-5">
    <h1 class="h1 text-center mb-5">Mes commandes</h1>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success text-center"><?= $_SESSION['success'] ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger text-center"><?= $_SESSION['error'] ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (!empty($commandes)): ?>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>N° Commande</th>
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
                            <td><?= date('d/m/Y H:i', strtotime($commande['date_commande'])) ?></td>
                            <td><?= number_format($commande['total_ttc'], 2, ',', ' ') ?> €</td>
                            <td>
                                <span class="badge bg-success"><?= $commande['statut'] ?></span>
                            </td>
                            <td>
                                <a href="<?= BASE_DIR ?>/commandes/details/<?= $commande['id'] ?>" class="btn btn-sm button2">
                                    Voir détails <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="text-center">
            <p class="text-muted">Vous n'avez pas encore passé de commande.</p>
            <a href="<?= BASE_DIR ?>/articles" class="btn button2">Découvrir nos templates</a>
        </div>
    <?php endif; ?>
</div>