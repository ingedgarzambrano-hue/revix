$('#nip').on('input', function () {
    this.value = this.value.replace(/\D/g, '').slice(0, 5);
});

$('.celular-numerico').on('input', function () {
    this.value = this.value.replace(/\D/g, '').slice(0, 10);
});

$('#btnFiltrar').on('click', function () {
    const ini = $('#fecha_inicio').val();
    const fin = $('#fecha_fin').val();
    window.location.href = SiteConfig.urlVentas + '?fecha_inicio=' + ini + '&fecha_fin=' + fin;
});

$('#modalBuscar').on('show.bs.modal', function () {
    $('#formBuscarVenta')[0].reset();
    $('#tablaBuscarResultados').addClass('d-none').find('tbody').empty();
    $('#buscarSinResultados').addClass('d-none');
});

$('#formBuscarVenta').on('submit', function (e) {
    e.preventDefault();

    const termino = $('#buscar_termino').val().trim();
    if (!termino) {
        return;
    }

    const $btn = $('#btnBuscarVenta');
    const textoOriginal = $btn.text();
    $btn.prop('disabled', true).text('Buscando...');

    $.ajax({
        url: SiteConfig.urlBuscarVenta,
        type: 'POST',
        data: {
            termino: termino
        },
        dataType: 'json',
        success: function (resultados) {
            const $tabla = $('#tablaBuscarResultados');
            const $tbody = $tabla.find('tbody');
            const $sinResultados = $('#buscarSinResultados');

            $tbody.empty();

            if (!resultados || resultados.length === 0) {
                $tabla.addClass('d-none');
                $sinResultados.removeClass('d-none');
                return;
            }

            $sinResultados.addClass('d-none');

            resultados.forEach(function (v) {
                $tbody.append(
                    '<tr>' +
                    '<td>' + (v.cliente || '') + '</td>' +
                    '<td>' + (v.identificacion || '') + '</td>' +
                    '<td>' + (v.celular_migrado || '') + '</td>' +
                    '<td>' + (v.numero_orden || '') + '</td>' +
                    '<td>' + (v.agente || '') + '</td>' +
                    '</tr>'
                );
            });

            $tabla.removeClass('d-none');
        },
        error: function () {
            Swal.fire('Error', 'No se pudo realizar la búsqueda', 'error');
        },
        complete: function () {
            $btn.prop('disabled', false).text(textoOriginal);
        }
    });
});

const rolUser = document.getElementById("id_rol").value;

const botones = document.querySelectorAll('.slAgente');
if (rolUser == 1 || rolUser == 8) { } else {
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


$('#tablaVentas').DataTable({
    "responsive": true,
    "language": {
        "url": "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
    },
    "columnDefs": [{
        "targets": 4,
        "render": function (data, type, row) {

            if (data === null || data.trim() === "") {
                return '<span class="badge badge-warning" style="padding: 5px 10px;">' +
                    '<i class="fas fa-exclamation-triangle"></i> Sin Estado </span>';
            }
            if (data == 'Reject' || data == "ABD Reject") {
                return '<span class="badge badge-danger" style="padding: 5px 10px;">' +
                    '<i class="fas fa-exclamation-triangle"></i> ' + data + ' </span>';
            }
            return data;
        }
    }, {
        "targets": 11,
        "createdCell": function (td, cellData, rowData, row, col) {
            let valorColumna3 = rowData[3];
            if (valorColumna3 == 0 || valorColumna3 === null || valorColumna3.toString().trim() === "") {
                if (cellData === "Portabilidad E-sim") {
                    $(td).css({
                        'background-color': '#ffc107', // Amarillo de advertencia (Bootstrap Warning)
                        'color': '#000',               // Texto negro para contraste
                        'font-weight': 'bold',
                        'border': '1px solid #e0a800'
                    });
                }
            }
        }
    }]
});


$('.nuevo').on('click', function () {
    const elemento = document.getElementById('exampleModalLabel');
    elemento.innerText = 'Nueva venta';
    let caja = document.getElementById("asesor")
    caja.disabled = true;

    limpiarTodo();
    cargarProductos(0);

    const hoy = new Date();
    const fechaHoy =
        hoy.getFullYear() + '-' +
        String(hoy.getMonth() + 1).padStart(2, '0') + '-' +
        String(hoy.getDate()).padStart(2, '0');


    $('#fecha_venta').val(fechaHoy);
    $('#modalVenta').modal('show');
});

$('.btn-edit').on('click', function () {
    const elemento = document.getElementById('exampleModalLabel');
    elemento.innerText = 'Editar registro de venta';
    let caja = document.getElementById("asesor")
    caja.disabled = false;

    limpiarTodo();
    let productoId = $(this).data('tipo-plan');
    cargarProductos(productoId);
    const id = $(this).data('id');

    // Llenar los campos del modal
    $('#id_venta').val(id);
    $('#edit_cliente').val($(this).data('cliente'));
    $('#tipo_documento').val($(this).data('tipodocumento'));
    $('#identificacion').val($(this).data('identificacion'));
    $('#expedicion').val($(this).data('expedicion'));
    $('#fecha_venta').val($(this).data('fechaventa'));
    $('#sexo').val($(this).data('sexo'));

    $('#asesor').val($(this).data('asesor-venta'));
    $('#numero_orden').val($(this).data('numero-orden'));
    $('#correo').val($(this).data('correo'));
    $('#celular_llamada').val($(this).data('celular-llamada'));
    $('#celular_adicional').val($(this).data('telefono'));
    $('#celular_portado').val($(this).data('celular-migrado'));
    $('#nip').val($(this).data('nip'));
    $('#fecha_vencimiento').val($(this).data('fecha-vencimiento'));
    $('#ventaMunicipio').val($(this).data('municipio'));
    $('#direccionSIM').val($(this).data('diresim'));
    $('#ventaBarrio').val($(this).data('barrio'));
    $('#modelo').val($(this).data('modelo'));
    $('#departamento').val($(this).data('departamento'));
    $('#tipo_venta').val($(this).data('tipo-venta'));
    $('#tipo_plan').val($(this).data('tipo-plan'));
    $('#operador_anterior').val($(this).data('opeante'));
    $('#modalidad_portar').val($(this).data('modalidad'));
    $('#numero_caso').val($(this).data('numero-caso'));
    $('#ofrecio_equipo').val($(this).data('ofrecio-equipo'));
    $('#resumen_plan').val($(this).data('resumen-plan'));
    $('#observacion').val($(this).data('observacion'));
    $('#observacionEkia').val($(this).data('observacionekia'));
    $('#observacionBack').val($(this).data('observacionback'));
    $('#referido').val($(this).data('referido'));
    $('#fecha_gestion').val($(this).data('fecha-gestion'));
    $('#tipo_entrega_ekia').val($(this).data('entregaekia'));
    $('#estado_orden_ekia').val($(this).data('estadoordenekia'));
    $('#estado_venta').val($(this).data('estado'));
    $('#estado_orden').val($(this).data('estado-orden'));
    $('#resultado_wa').val($(this).data('resultado-wa'));
    $('#motivo_wa').val($(this).data('motivo-wa'));

    // Mostrar el modal
    $('#modalVenta').modal('show');
});

//Guardar
let guardandoVenta = false;

$('#formVenta').on('submit', function (e) {
    e.preventDefault();

    if (guardandoVenta) {
        return;
    }
    guardandoVenta = true;

    let id = $('#id_venta').val();
    let url = id ? SiteConfig.urlActualizar :
        SiteConfig.urlGuardar;

    const $btnGuardar = $('#btnGuardarVenta');
    const textoOriginal = $btnGuardar.html();
    $btnGuardar.prop('disabled', true).text('Guardando...');

    $.ajax({
        url: url,
        type: "POST",
        data: $(this).serialize(),
        success: function (resp) {
            if (resp.status === 'success') {

                $('#modalVenta').modal('hide');
                limpiarTodo();
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: 'Venta guardado correctamente',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                limpiarTodo();
                Swal.fire('Error', 'No se pudo guardar', 'error');
                $('#modalVenta').modal('hide');
            }
        },
        error: function (xhr) {
            Swal.fire('Error', xhr.responseJSON?.message || 'Error interno', 'error');
        },
        complete: function () {
            guardandoVenta = false;
            $btnGuardar.prop('disabled', false).html(textoOriginal);
        }
    });
});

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

function limpiarTodo() {
    $('#formVenta')[0].reset();
    $('#id_venta').val('');
    $('#edit_cliente').val('');
    $('#tipo_documento').val('');
    $('#identificacion').val('');
    $('#expedicion').val('');
    $('#fecha_venta').val('');
    $('#asesor').val('');
    $('#numero_orden').val('');
    $('#correo').val('');
    $('#celular_portado').val('');
    $('#celular_llamada').val('');
    $('#celular_adicional').val('');
    $('#nip').val('');
    $('#fecha_vencimiento').val('');
    $('#ventaMunicipio').val('');
    $('#direccionSIM').val('');
    $('#ventaBarrio').val('');
    $('#modelo').val('');
    $('#departamento').val('');
    $('#tipo_venta').val('');
    $('#tipo_plan').val('');
    $('#operador_anterior').val('');
    $('#modalidad_portar').val('');
    $('#numero_caso').val('');
    $('#ofrecio_equipo').val('');
    $('#resumen_plan').val('');
    $('#observacion').val('');
    $('#observacionEkia').val('');
    $('#observacionBack').val('');
    $('#referido').val('');
    $('#fecha_gestion').val('');
    $('#tipo_entrega_ekia').val('');
    $('#estado_orden_ekia').val('');
    $('#estado_venta').val('');;
    $('#estado_orden').val('');
    $('#resultado_wa').val('');
    $('#motivo_wa').val('');
};

function cargarProductos(productoId = null) {

    $.ajax({
        url: SiteConfig.urlProducto,
        type: 'POST',
        data: { producto_id: productoId },
        success: function (response) {

            let select = $('#tipo_plan');
            select.empty();
            select.append(`<option value="">Seleccione...</option>`);

            response.forEach(function (p) {

                let selected = (p.id_producto == productoId) ? 'selected' : '';

                let texto = p.nombre;
                if (p.activo == 0) {
                    texto += ' (INACTIVO)';
                }

                select.append(
                    `<option value="${p.id_producto}" ${selected}>
                        ${texto}
                     </option>`
                );
            });
        }
    });
}

