

$('#tablaRol').DataTable({
    "responsive": true,
    "language": {
        "url": "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
    }
});

$('.nuevo').on('click', function () {
    limpiarTodo();
    $('#modalRol').modal('show');
});

$('.btn-edit').on('click', function () {
    const id = $(this).data('id');
    $('#rol_id').val(id);
    $('#rolNombre').val($(this).data('name'));
    $('#modalRol').modal('show');
});

//Guardar
$('#formlRol').on('submit', function (e) {
    e.preventDefault();

    let id = $('#rol_id').val();

    let url = id ? SiteConfig.urlActualizar :
        SiteConfig.urlGuardar;

    $.ajax({
        url: url,
        type: "POST",
        data: $(this).serialize(),
        success: function (resp) {
            if (resp = 'ok') {
                $('#modalRol').modal('hide');
                //location.reload();
            } else {
                alert("Error al guardar el rol")
                $('#modalRol').modal('hide');
            }


        }
    });
});

function limpiarTodo() {
    $('#formlRol')[0].reset();
    $('#rol_id').val('');
    $('#rolNombre').val('');
};
