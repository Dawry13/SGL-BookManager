<?php
require_once __DIR__ . '/../../includes/init.php';

$tituloModel = new Titulo($db);
$id = $_GET['id'] ?? '';
$titulo = $tituloModel->getById($id);

if (!$titulo) {
    setFlash('danger', 'El título solicitado no existe.');
    redirigir('index.php');
}

// Ejecución: solo por POST (después de confirmar)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tituloModel->delete($id);
        setFlash('success', 'Título "' . $titulo['titulo'] . '" eliminado correctamente.');
    } catch (PDOException $e) {
        // Ej. el título tiene ventas o autores relacionados (llave foránea)
        setFlash('danger', 'No se pudo eliminar el título: tiene registros relacionados en otras tablas.');
    }
    redirigir('index.php');
}

$base = '../../';
$pageTitle = 'Eliminar título';
$activePage = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>

<h1 class="h3 page-title mb-4"><i class="bi bi-trash me-2"></i>Eliminar título</h1>

<div class="card border-start border-danger border-4 mb-4" style="max-width: 640px;">
    <div class="card-body">
        <h5 class="text-danger"><i class="bi bi-exclamation-octagon me-1"></i>¿Seguro que deseas eliminar este libro?</h5>
        <p class="text-secondary">Esta acción no se puede deshacer.</p>
        <dl class="row mb-4">
            <dt class="col-sm-4">ID</dt>        <dd class="col-sm-8"><?= e($titulo['id_titulo']) ?></dd>
            <dt class="col-sm-4">Título</dt>    <dd class="col-sm-8"><?= e($titulo['titulo']) ?></dd>
            <dt class="col-sm-4">Editorial</dt> <dd class="col-sm-8"><?= e($titulo['nombre_pub'] ?? '—') ?></dd>
            <dt class="col-sm-4">Precio</dt>    <dd class="col-sm-8"><?= $titulo['precio'] !== null ? '$' . number_format((float) $titulo['precio'], 2) : '—' ?></dd>
        </dl>
        <form method="POST" action="eliminar.php?id=<?= urlencode($id) ?>" class="d-flex gap-2">
            <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i>Sí, eliminar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
