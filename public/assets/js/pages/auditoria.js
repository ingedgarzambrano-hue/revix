(function () {
    'use strict';
    var form = document.getElementById('formAuditoria');
    var bar = document.getElementById('scoreBar');
    if (!form || !bar) return;

    document.body.classList.add('con-barra');

    var total = Number(bar.getAttribute('data-total'));
    var niveles = bar.getAttribute('data-niveles').split(';').map(function (x) {
        var p = x.split('|');
        return { min: Number(p[0]), n: p[1], c: p[2] };
    }).sort(function (a, b) { return b.min - a.min; });

    var fmt = function (x) {
        return (Math.round(x * 10) / 10).toString().replace('.', ',') + '%';
    };

    var nivel = function (s) {
        for (var i = 0; i < niveles.length; i++) {
            if (s + 1e-9 >= niveles[i].min) return niveles[i];
        }
        return niveles[niveles.length - 1];
    };

    function marcados() {
        return form.querySelectorAll('input[type=radio]:checked');
    }

    function actualizar() {
        var sel = marcados(), s = 0;
        sel.forEach(function (r) {
            s += Number(r.getAttribute('data-w')) * Number(r.getAttribute('data-f'));
        });
        s = Math.round(s * 100) / 100;

        document.getElementById('scoreN').textContent = sel.length ? fmt(s) : '0%';
        var badge = document.getElementById('lvlN');
        badge.className = 'lvl-pill mr-3';

        if (sel.length === total) {
            var l = nivel(s);
            badge.textContent = l.n;
            badge.classList.add('n-' + l.c);
        } else {
            badge.textContent = 'Sin calificar';
        }
        document.getElementById('prog').textContent = sel.length + ' de ' + total + ' criterios evaluados';
    }

    form.addEventListener('change', function (e) {
        if (e.target.type === 'radio') {
            var st = document.getElementById('s_' + e.target.getAttribute('data-etapa'));
            if (st) st.classList.remove('missing');
            actualizar();
        }
    });

    form.addEventListener('submit', function (e) {
        var faltan = [];
        var val = function (n) {
            var x = form.querySelector('[name="' + n + '"]');
            return x ? x.value.trim() : '';
        };

        if (!val('asesor')) faltan.push('Asesor evaluado');
        if (!val('cuenta')) faltan.push('Número de cuenta');
        if (!val('fecha')) faltan.push('Fecha de auditoría');

        form.querySelectorAll('.stage-card').forEach(function (st) {
            var grupos = {};
            st.querySelectorAll('input[type=radio]').forEach(function (r) {
                grupos[r.name] = grupos[r.name] || r.checked;
            });
            var completa = Object.keys(grupos).every(function (k) { return grupos[k]; });
            st.classList.toggle('missing', !completa);
            if (!completa) faltan.push('Etapa ' + st.getAttribute('data-nombre'));
        });

        if (faltan.length) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Faltan datos por completar',
                html: '<div class="text-left small">Por favor completa:<br>• ' + faltan.join('<br>• ') + '</div>'
            });
            return;
        }

        var btn = document.getElementById('btnEnviar');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Guardando…';
    });

    actualizar();
})();