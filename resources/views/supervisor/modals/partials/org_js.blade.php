<script>
(function () {
    function normalizar(t) {
        return (t || '').toString().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
    }

    // as classes d-flex / d-none do Bootstrap usam !important, por isso o display tem de ser forçado
    function mostrar(el, visivel) {
        if (visivel) {
            el.style.removeProperty('display');
        } else {
            el.style.setProperty('display', 'none', 'important');
        }
    }

    window.orgNormalizar = normalizar;
    window.orgMostrar = mostrar;

    function iniciar() {
        // <input data-filtro="#lista"> filtra os elementos .item-busca (data-busca) dentro de #lista
        document.querySelectorAll('[data-filtro]').forEach(function (input) {
            var alvo = document.querySelector(input.dataset.filtro);
            if (!alvo) { return; }
            input.addEventListener('input', function () {
                var termo = normalizar(this.value.trim());
                alvo.querySelectorAll('.item-busca').forEach(function (item) {
                    mostrar(item, (item.dataset.busca || '').indexOf(termo) > -1);
                });
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', iniciar);
    } else {
        iniciar();
    }
})();
</script>
