<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <h1 class="h3 mb-4"><i class="bi bi-plus-circle"></i> Nova Tasca</h1>
        <p class="text-muted">Afegeix una nova tasca al teu llistat.</p>

        <div class="card shadow-sm">
            <div class="card-header">
                <i class="bi bi-card-text"></i> Informacio de la Tasca
            </div>
            <div class="card-body">
                <form action="<?= Router::url('/tasques') ?>" method="post" novalidate>
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom de la Tasca *</label>
                        <input type="text" name="nom" id="nom" maxlength="255"
                               class="form-control <?= isset($errors['nom']) ? 'is-invalid' : '' ?>"
                               placeholder="Escriu el nom de la tasca..."
                               value="<?= htmlspecialchars($old['nom'] ?? '') ?>">
                        <?php if (isset($errors['nom'])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($errors['nom']) ?></div>
                        <?php endif; ?>
                        <div class="form-text">Maxim 255 caracters.</div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= Router::url('/tasques') ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg"></i> Cancel·lar
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-lg"></i> Crear Tasca
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
