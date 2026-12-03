<?php if (!empty($errores)): ?>
    <div class="alert alert-danger">
        <strong><i class="bi bi-exclamation-triangle me-1"></i>Corrige los siguientes errores:</strong>
        <ul class="mb-0 mt-2">
            <?php foreach ($errores as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
