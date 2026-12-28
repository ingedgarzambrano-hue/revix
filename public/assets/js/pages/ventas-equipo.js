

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


if (rolUser == 1 || rolUser == 8 || rolUser == 7 || rolUser == 6) {
    let caja = document.getElementById("resultado")
    caja.disabled = false;
} else {
    let caja = document.getElementById("resultado")
    caja.disabled = true;
};

$('#tablaVentas').DataTable({
    "responsive": true,
    "language": {
        "url": "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
    }
});

$('.nuevo').on('click', function () {
    const elemento = document.getElementById('exampleModalLabel');
    elemento.innerText = 'Nueva venta de equipo';
    let caja = document.getElementById("asesor")
    caja.disabled = true;

    limpiarTodo();
    $('#modalVenta').modal('show');
});

$('.btn-edit').on('click', function () {
    const elemento = document.getElementById('exampleModalLabel');
    elemento.innerText = 'Editar registro de venta';
    let caja = document.getElementById("asesor")
    caja.disabled = false;

    limpiarTodo();

    const id = $(this).data('id');

    // Llenar los campos del modal
    $('#id_venta_equipo').val(id);
    $('#edit_cliente').val($(this).data('cliente'));
    $('#identificacion').val($(this).data('identificacion'));
    $('#cuenta_cedula').val($(this).data('cuenta_cedula'));
    $('#reporte_riesgo').val($(this).data('reporte-riesgo'));
    $('#quincena').val($(this).data('quincena'));
    $('#fecha_venta').val($(this).data('fecha-venta'));
    $('#asesor').val($(this).data('asesor-venta'));
    $('#numero_orden').val($(this).data('numero-orden'));
    $('#correo').val($(this).data('correo'));
    $('#celular_llamada').val($(this).data('celular-llamada'));
    $('#celular_chat').val($(this).data('celular-chat'));
    $('#codigo').val($(this).data('codigo'));
    $('#municipio').val($(this).data('municipio'));
    $('#direccionSIM').val($(this).data('diresim'));
    $('#barrio').val($(this).data('barrio'));
    $('#modelo').val($(this).data('modelo'));
    $('#departamento').val($(this).data('departamento'));
    $('#internet').val($(this).data('internet'));
    $('#cuota_inicial').val($(this).data('cuota'));
    $('#resultado').val($(this).data('resultado'));
    $('#observacion').val($(this).data('observacion'));
    $('#referido').val($(this).data('referido'));
    $('#fecha_gestion').val($(this).data('fecha-gestion'));
    $('#financiado').val($(this).data('financiado'));
    $('#equipo').val($(this).data('equipo'));


    // Mostrar el modal
    $('#modalVenta').modal('show');
});

//Guardar
$('#formVenta').on('submit', function (e) {
    e.preventDefault();
    let id = $('#id_venta_equipo').val();

    let url = id ? SiteConfig.urlActualizar :
        SiteConfig.urlGuardar;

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
    $('#cuenta_cedula').val('');
    $('#id_venta_equipo').val('');
    $('#edit_cliente').val('');
    $('#fecha_venta').val('');
    $('#identificacion').val('');
    $('#asesor').val('');
    $('#numero_orden').val('');
    $('#correo').val('');
    $('#celular_llamada').val('');
    $('#celular_chat').val('');
    $('#codigo').val('');
    $('#municipio').val('');
    $('#direccionSIM').val('');
    $('#barrio').val('');
    $('#modelo').val('');
    $('#departamento').val('');
    $('#financiado').val('');
    $('#reporte_riesgo').val('');
    $('#cuota_inicial').val('');
    $('#resultado').val('');
    $('#observacion').val('');
    $('#observacionEkia').val('');
    $('#observacionBack').val('');
    $('#referido').val('');
    $('#fecha_gestion').val('');
    $('#quincena').val('');

};