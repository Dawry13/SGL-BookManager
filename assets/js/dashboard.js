document.addEventListener('DOMContentLoaded', () => {
    // Filtro rápido de tablas: <input data-filter-table="#idTabla">
    document.querySelectorAll('[data-filter-table]').forEach(input => {
        const tabla = document.querySelector(input.dataset.filterTable);
        if (!tabla) return;
        const filtrar = () => {
            const texto = input.value.toLowerCase();
            tabla.querySelectorAll('tbody tr').forEach(fila => {
                fila.style.display = fila.textContent.toLowerCase().includes(texto) ? '' : 'none';
            });
        };
        input.addEventListener('input', filtrar);
        if (input.value) filtrar();
    });
});
