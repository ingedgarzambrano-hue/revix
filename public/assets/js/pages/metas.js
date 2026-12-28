
$('#btnFiltrar').on('click', function () {
    const mes = $('#filtroMes').val();
    const ano = $('#filtroAno').val();

    let params = [];
    if (mes) params.push('mes=' + encodeURIComponent(mes));
    if (ano) params.push('ano=' + encodeURIComponent(ano));

    window.location.href = SiteConfig.urlIndex + (params.length ? '?' + params.join('&') : '');
});

$('#tablaMeta').DataTable({
    "responsive": true,
    "language": {
        "url": "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
    }
});



$('.nuevo').on('click', function () {
    limpiarTodo();
    $('#modalMeta').modal('show');
});

$('.btn-edit').on('click', function () {
    const id = $(this).data('id');
    $('#meta_id').val(id);
    $('#metaNombre').val($(this).data('agente'));
    $('#metaMes').val($(this).data('mes'));
    $('#metaAno').val($(this).data('ano'));
    $('#metaDia').val($(this).data('diaria'));
    $('#metaMensual').val($(this).data('mensual'));
    $('#metaGross').val($(this).data('gross'));
    $('#metaEquipo').val($(this).data('equipo'));
    $('#metaMonto').val($(this).data('monto'));
    $('#metaDias').val($(this).data('dias'));
    $('#modalMeta').modal('show');
});

//Guardar
$('#formMeta').on('submit', function (e) {
    e.preventDefault();

    let id = $('#meta_id').val();

    let url = id ? SiteConfig.urlActualizar :
        SiteConfig.urlGuardar;

    $.ajax({
        url: url,
        type: "POST",
        data: $(this).serialize(),
        success: function (resp) {
            if (resp = 'ok') {
                $('#modalMeta').modal('hide');
                limpiarTodo();
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: 'Meta guardado correctamente',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                limpiarTodo();
                Swal.fire('Error', 'No se pudo guardar', 'error');
                $('#modalMeta').modal('hide');
            }


        }
    });
});

//Guardar meta proyección
$('#formMetaProyeccion').on('submit', function (e) {
    e.preventDefault();

    $.ajax({
        url: SiteConfig.urlGuardarProyeccion,
        type: "POST",
        data: $(this).serialize(),
        success: function (resp) {
            if (resp.status === 'success') {
                $('#modalMetaProyeccion').modal('hide');
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: 'Meta proyección guardada correctamente',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Error', resp.message || 'No se pudo guardar', 'error');
            }
        },
        error: function (xhr) {
            Swal.fire('Error', xhr.responseJSON?.message || 'No se pudo guardar', 'error');
        }
    });
});

$('.btn-delete').on('click', function () {
    const id = $(this).data('id');
    let fila = $(this).closest('tr');

    Swal.fire({
        title: '¿Eliminar meta?',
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
                        $('#tablaMeta').DataTable()
                            .row(fila)
                            .remove()
                            .draw();

                        Swal.fire(
                            'Eliminado',
                            'La meta fue eliminado correctamente',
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
    $('#formMeta')[0].reset();
    $('#meta_id').val('');
    $('#metaNombre').val('');
    $('#metaMes').val('');
    $('#metaAno').val('');
    $('#metaDia').val('');
    $('#metaMensual').val('');
    $('#metaMonto').val('');
};
