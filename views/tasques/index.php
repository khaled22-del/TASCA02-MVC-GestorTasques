<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0"><i class="bi bi-list-ul"></i> Llistat de Tasques</h1>
    <a href="<?= Router::url('/tasques/create') ?>" class="btn btn-success">
        <i class="bi bi-plus-lg"></i> Nova Tasca
    </a>
</div>

<?php if (empty($tasques)): ?>
    <div class="text-center empty-state py-5">
        <i class="bi bi-inbox display-1 text-muted"></i>
        <p class="text-muted mt-3 mb-4">Encara no hi ha cap tasca registrada.</p>
        <a href="<?= Router::url('/tasques/create') ?>" class="btn btn-success">
            <i class="bi bi-plus-lg"></i> Crea la primera tasca
        </a>
    </div>
<?php else: ?>
    <div class="card shadow-sm">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom de la Tasca</th>
                    <th class="text-end">Accions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($tasques as $tasca): ?>
                <tr>
                    <td><?= (int) $tasca['id'] ?></td>
                    <td><?= htmlspecialchars($tasca['nom']) ?></td>
                    <td class="text-end">
                        <a href="<?= Router::url('/tasques/' . $tasca['id'] . '/edit') ?>"
                           class="btn btn-sm btn-warning" title="Editar">
                            <i class="bi bi-pencil-fill"></i>
                        </a>
                        <form action="<?= Router::url('/tasques/' . $tasca['id'] . '/delete') ?>"
                              method="post" class="d-inline"
                              onsubmit="return confirm('Estas segur que vols eliminar la tasca &quot;<?= htmlspecialchars(addslashes($tasca['nom'])) ?>&quot;?');">
                            <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="text-muted mt-3">
        <i class="bi bi-info-circle"></i> Total: <?= count($tasques) ?> tasques registrades
    </p>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
