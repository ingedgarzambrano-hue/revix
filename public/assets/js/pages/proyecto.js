
$('#tablaProyecto').DataTable({
    "responsive": true,
    "language": {
        "url": "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
    }
});


$('.nuevo').on('click', function () {
    limpiarTodo();
    $('#modalProyecto').modal('show');
});

$('.btn-edit').on('click', function () {
    const id = $(this).data('id');
    $('#pro_id').val(id);
    const estado = $(this).data('estado');

    $('#proActivo').prop('checked', estado == 1);
    $('#proNombre').val($(this).data('name'));
    $('#pronit').val($(this).data('nit'));
    $('#proCreacion').val($(this).data('creacion'));
    $('#modalProyecto').modal('show');
});

//Guardar
$('#formProyecto').on('submit', function (e) {
    e.preventDefault();

    let id = $('#pro_id').val();

    let url = id ? SiteConfig.urlActualizar :
        SiteConfig.urlGuardar;

    $.ajax({
        url: url,
        type: "POST",
        data: $(this).serialize(),
        success: function (resp) {
            if (resp = 'ok') {
                $('#modalProyecto').modal('hide');
                limpiarTodo();
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: 'Proyecto guardado correctamente',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                limpiarTodo();
                Swal.fire('Error', 'No se pudo guardar', 'error');
                $('#modalProyecto').modal('hide');
            }


        }
    });
});

$('.btn-delete').on('click', function () {
    const id = $(this).data('id');
    let fila = $(this).closest('tr');

    Swal.fire({
        title: '¿Eliminar Proyecto?',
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
                        $('#tablaProyecto').DataTable()
                            .row(fila)
                            .remove()
                            .draw();

                        Swal.fire(
                            'Eliminado',
                            'El Proyecto fue eliminado correctamente',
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
    $('#formProyecto')[0].reset();
    $('#pro_id').val('');
    $('#proNombre').val('');
    $('#pronit').val('');
    $('#proCreacion').val('');
};
