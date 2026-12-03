<?php
require_once __DIR__ . '/../../includes/init.php';

$tituloModel = new Titulo($db);
$publicadores = $tituloModel->getPublicadores();
$errores = [];
$titulo = [];
$esNuevo = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST;
    $errores = $tituloModel->validar($_POST, true);

    if (empty($errores)) {
        try {
            $tituloModel->create($_POST);
            setFlash('success', 'Título creado correctamente.');
            redirigir('index.php');
        } catch (PDOException $e) {
            $errores[] = 'Error al guardar: ' . $e->getMessage();
        }
    }
}

$base = '../../';
$pageTitle = 'Nuevo título';
$activePage = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>

<h1 class="h3 page-title mb-4"><i class="bi bi-plus-circle me-2"></i>Nuevo título</h1>

<div class="card mb-4">
    <div class="card-header py-3"><h6>Datos del libro</h6></div>
    <div class="card-body">
        <?php require __DIR__ . '/../../includes/errores.php'; ?>
        <form method="POST" action="crear.php" novalidate>
            <?php require __DIR__ . '/_form.php'; ?>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Guardar</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
