
$('#btnFiltrar').on('click', function () {
    const ini = $('#fecha_inicio').val();
    const fin = $('#fecha_fin').val();
    window.location.href = SiteConfig.urlVentasClaro + '?fecha_inicio=' + ini + '&fecha_fin=' + fin;
});

function fechaHoyISO() {
    const hoy = new Date();
    return hoy.getFullYear() + '-' +
        String(hoy.getMonth() + 1).padStart(2, '0') + '-' +
        String(hoy.getDate()).padStart(2, '0');
}

let currentStep = 1;
const totalSteps = 5;
const rolUser = document.getElementById("id_rol").value;
// Solo Backoffice (7), Admin (1) y Coordinador (8) pueden borrar un archivo ya subido
// (ATDP, validación de identidad, venta digital) sin reemplazarlo.
const puedeBorrarArchivos = (rolUser == 1 || rolUser == 7 || rolUser == 8);

const botones = document.querySelectorAll('.slAgente');
if (rolUser == 5) {
    botones.forEach(boton => {
        boton.disabled = true;
        boton.style.display = "none";
    });
};
const botonesDelete = document.querySelectorAll('.btn-delete');
if (rolUser == 1 || rolUser == 8) { } else {
    botonesDelete.forEach(boton => {
        boton.disabled = true;
        boton.style.display = "none";
    });
};

$('.btn-delete').on('click', function () {
    const id = $(this).data('id');
    let fila = $(this).closest('tr');

    Swal.fire({
        title: '¿Eliminar venta?',
        text: "No podrás revertir esto",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({
                url: SiteConfig.urlEliminar,
                type: "POST",
                data: {
                    id: id,
                    '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                },
                success: function (resp) {

                    if (resp.status === 'ok') {
                        limpiarTodo();
                        $('#tablaVentas').DataTable()
                            .row(fila)
                            .remove()
                            .draw();

                        Swal.fire(
                            'Eliminado',
                            'La venta fue eliminado correctamente',
                            'success'
                        );
                    } else {
                        Swal.fire('Error', 'No se pudo eliminar', 'error');
                        limpiarTodo();
                    }
                }
            });

        }
    });

});

function moveStep(step) {
    if (step > currentStep) {
        let valid = true;
        let correoInvalido = false;
        $(`.step-${currentStep} [required]`).each(function () {
            if ($(this).val() === "" || !this.checkValidity()) {
                $(this).addClass('is-invalid');
                valid = false;
                if (this.id === 'email_cliente' && $(this).val() !== "") {
                    correoInvalido = true;
                }
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        if (!valid) {
            if (correoInvalido) {
                Swal.fire('Atención', 'El correo electrónico ingresado no es válido (ej: nombre@dominio.com)', 'warning');
            } else {
                Swal.fire('Atención', 'Por favor rellena los campos obligatorios (*)', 'warning');
            }
            return false;
        }
    }

    currentStep = step;

    $('.step').addClass('d-none');
    $(`.step-${currentStep}`).removeClass('d-none');

    let progressPercent = (currentStep / totalSteps) * 100;
    $('#form-progress').css('width', progressPercent + '%').text(`Página ${currentStep} de ${totalSteps}`);

    $('#btnPrev').prop('disabled', currentStep === 1);

    if (currentStep === totalSteps) {
        $('#btnNext').addClass('d-none');
        $('#btnSubmit').removeClass('d-none');
    } else {
        $('#btnNext').removeClass('d-none');
        $('#btnSubmit').addClass('d-none');
    }
}

$('#btnNext').click(function () {
    moveStep(currentStep + 1);
});

$('#btnPrev').click(function () {
    moveStep(currentStep - 1);
});

$('#tablaVentas').DataTable({
    "responsive": true,
    "language": {
        "url": "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
    },
    "columnDefs": [{
        "targets": 11,
        "render": function (data, type, row) {
            if (data === null || data.trim() === "") {
                return '<span class="badge badge-warning" style="padding: 5px 10px;">' +
                    '<i class="fas fa-exclamation-triangle"></i> Sin Estado </span>';
            }
            if (data === 'CANCELADO') {
                return '<span class="badge badge-danger" style="padding: 5px 10px;">' +
                    '<i class="fas fa-exclamation-triangle"></i> ' + data + ' </span>';
            }
            return data;
        }
    }]
});

// Guardar / Actualizar
let guardandoVentaClaro = false;

$('#formVentaVodafone').on('submit', function (e) {
    e.preventDefault();

    if (guardandoVentaClaro) {
        return;
    }
    guardandoVentaClaro = true;

    let id = $('#id_venta').val();

    // Inject current products array into the hidden field before serializing
    $('#productos_json').val(JSON.stringify(productos));

    let url = id ? SiteConfig.urlActualizar : SiteConfig.urlGuardar;
    let formData = new FormData(this);

    const $btnSubmit = $('#btnSubmit');
    const textoOriginal = $btnSubmit.html();
    $btnSubmit.prop('disabled', true).text('Guardando...');

    $.ajax({
        url: url,
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (resp) {
            if (resp.status === 'success') {
                limpiarTodo();
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: 'Venta guardada correctamente',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                limpiarTodo();
                Swal.fire('Error', 'No se pudo guardar', 'error');
            }
        },
        error: function (xhr) {
            Swal.fire('Error', xhr.responseJSON?.message || 'Error interno', 'error');
        },
        complete: function () {
            guardandoVentaClaro = false;
            $btnSubmit.prop('disabled', false).html(textoOriginal);
        }
    });
});

$('#btnNuevaVenta').on('click', function () {
    const cardSelector = '#cardFormularioVenta';
    if ($(cardSelector).hasClass('collapsed-card')) {
        $(cardSelector).find('[data-lte-toggle="card-collapse"]').click();
    }
    limpiarTodo();
});

$('.btn-edit').on('click', function () {
    const cardSelector = '#cardFormularioVenta';
    if ($(cardSelector).hasClass('collapsed-card')) {
        $(cardSelector).find('[data-lte-toggle="card-collapse"]').click();
    }

    limpiarTodo();

    const idVenta = $(this).data('id');

    // Step 1
    $('#id_venta').val(idVenta);
    $('#tipo_venta').val($(this).data('tipoventa'));
    $('#fecha_venta').val($(this).data('fecha'));
    $('#id_agente').val($(this).data('asesor'));
    $('#tipo_cliente').val($(this).data('tipocliente'));
    // Step 2
    $('#cliente_nombre').val($(this).data('cliente'));
    $('#tipo_documento').val($(this).data('tipodocumento'));
    $('#fecha_nacimiento').val($(this).data('nacimiento'));
    $('#documento_numero').val($(this).data('identificacion'));
    $('#sexo').val($(this).data('sexo'));
    $('#telefono_grabacion').val($(this).data('telefonograbacion'));
    $('#telefono_1').val($(this).data('telefono1'));
    $('#telefono_2').val($(this).data('telefono2'));
    $('#email_cliente').val($(this).data('correo'));
    // Step 3
    $('#departamento').val($(this).data('departamento'));
    $('#ventaMunicipio').val($(this).data('municipio'));
    $('#direccionClaro').val($(this).data('direccion'));
    $('#ventaBarrio').val($(this).data('barrio'));
    $('#estrato').val($(this).data('estrato'));
    $('#regional').val($(this).data('regional'));
    // Step 5
    $('#fecha_agenda').val($(this).data('fechaagenda'));
    $('#franja').val($(this).data('franja'));
    $('#cuenta').val($(this).data('cuenta'));
    $('#ot').val($(this).data('ot'));
    $('#decodificador').val($(this).data('tipocontrato'));
    $('#referido').val($(this).data('referido'));
    $('#validacion_identidad').val($(this).data('validacion'));
    $('#estado_venta').val($(this).data('estadoventa'));
    $('#observaciones').val($(this).data('observaciones'));
    $('#fecha_instalacion').val($(this).data('fechainstalacion'));
    $('#estado_orden').val($(this).data('estadoorden'));
    $('#subestado_orden').val($(this).data('subestado'));
    $('#motivo_cancelacion').val($(this).data('motivocancelacion'));
    $('#observacion_orden').val($(this).data('observacionorden'));
    const tipoPaqRaw = $(this).data('tipopaquete') || '';
    const tipoPaq = normalizarTipoPaquete(tipoPaqRaw);
    if (tipoPaq) {
        $('#tipoPaquete').val(tipoPaq).trigger('change');
    }
    const pp = parseFloat($(this).data('totalprod')) || 0;
    $('#totalProductos').val(pp > 0 ? formatCurrency(pp) : '$ 0');

    const clienteNombre = $(this).data('cliente') || '';
    const infoPasos = [clienteNombre, tipoPaq].filter(Boolean).join(' - ');
    $('.step-cliente-info').text(infoPasos ? `- ${infoPasos}` : '');

    configurarArchivoEdicion(ARCHIVOS_VENTA.soporte, idVenta, $(this).data('archivo'));
    configurarArchivoEdicion(ARCHIVOS_VENTA.validacion, idVenta, $(this).data('archivovalidacion'));
    configurarArchivoEdicion(ARCHIVOS_VENTA.ventaDigital, idVenta, $(this).data('archivoventadigital'));

    // Load existing products for this venta
    cargarProductosVenta(idVenta);

    moveStep(1);
});

// Los 3 campos de archivo de una venta (ATDP, validación de identidad y venta digital)
// se manejan igual: subir/reemplazar o borrar sin reemplazar.
const ARCHIVOS_VENTA = {
    soporte: { link: '#linkArchivoActual', btn: '#btnBorrarArchivoSoporte', input: '#formFileSm', flag: '#eliminar_archivo_soporte', url: SiteConfig.urlArchivoClaro },
    validacion: { link: '#linkArchivoValidacion', btn: '#btnBorrarArchivoValidacion', input: '#formFileValidacion', flag: '#eliminar_archivo_validacion', url: SiteConfig.urlArchivoValidacion },
    ventaDigital: { link: '#linkArchivoVentaDigital', btn: '#btnBorrarArchivoVentaDigital', input: '#formFileVentaDigital', flag: '#eliminar_archivo_venta_digital', url: SiteConfig.urlArchivoVentaDigital }
};

function configurarArchivoEdicion(cfg, idVenta, archivoActual) {
    $(cfg.flag).val('0');
    $(cfg.input).val('');
    if (archivoActual) {
        $(cfg.link).attr('href', cfg.url + '/' + idVenta).removeClass('d-none');
        $(cfg.btn).toggleClass('d-none', !puedeBorrarArchivos);
    } else {
        $(cfg.link).addClass('d-none').attr('href', '#');
        $(cfg.btn).addClass('d-none');
    }
}

function resetArchivosVenta() {
    Object.values(ARCHIVOS_VENTA).forEach(function (cfg) {
        $(cfg.link).addClass('d-none').attr('href', '#');
        $(cfg.btn).addClass('d-none');
        $(cfg.flag).val('0');
    });
}

Object.values(ARCHIVOS_VENTA).forEach(function (cfg) {
    // Al elegir un archivo nuevo se cancela cualquier borrado pendiente
    $(document).on('change', cfg.input, function () {
        if (this.files && this.files.length) {
            $(cfg.flag).val('0');
        }
    });

    $(document).on('click', cfg.btn, function () {
        if (!puedeBorrarArchivos) {
            return;
        }
        Swal.fire({
            title: '¿Borrar archivo?',
            text: "Se eliminará al guardar los cambios",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, borrar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (!result.isConfirmed) return;
            $(cfg.flag).val('1');
            $(cfg.input).val('');
            $(cfg.link).addClass('d-none').attr('href', '#');
            $(cfg.btn).addClass('d-none');
        });
    });
});

function limpiarTodo() {
    $('#formVentaVodafone')[0].reset();
    resetArchivosVenta();
    $('#id_venta').val('');
    $('#productos_json').val('');
    $('#fecha_venta').val(fechaHoyISO());
    // Step 1
    $('#tipo_venta').val('');
    $('#id_agente').val('');
    $('#tipo_cliente').val('');
    // Step 2
    $('#cliente_nombre').val('');
    $('#tipo_documento').val('');
    $('#fecha_nacimiento').val('');
    $('#documento_numero').val('');
    $('#sexo').val('');
    $('#telefono_grabacion').val('');
    $('#telefono_1').val('');
    $('#telefono_2').val('');
    $('#email_cliente').val('');
    // Step 3
    $('#departamento').val('');
    $('#ventaMunicipio').val('');
    $('#direccionClaro').val('');
    $('#ventaBarrio').val('');
    $('#estrato').val('');
    // Step 5
    $('#fecha_agenda').val('');
    $('#franja').val('');
    $('#cuenta').val('');
    $('#ot').val('');
    $('#regional').val('');
    $('#decodificador').val('');
    $('#referido').val('');
    $('#validacion_identidad').val('');
    $('#estado_venta').val('');
    $('#observaciones').val('');
    $('#fecha_instalacion').val('');
    $('#estado_orden').val('');
    $('#subestado_orden').val('');
    $('#motivo_cancelacion').val('');
    $('#observacion_orden').val('');
    // Reset step 4 product fields
    $('#tipoPaquete').val('');
    $('#grupoSencillo, #grupoDoble, #grupoTriple, #grupoFWA').addClass('d-none');
    $('#btnAgregarContainer').addClass('d-none');
    $('#totalProductos').val('$ 0');
    $('#grupoSencillo select, #grupoDoble select, #grupoTriple select, #grupoFWA select').val('');
    $('#grupoSencillo .adicional-check, #grupoDoble .adicional-check, #grupoTriple .adicional-check').prop('checked', false);
    productos = [];
    dibujarTabla();
    $('.step-cliente-info').text('');
    moveStep(1);
}

const CAT = { internet: 1, tv: 2, telefonia: 3, equipos: 4, adicional: 5 };

// FWA es una sigla: no se puede aplicar el mismo Título/minúsculas que Sencillo/Doble/Triple
// (eso lo convertiría en "Fwa", que no coincide con el <option value="FWA">).
function normalizarTipoPaquete(raw) {
    if (!raw) return '';
    if (raw.toUpperCase() === 'FWA') return 'FWA';
    return raw.charAt(0).toUpperCase() + raw.slice(1).toLowerCase();
}

function cargarPlan(selectId, categoriaId, incluyeNinguno = false) {
    $.ajax({
        url: SiteConfig.urlProductoCategoria,
        type: "POST",
        data: { categoria: categoriaId },
        dataType: "json",
        success: function (response) {
            let $sel = $('#' + selectId);
            $sel.empty();
            $sel.append(incluyeNinguno
                ? '<option value="">Ninguno</option>'
                : '<option value="">Seleccione...</option>');
            response.forEach(function (p) {
                let txt = p.nombre + (p.activo == 0 ? ' (INACTIVO)' : '');
                $sel.append(`<option value="${p.id_producto}">${txt}</option>`);
            });
        }
    });
}

function cargarAdicionales(containerId, catSlots) {
    const $c = $('#' + containerId).empty();
    catSlots.forEach(function (slot) {
        $.ajax({
            url: SiteConfig.urlProductoCategoria,
            type: 'POST',
            data: { categoria: slot.catId },
            dataType: 'json',
            success: function (response) {
                if (!response.length) return;
                let html = `<div class="mb-1 mt-1"><span class="badge badge-secondary">${slot.label}</span></div>`;
                response.forEach(function (p) {
                    const inactivo = p.activo == 0 ? ' <small class="text-muted">(INACTIVO)</small>' : '';
                    html += `
                        <div class="form-check form-check-inline mb-1">
                            <input class="form-check-input adicional-check" type="checkbox"
                                id="chk_${slot.catId}_${p.id_producto}"
                                value="${p.id_producto}"
                                data-cat-id="${slot.catId}"
                                data-cat-label="${slot.label}"
                                data-nombre="${p.nombre}"
                                data-precio="${p.precio || 0}">
                            <label class="form-check-label" for="chk_${slot.catId}_${p.id_producto}">
                                ${p.nombre}${inactivo}
                            </label>
                        </div>`;
                });
                $c.append(html);
            }
        });
    });
}

$('#tipoPaquete').on('change', function () {
    const tipo = $(this).val();
    $('#grupoSencillo, #grupoDoble, #grupoTriple, #grupoFWA').addClass('d-none');
    $('#btnAgregarContainer').addClass('d-none');

    if (!tipo) return;

    const slotsAdicional = [
        { catId: CAT.adicional, label: 'OTT' },
        { catId: CAT.equipos, label: 'Equipos Hogar' }
    ];

    if (tipo === 'Sencillo') {
        $('#grupoSencillo').removeClass('d-none');
        cargarPlan('planInternetS', CAT.internet);
        cargarAdicionales('checkAdicionalS', [{ catId: CAT.adicional, label: 'OTT' }]);
    } else if (tipo === 'Doble') {
        $('#grupoDoble').removeClass('d-none');
        cargarPlan('planInternetD', CAT.internet);
        cargarPlan('planTvD', CAT.tv);
        cargarAdicionales('checkAdicionalD', slotsAdicional);
    } else if (tipo === 'Triple') {
        $('#grupoTriple').removeClass('d-none');
        cargarPlan('planTvT', CAT.tv);
        cargarPlan('planTelefoniaT', CAT.telefonia);
        cargarPlan('planInternetT', CAT.internet);
        cargarAdicionales('checkAdicionalT', slotsAdicional);
    } else if (tipo === 'FWA') {
        $('#grupoFWA').removeClass('d-none');
        cargarPlan('planInternetF', CAT.internet);
    }

    $('#btnAgregarContainer').removeClass('d-none');
});

let productos = [];

function formatCurrency(value) {
    return '$ ' + parseFloat(value || 0).toLocaleString('es-CO', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    });
}

function parsePrecio(str) {
    // "1.500.000,50" → 1500000.50
    return parseFloat((str || '0').replace(/\./g, '').replace(',', '.')) || 0;
}


function cargarProductosVenta(idVenta) {
    $.ajax({
        url: SiteConfig.urlGetProductosVenta,
        type: 'POST',
        data: { id_venta: idVenta },
        dataType: 'json',
        success: function (response) {
            productos = response.map(p => ({
                tipo_paquete: p.tipo_paquete,
                producto_id: p.id_categoria,
                producto: p.producto,
                plan_id: p.id_plan,
                plan: p.plan,
                movimiento: p.movimiento,
                cantidad: p.cantidad,
                precio: p.precio
            }));
            dibujarTabla();

            // Fallback: si tipoPaquete aún no tiene valor (registros sin tipo_paquete en ventas_claro),
            // leerlo del primer producto
            if (!$('#tipoPaquete').val() && response.length > 0) {
                const raw = response[0].tipo_paquete || '';
                const tp = normalizarTipoPaquete(raw);
                if (tp) {
                    $('#tipoPaquete').val(tp).trigger('change');
                }
            }
        }
    });
}

function agregarProducto() {
    const tipo = $('#tipoPaquete').val();
    const movimiento = $('#movimiento').val();
    const cantidad = parseInt($('#cantidad').val()) || 1;

    if (!tipo) {
        Swal.fire('Atención', 'Seleccione un tipo de paquete', 'warning');
        return;
    }

    const configs = {
        sencillo: [
            { catId: CAT.internet, label: 'Internet Hogar', planId: 'planInternetS' },
        ],
        doble: [
            { catId: CAT.internet, label: 'Internet Hogar', planId: 'planInternetD' },
            { catId: CAT.tv, label: 'Televisión Hogar', planId: 'planTvD' },
        ],
        triple: [
            { catId: CAT.tv, label: 'Televisión Hogar', planId: 'planTvT' },
            { catId: CAT.telefonia, label: 'Telefonía Hogar', planId: 'planTelefoniaT' },
            { catId: CAT.internet, label: 'Internet Hogar', planId: 'planInternetT' },
        ],
        fwa: [
            { catId: CAT.internet, label: 'Internet Hogar', planId: 'planInternetF' },
        ]
    };

    const tipoKey = tipo.toLowerCase();
    const slots = configs[tipoKey];
    const grupoId = { sencillo: 'grupoSencillo', doble: 'grupoDoble', triple: 'grupoTriple', fwa: 'grupoFWA' }[tipoKey];

    // Validar selects requeridos
    for (let slot of slots) {
        if (!$('#' + slot.planId).val()) {
            Swal.fire('Atención', `Seleccione un plan para ${slot.label}`, 'warning');
            return;
        }
    }

    // Agregar servicios principales
    for (let slot of slots) {
        productos.push({
            tipo_paquete: tipo,
            producto_id: slot.catId,
            producto: slot.label,
            plan_id: $('#' + slot.planId).val(),
            plan: $('#' + slot.planId + ' option:selected').text(),
            movimiento: movimiento,
            cantidad: cantidad,
            precio: 0
        });
    }

    // Agregar adicionales/equipos marcados con checkbox
    $('#' + grupoId + ' .adicional-check:checked').each(function () {
        productos.push({
            tipo_paquete: tipo,
            producto_id: $(this).data('cat-id'),
            producto: $(this).data('cat-label'),
            plan_id: $(this).val(),
            plan: $(this).data('nombre'),
            movimiento: movimiento,
            cantidad: cantidad,
            precio: parseFloat($(this).data('precio')) || 0
        });
    });

    dibujarTabla();

    // Limpiar selects y checkboxes del grupo activo
    $('#' + grupoId + ' select').val('');
    $('#' + grupoId + ' .adicional-check').prop('checked', false);
}

function dibujarTabla() {
    let html = "";

    productos.forEach((p, index) => {
        html += `
            <tr>
                <td>${p.producto}</td>
                <td>${p.plan}</td>
                <td>${p.movimiento}</td>
                <td>${p.cantidad}</td>
                <td>
                    <button class="btn btn-danger btn-sm" onclick="eliminarProducto(${index})">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });

    $("#tablaProductos tbody").html(html);
}

function eliminarProducto(index) {
    productos.splice(index, 1);
    dibujarTabla();
}

$('#totalProductos').on('input', function () {
    let raw = $(this).val().replace(/[^0-9,]/g, '');
    let commaIdx = raw.indexOf(',');
    if (commaIdx !== -1) {
        raw = raw.slice(0, commaIdx + 1) + raw.slice(commaIdx + 1).replace(/,/g, '');
    }
    let parts = raw.split(',');
    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    $(this).val('$ ' + (parts.length > 1 ? parts[0] + ',' + parts[1] : parts[0]));
});

$('#departamento').on('change', function () {
    const regional = $(this).find('option:selected').data('regional') || '';
    $('#regional').val(regional);
});
