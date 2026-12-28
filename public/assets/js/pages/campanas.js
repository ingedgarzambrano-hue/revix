
$('#tablaRol').DataTable({
    "responsive": true,
    "language": {
        "url": "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
    }
});

$('.nuevo').on('click', function () {
    limpiarTodo();
    $('#modalCampana').modal('show');
});

$('.btn-edit').on('click', function () {
    const id = $(this).data('id');
    const estado = $(this).data('estado');
    $('#campanaActivo').prop('checked', estado == 1);
    $('#camp_id').val(id);
    $('#campanaNombre').val($(this).data('name'));
    $('#campanaProducto').val($(this).data('producto'));
    $('#campanaFechaIni').val($(this).data('ini'));
    $('#campanaFechaFin').val($(this).data('fin'));
    $('#campanaEmpresa').val($(this).data('empresa'));

    $('#modalCampana').modal('show');
});

//Guardar
$('#formCampana').on('submit', function (e) {
    e.preventDefault();

    let id = $('#camp_id').val();

    let url = id ? SiteConfig.urlActualizar :
        SiteConfig.urlGuardar;

    $.ajax({
        url: url,
        type: "POST",
        data: $(this).serialize(),
        success: function (resp) {
            if (resp = 'ok') {
                $('#modalCampana').modal('hide');
                //location.reload();
            } else {
                alert("Error al guardar el rol")
                $('#modalCampana').modal('hide');
            }


        }
    });
});

function limpiarTodo() {
    $('#formCampana')[0].reset();
    $('#camp_id').val('');
    $('#campanaNombre').val('');
    $('#campanaProducto').val('');
    $('#campanaFechaIni').val('');
    $('#campanaFechaFin').val('');
    $('#campanaEmpresa').val('');
};