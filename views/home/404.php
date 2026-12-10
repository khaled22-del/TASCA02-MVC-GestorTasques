<?php
// Aquesta vista la poden cridar directament el Router (ruta inexistent) o
// el TaskController (id que no existeix), sense passar per __construct
// amb breadcrumbs, per aixo es defineix aqui si encara no existeix.
$breadcrumbs = $breadcrumbs ?? [];
require __DIR__ . '/../layouts/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="alert alert-danger text-center p-4">
            <i class="bi bi-exclamation-triangle-fill display-4"></i>
            <h2 class="mt-3">404 - Pagina no trobada</h2>
            <p class="mb-4">Ups! Aquesta pagina no existeix. La pagina que busques pot haver estat
            eliminada, canviada de nom o no estar disponible temporalment.</p>

            <div class="d-flex justify-content-center gap-2 mb-4">
                <a href="<?= Router::url('/') ?>" class="btn btn-primary">
                    <i class="bi bi-house-door"></i> Tornar a l'Inici
                </a>
                <a href="<?= Router::url('/tasques') ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-list-ul"></i> Veure Tasques
                </a>
            </div>

            <div class="text-start small text-muted">
                <strong>Que pots fer?</strong>
                <ul class="mb-0">
                    <li>Comprova que l'URL sigui correcta</li>
                    <li>Torna a la pagina principal</li>
                    <li>Explora les tasques disponibles</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
