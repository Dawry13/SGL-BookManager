<?php
require_once __DIR__ . '/../../includes/init.php';

$tiendaModel = new Tienda($db);
$tiendas = $tiendaModel->getAll();

$ciudades = array_unique(array_filter(array_column($tiendas, 'ciudad')));
$estados  = array_unique(array_filter(array_column($tiendas, 'estado')));
sort($estados);

// Colores para el avatar de cada tienda
$colores = ['#1a73e8', '#7c3aed', '#0d9488', '#ea580c', '#db2777', '#0891b2'];

$base = '../../';
$pageTitle = 'Tiendas';
$activePage = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>

<!-- ===== Encabezado ===== -->
<div class="page-hero mb-4">
    <div>
        <span class="hero-badge mb-2">Red de distribución</span>
        <h1 class="mb-1">Nuestras <span>Tiendas</span></h1>
        <p class="mb-0">Librerías donde se distribuyen los títulos de BookManager.</p>
    </div>
    <a href="crear.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Nueva tienda</a>
</div>

<!-- ===== Resumen ===== -->
<div class="row g-4 mb-4">
    <?php foreach ([['Tiendas', count($tiendas), 'bi-shop'], ['Ciudades', count($ciudades), 'bi-geo-alt'], ['Estados', count($estados), 'bi-map']] as [$label, $valor, $icono]): ?>
        <div class="col-md-4">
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

<!-- ===== Filtros ===== -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <h2 class="section-title">Listado de tiendas</h2>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <div class="filter-chips" id="filtroEstado">
            <button type="button" class="chip active" data-estado="">Todos</button>
            <?php foreach ($estados as $estado): ?>
                <button type="button" class="chip" data-estado="<?= e($estado) ?>"><?= e($estado) ?></button>
            <?php endforeach; ?>
        </div>
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="search" placeholder="Buscar tienda o ciudad..." aria-label="Buscar tienda" id="buscarTienda">
        </div>
    </div>
</div>

<div class="row g-4" id="gridTiendas">
    <?php foreach ($tiendas as $i => $t): ?>
        <?php
        $nombre = (string) $t['nombre_tienda'];
        $palabras = preg_split('/\s+/', trim(preg_replace('/[^\p{L}\p{N}\s]/u', '', $nombre)));
        $iniciales = mb_strtoupper(mb_substr($palabras[0] ?? '', 0, 1) . mb_substr($palabras[1] ?? '', 0, 1));
        $ubicacion = trim(implode(', ', array_filter([$t['ciudad'], $t['estado']])) . ' ' . ($t['cod_postal'] ?? ''));
        ?>
        <div class="col-xl-4 col-md-6" data-store data-estado="<?= e($t['estado']) ?>">
            <article class="store-card">
                <div class="d-flex align-items-start gap-3">
                    <div class="store-avatar" style="--c: <?= $colores[$i % count($colores)] ?>"><?= e($iniciales) ?></div>
                    <div class="flex-grow-1 min-w-0">
                        <h3><?= e($nombre) ?></h3>
                        <span class="store-id">#<?= e($t['id_tienda']) ?></span>
                    </div>
                </div>

                <ul class="store-details">
                    <li><i class="bi bi-geo-alt"></i><?= e($t['direccion_tienda'] ?: 'Sin dirección') ?></li>
                    <li><i class="bi bi-buildings"></i><?= e($ubicacion !== '' ? $ubicacion : '—') ?></li>
                </ul>

                <div class="store-actions">
                    <a href="editar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-light-primary">
                        <i class="bi bi-pencil-square me-1"></i>Editar
                    </a>
                    <a href="eliminar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-light-danger" title="Eliminar">
                        <i class="bi bi-trash"></i>
                    </a>
                </div>
            </article>
        </div>
    <?php endforeach; ?>

    <div class="col-12 empty-state <?= empty($tiendas) ? '' : 'd-none' ?>" id="sinResultados">
        <i class="bi bi-shop"></i>
        <p class="mb-0"><?= empty($tiendas) ? 'No hay tiendas registradas.' : 'Ninguna tienda coincide con la búsqueda.' ?></p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const buscador = document.getElementById('buscarTienda');
    const chips = document.querySelectorAll('#filtroEstado .chip');
    const tarjetas = document.querySelectorAll('[data-store]');
    const vacio = document.getElementById('sinResultados');
    let estado = '';

    const filtrar = () => {
        const texto = buscador.value.toLowerCase();
        let visibles = 0;
        tarjetas.forEach(t => {
            const ok = t.textContent.toLowerCase().includes(texto) && (!estado || t.dataset.estado === estado);
            t.classList.toggle('d-none', !ok);
            if (ok) visibles++;
        });
        if (tarjetas.length) vacio.classList.toggle('d-none', visibles > 0);
    };

    buscador.addEventListener('input', filtrar);
    chips.forEach(chip => chip.addEventListener('click', () => {
        chips.forEach(c => c.classList.remove('active'));
        chip.classList.add('active');
        estado = chip.dataset.estado;
        filtrar();
    }));
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
