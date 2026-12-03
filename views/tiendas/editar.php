<?php
require_once __DIR__ . '/../../includes/init.php';

$tiendaModel = new Tienda($db);
$id = $_GET['id'] ?? '';
$tienda = $tiendaModel->getById($id);

if (!$tienda) {
    setFlash('danger', 'La tienda solicitada no existe.');
    redirigir('index.php');
}

$errores = [];
$esNuevo = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // El ID no se puede cambiar: se toma de la URL, no del formulario
    $tienda = array_merge($_POST, ['id_tienda' => $id]);
    $errores = $tiendaModel->validar($tienda, false);

    if (empty($errores)) {
        try {
            $tiendaModel->update($id, $tienda);
            setFlash('success', 'Tienda actualizada correctamente.');
            redirigir('index.php');
        } catch (PDOException $e) {
            $errores[] = 'Error al actualizar: ' . $e->getMessage();
        }
    }
}

$base = '../../';
$pageTitle = 'Editar tienda';
$activePage = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>

<h1 class="h3 page-title mb-4"><i class="bi bi-pencil-square me-2"></i>Editar tienda</h1>

<div class="card mb-4">
    <div class="card-header py-3"><h6>Tienda #<?= e($id) ?></h6></div>
    <div class="card-body">
        <?php require __DIR__ . '/../../includes/errores.php'; ?>
        <form method="POST" action="editar.php?id=<?= urlencode($id) ?>" novalidate>
            <?php require __DIR__ . '/_form.php'; ?>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Actualizar</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
