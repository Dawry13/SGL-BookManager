<?php
/**
 * Variables esperadas antes de incluir este archivo:
 *   $base       -> ruta relativa a la raíz del proyecto ('' o '../../')
 *   $pageTitle  -> título de la página
 *   $activePage -> 'inicio' | 'tiendas' | 'titulos'
 */
$base       = $base ?? '';
$pageTitle  = $pageTitle ?? 'BookManager';
$activePage = $activePage ?? 'inicio';

$menu = [
    'inicio'  => ['url' => $base . 'index.php',               'icono' => 'bi-house-door-fill', 'texto' => 'Inicio'],
    'titulos' => ['url' => $base . 'views/titulos/index.php', 'icono' => 'bi-grid',           'texto' => 'Libros'],
    'tiendas' => ['url' => $base . 'views/tiendas/index.php', 'icono' => 'bi-shop',           'texto' => 'Tiendas'],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | BookManager</title>

    <!-- Bootstrap 5 + Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="<?= $base ?>assets/css/dashboard.css" rel="stylesheet">
</head>
<body>

<!-- ===== Barra de navegación ===== -->
<nav class="navbar navbar-expand-lg navbar-dark app-navbar sticky-top">
    <div class="container-xxl">
        <a class="navbar-brand app-brand" href="<?= $base ?>index.php">
            <i class="bi bi-book-half"></i>
            <span>Book<span class="text-accent">Manager</span></span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navPrincipal"
                aria-controls="navPrincipal" aria-expanded="false" aria-label="Menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navPrincipal">
            <ul class="navbar-nav mx-lg-auto">
                <?php foreach ($menu as $clave => $item): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === $clave ? 'active' : '' ?>" href="<?= $item['url'] ?>">
                            <i class="bi <?= $item['icono'] ?>"></i><?= $item['texto'] ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <form class="nav-search my-2 my-lg-0 me-lg-3" action="<?= $base ?>views/titulos/index.php" method="get" role="search">
                <i class="bi bi-search"></i>
                <input type="search" name="q" placeholder="Buscar libros..." aria-label="Buscar libros"
                       value="<?= e($_GET['q'] ?? '') ?>">
            </form>

            <a href="<?= $base ?>views/titulos/crear.php" class="btn btn-primary btn-nav">
                <i class="bi bi-plus-lg me-1"></i>Nuevo libro
            </a>
        </div>
    </div>
</nav>

<main class="container-xxl py-4 flex-grow-1">
    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="alert alert-<?= e($_SESSION['flash']['tipo']) ?> alert-dismissible fade show" role="alert">
            <?= e($_SESSION['flash']['mensaje']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
