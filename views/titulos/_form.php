<?php
/**
 * Formulario compartido por crear.php y editar.php
 * Variables: $titulo (array con valores), $esNuevo (bool), $publicadores (array)
 */
$fechaValor = !empty($titulo['fecha_pub']) ? date('Y-m-d', strtotime($titulo['fecha_pub'])) : date('Y-m-d');
$tipoActual = trim($titulo['tipo'] ?? '');
?>
<div class="row g-3">
    <div class="col-md-3">
        <label for="id_titulo" class="form-label">ID título <span class="text-danger">*</span></label>
        <input type="text" class="form-control text-uppercase" id="id_titulo" name="id_titulo" maxlength="6"
               value="<?= e($titulo['id_titulo'] ?? '') ?>" <?= $esNuevo ? 'required' : 'readonly' ?>
               placeholder="Ej. BU1032">
        <?php if ($esNuevo): ?><div class="form-text">2 letras + 4 dígitos.</div><?php endif; ?>
    </div>
    <div class="col-md-9">
        <label for="titulo" class="form-label">Título <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="titulo" name="titulo" maxlength="80" required
               value="<?= e($titulo['titulo'] ?? '') ?>">
    </div>

    <div class="col-md-4">
        <label for="tipo" class="form-label">Tipo <span class="text-danger">*</span></label>
        <select class="form-select" id="tipo" name="tipo" required>
            <option value="">-- Seleccione --</option>
            <?php foreach (Titulo::TIPOS as $tipo): ?>
                <option value="<?= e($tipo) ?>" <?= $tipoActual === $tipo ? 'selected' : '' ?>><?= e($tipo) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-8">
        <!-- Reto: <select> de editoriales cargado desde la tabla publicadores -->
        <label for="id_pub" class="form-label">Editorial</label>
        <select class="form-select" id="id_pub" name="id_pub">
            <option value="">-- Sin editorial --</option>
            <?php foreach ($publicadores as $pub): ?>
                <option value="<?= e($pub['id_pub']) ?>" <?= ($titulo['id_pub'] ?? '') === $pub['id_pub'] ? 'selected' : '' ?>>
                    <?= e($pub['nombre_pub']) ?> (<?= e($pub['id_pub']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-3">
        <label for="precio" class="form-label">Precio ($)</label>
        <input type="number" class="form-control" id="precio" name="precio" min="0" step="0.01"
               value="<?= e($titulo['precio'] ?? '') ?>">
    </div>
    <div class="col-md-3">
        <label for="avance" class="form-label">Avance ($)</label>
        <input type="number" class="form-control" id="avance" name="avance" min="0" step="0.01"
               value="<?= e($titulo['avance'] ?? '') ?>">
    </div>
    <div class="col-md-3">
        <label for="total_ventas" class="form-label">Total ventas</label>
        <input type="number" class="form-control" id="total_ventas" name="total_ventas" min="0" step="1"
               value="<?= e($titulo['total_ventas'] ?? '') ?>">
    </div>
    <div class="col-md-3">
        <label for="fecha_pub" class="form-label">Fecha publicación <span class="text-danger">*</span></label>
        <input type="date" class="form-control" id="fecha_pub" name="fecha_pub" required value="<?= e($fechaValor) ?>">
    </div>

    <div class="col-12">
        <label for="notas" class="form-label">Notas</label>
        <textarea class="form-control" id="notas" name="notas" rows="3" maxlength="200"><?= e($titulo['notas'] ?? '') ?></textarea>
    </div>
    <div class="col-12">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="contrato" name="contrato" value="1"
                   <?= !empty($titulo['contrato']) ? 'checked' : '' ?>>
            <label class="form-check-label" for="contrato">Tiene contrato firmado</label>
        </div>
    </div>
</div>
