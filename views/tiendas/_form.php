<?php
/**
 * Formulario compartido por crear.php y editar.php
 * Variables: $tienda (array con valores), $esNuevo (bool)
 */
?>
<div class="row g-3">
    <div class="col-md-3">
        <label for="id_tienda" class="form-label">ID tienda <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="id_tienda" name="id_tienda" maxlength="4"
               value="<?= e($tienda['id_tienda'] ?? '') ?>" <?= $esNuevo ? 'required' : 'readonly' ?>
               placeholder="Ej. 7070">
        <?php if ($esNuevo): ?><div class="form-text">Máximo 4 caracteres.</div><?php endif; ?>
    </div>
    <div class="col-md-9">
        <label for="nombre_tienda" class="form-label">Nombre de la tienda <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="nombre_tienda" name="nombre_tienda" maxlength="40" required
               value="<?= e($tienda['nombre_tienda'] ?? '') ?>">
    </div>
    <div class="col-md-12">
        <label for="direccion_tienda" class="form-label">Dirección</label>
        <input type="text" class="form-control" id="direccion_tienda" name="direccion_tienda" maxlength="40"
               value="<?= e($tienda['direccion_tienda'] ?? '') ?>">
    </div>
    <div class="col-md-6">
        <label for="ciudad" class="form-label">Ciudad</label>
        <input type="text" class="form-control" id="ciudad" name="ciudad" maxlength="20"
               value="<?= e($tienda['ciudad'] ?? '') ?>">
    </div>
    <div class="col-md-3">
        <label for="estado" class="form-label">Estado</label>
        <input type="text" class="form-control text-uppercase" id="estado" name="estado" maxlength="2"
               value="<?= e($tienda['estado'] ?? '') ?>" placeholder="Ej. CA">
    </div>
    <div class="col-md-3">
        <label for="cod_postal" class="form-label">Código postal</label>
        <input type="text" class="form-control" id="cod_postal" name="cod_postal" maxlength="5" pattern="\d{5}"
               value="<?= e($tienda['cod_postal'] ?? '') ?>" placeholder="5 dígitos">
    </div>
</div>
