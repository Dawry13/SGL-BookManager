<?php
require_once __DIR__ . '/../../includes/init.php';

$tituloModel = new Titulo($db);
$titulos = $tituloModel->getAll();

$base = '../../';
$pageTitle = 'Títulos';
$activePage = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h1 class="h3 page-title mb-0"><i class="bi bi-book me-2"></i>Títulos</h1>
    <a href="crear.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Nuevo título</a>
</div>

<div class="card mb-4">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <h6>Inventario de libros (<?= count($titulos) ?>)</h6>
        <input type="search" class="form-control form-control-sm w-auto" placeholder="Buscar..."
               value="<?= e($_GET['q'] ?? '') ?>" data-filter-table="#tablaTitulos">
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0" id="tablaTitulos">
                <thead>
                    <tr>
                        <th>Portada</th>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Editorial</th>
                        <th class="text-end">Precio</th>
                        <th class="text-end">Ventas</th>
                        <th>Publicación</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($titulos)): ?>
                    <tr><td colspan="9" class="text-center text-secondary py-4">No hay títulos registrados.</td></tr>
                <?php endif; ?>
                <?php foreach ($titulos as $t): ?>
                    <tr>
                        <td>
                            <?php if ($img = portada($t['id_titulo'], $base)): ?>
                                <img src="<?= e($img) ?>" class="thumb-cover" alt="">
                            <?php else: ?>
                                <span class="thumb-cover d-inline-flex align-items-center justify-content-center bg-light text-secondary"><i class="bi bi-book"></i></span>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge text-bg-secondary"><?= e($t['id_titulo']) ?></span></td>
                        <td>
                            <div class="fw-semibold"><?= e($t['titulo']) ?></div>
                            <div class="small text-secondary"><?= e($t['autor'] ?? '') ?></div>
                        </td>
                        <td><span class="badge text-bg-info"><?= e(trim($t['tipo'])) ?></span></td>
                        <td><?= e($t['nombre_pub'] ?? '—') ?></td>
                        <td class="text-end"><?= $t['precio'] !== null ? '$' . number_format((float) $t['precio'], 2) : '—' ?></td>
                        <td class="text-end"><?= $t['total_ventas'] !== null ? number_format((int) $t['total_ventas']) : '—' ?></td>
                        <td><?= e(date('d/m/Y', strtotime($t['fecha_pub']))) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="editar.php?id=<?= urlencode($t['id_titulo']) ?>" class="btn btn-sm btn-warning" title="Editar">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="eliminar.php?id=<?= urlencode($t['id_titulo']) ?>" class="btn btn-sm btn-danger" title="Eliminar">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
