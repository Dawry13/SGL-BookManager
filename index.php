<?php
require_once __DIR__ . '/includes/init.php';

$tiendaModel = new Tienda($db);
$tituloModel = new Titulo($db);

$titulos = $tituloModel->getAll();

// Libros destacados: los más vendidos primero
$destacados = $titulos;
usort($destacados, fn($a, $b) => (int) $b['total_ventas'] <=> (int) $a['total_ventas']);
$destacados = array_slice($destacados, 0, 6);

$estadisticas = [
    ['Libros',          count($titulos),                                                       'bi-book'],
    ['Tiendas',         $tiendaModel->count(),                                                  'bi-shop'],
    ['Editoriales',     count($tituloModel->getPublicadores()),                                 'bi-building'],
    ['Libros vendidos', number_format(array_sum(array_column($titulos, 'total_ventas'))),       'bi-graph-up-arrow'],
];

$base = '';
$pageTitle = 'Inicio';
$activePage = 'inicio';
require_once __DIR__ . '/includes/header.php';
?>

<!-- ===== Hero ===== -->
<section class="page-hero mb-4">
    <div>
        <span class="hero-badge mb-2">Bienvenido a BookManager</span>
        <h1 class="mb-1">Descubre un mundo de <span>historias</span></h1>
        <p class="mb-0">Lee, explora y gestiona los mejores libros de la literatura dominicana desde cualquier lugar.</p>
    </div>
    <a href="views/titulos/index.php" class="btn btn-primary">
        <i class="bi bi-book-half me-2"></i>Explorar Biblioteca<i class="bi bi-arrow-right ms-2"></i>
    </a>
</section>

<!-- ===== Resumen ===== -->
<div class="row g-4 mb-5">
    <?php foreach ($estadisticas as [$label, $valor, $icono]): ?>
        <div class="col-xl-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi <?= $icono ?>"></i></div>
                <div>
                    <div class="stat-label"><?= $label ?></div>
                    <div class="stat-value"><?= $valor ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- ===== Libros destacados ===== -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="section-title">Libros Destacados</h2>
    <a href="views/titulos/index.php" class="link-more">Ver todos <i class="bi bi-arrow-right"></i></a>
</div>

<div class="row g-4 mb-5">
    <?php foreach ($destacados as $t): ?>
        <?php $img = portada($t['id_titulo']); ?>
        <div class="col-xl-4 col-md-6">
            <article class="book-card">
                <div class="book-cover">
                    <?php if ($img): ?>
                        <img src="<?= e($img) ?>" alt="Portada de <?= e($t['titulo']) ?>" loading="lazy">
                    <?php else: ?>
                        <i class="bi bi-book"></i>
                    <?php endif; ?>
                </div>
                <div class="book-info">
                    <h3><?= e($t['titulo']) ?></h3>
                    <div class="book-author"><?= e($t['autor'] ?? 'Autor desconocido') ?></div>
                    <div class="book-meta">
                        <?php if ($t['precio'] !== null): ?>
                            <span class="price">$<?= number_format((float) $t['precio'], 2) ?></span>
                        <?php endif; ?>
                        <span class="tag"><?= e(trim($t['tipo'])) ?></span>
                    </div>
                    <p class="book-desc"><?= e($t['notas'] ?? '') ?></p>
                    <a href="views/titulos/editar.php?id=<?= urlencode($t['id_titulo']) ?>" class="btn btn-primary">
                        <i class="bi bi-book-half me-1"></i>Ver detalles
                    </a>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
    <?php if (empty($destacados)): ?>
        <div class="col-12 text-center text-secondary py-5">Aún no hay libros registrados.</div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>