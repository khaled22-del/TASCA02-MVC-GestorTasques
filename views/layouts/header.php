<?php
// $breadcrumbs: array de ['label' => string, 'url' => ?string], opcional.
// Cada vista el defineix abans de fer require d'aquest header.
$breadcrumbs = $breadcrumbs ?? [];
?>
<!DOCTYPE html>
<html lang="ca">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestio de Tasques · Mini MVC</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= Router::url('/assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="<?= Router::url('/') ?>">
            <i class="bi bi-list-task"></i> Gestio de Tasques
        </a>
        <div class="d-flex gap-2">
            <a class="btn btn-sm btn-outline-light" href="<?= Router::url('/tasques') ?>">
                <i class="bi bi-list-ul"></i> Veure Tasques
            </a>
            <a class="btn btn-sm btn-light" href="<?= Router::url('/tasques/create') ?>">
                <i class="bi bi-plus-lg"></i> Nova Tasca
            </a>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">

<?php if (!empty($breadcrumbs)): ?>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= Router::url('/') ?>">Inici</a></li>
            <?php foreach ($breadcrumbs as $i => $crumb): ?>
                <?php if ($crumb['url'] !== null): ?>
                    <li class="breadcrumb-item"><a href="<?= htmlspecialchars($crumb['url']) ?>"><?= htmlspecialchars($crumb['label']) ?></a></li>
                <?php else: ?>
                    <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($crumb['label']) ?></li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ol>
    </nav>
<?php endif; ?>

<?php foreach (FlashMessages::tots() as $tipus => $missatges): ?>
    <?php foreach ($missatges as $missatge): ?>
        <div class="alert <?= FlashMessages::classeBootstrap($tipus) ?> alert-dismissible fade show" role="alert">
            <i class="bi <?= FlashMessages::iconaBootstrap($tipus) ?>"></i>
            <?= htmlspecialchars($missatge) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tancar"></button>
        </div>
    <?php endforeach; ?>
<?php endforeach; ?>
