<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card text-center shadow-sm card-home">
            <div class="card-body p-5">
                <i class="bi bi-check2-square display-1 text-primary"></i>
                <h1 class="mt-3 mb-1">Mini MVC</h1>
                <p class="text-muted mb-4">Gestor de Tasques amb PHP i Bootstrap</p>

                <div class="d-flex justify-content-center gap-2">
                    <a href="<?= Router::url('/tasques') ?>" class="btn btn-primary">
                        <i class="bi bi-list-ul"></i> Veure Tasques
                    </a>
                    <a href="<?= Router::url('/tasques/create') ?>" class="btn btn-success">
                        <i class="bi bi-plus-lg"></i> Nova Tasca
                    </a>
                </div>
            </div>
        </div>

        <div class="row mt-4 text-center g-3">
            <div class="col-6 col-md-3">
                <i class="bi bi-eye feature-icon"></i>
                <h6 class="mt-2 mb-0">Visualitzar</h6>
                <small class="text-muted">Consulta totes les tasques</small>
            </div>
            <div class="col-6 col-md-3">
                <i class="bi bi-plus-circle feature-icon"></i>
                <h6 class="mt-2 mb-0">Crear</h6>
                <small class="text-muted">Afegeix noves tasques</small>
            </div>
            <div class="col-6 col-md-3">
                <i class="bi bi-pencil-square feature-icon"></i>
                <h6 class="mt-2 mb-0">Editar</h6>
                <small class="text-muted">Modifica tasques existents</small>
            </div>
            <div class="col-6 col-md-3">
                <i class="bi bi-trash feature-icon"></i>
                <h6 class="mt-2 mb-0">Eliminar</h6>
                <small class="text-muted">Elimina tasques</small>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
