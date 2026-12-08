
document.addEventListener('DOMContentLoaded', function () {
    var selectCategoria = document.getElementById('categoria');
    var selectSubcategoria = document.getElementById('subcategoria');

    if (!selectCategoria || !selectSubcategoria) {
        return;
    }

    function filtrarSubcategorias() {
        var categoriaElegida = selectCategoria.value;
        var quedaSeleccionadaVisible = false;

        Array.prototype.forEach.call(selectSubcategoria.options, function (opcion) {
            if (opcion.value === '0') {
                return; // "Todas" siempre visible
            }
            var pertenece = (categoriaElegida === '0' || opcion.dataset.categoria === categoriaElegida);
            opcion.hidden = !pertenece;
            if (pertenece && opcion.selected) {
                quedaSeleccionadaVisible = true;
            }
        });

        // Si la subcategoría que estaba elegida ya no corresponde, se vuelve a "Todas"
        if (!quedaSeleccionadaVisible) {
            selectSubcategoria.value = '0';
        }

        Array.prototype.forEach.call(selectSubcategoria.querySelectorAll('optgroup'), function (grupo) {
            var tieneVisibles = Array.prototype.some.call(
                grupo.querySelectorAll('option'),
                function (opcion) { return !opcion.hidden; }
            );
            grupo.hidden = !tieneVisibles;
        });
    }

    selectCategoria.addEventListener('change', filtrarSubcategorias);
    filtrarSubcategorias(); // al cargar la página, por si venía filtrada desde la URL
});