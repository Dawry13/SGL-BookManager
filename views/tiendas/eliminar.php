<?php
require_once __DIR__ . '/../../includes/init.php';

$tiendaModel = new Tienda($db);
$id = $_GET['id'] ?? '';
$tienda = $tiendaModel->getById($id);

if (!$tienda) {
    setFlash('danger', 'La tienda solicitada no existe.');
    redirigir('index.php');
}

// Ejecución: solo por POST (después de confirmar)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tiendaModel->delete($id);
        setFlash('success', 'Tienda "' . $tienda['nombre_tienda'] . '" eliminada correctamente.');
    } catch (PDOException $e) {
        // Ej. la tienda tiene ventas/descuentos relacionados (llave foránea)
        setFlash('danger', 'No se pudo eliminar la tienda: tiene registros relacionados en otras tablas.');
    }
    redirigir('index.php');
}

$base = '../../';
$pageTitle = 'Eliminar tienda';
$activePage = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>

<h1 class="h3 page-title mb-4"><i class="bi bi-trash me-2"></i>Eliminar tienda</h1>

<div class="card border-start border-danger border-4 mb-4" style="max-width: 640px;">
    <div class="card-body">
        <h5 class="text-danger"><i class="bi bi-exclamation-octagon me-1"></i>¿Seguro que deseas eliminar esta tienda?</h5>
        <p class="text-secondary">Esta acción no se puede deshacer.</p>
        <dl class="row mb-4">
            <dt class="col-sm-4">ID</dt>        <dd class="col-sm-8"><?= e($tienda['id_tienda']) ?></dd>
            <dt class="col-sm-4">Nombre</dt>    <dd class="col-sm-8"><?= e($tienda['nombre_tienda']) ?></dd>
            <dt class="col-sm-4">Dirección</dt> <dd class="col-sm-8"><?= e($tienda['direccion_tienda']) ?></dd>
            <dt class="col-sm-4">Ciudad</dt>    <dd class="col-sm-8"><?= e($tienda['ciudad']) ?> <?= e($tienda['estado']) ?></dd>
        </dl>
        <form method="POST" action="eliminar.php?id=<?= urlencode($id) ?>" class="d-flex gap-2">
            <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i>Sí, eliminar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
