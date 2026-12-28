
$('#tablaCuentasMeta').DataTable({
    "responsive": true,
    "language": {
        "url": "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
    }
});


$('.nuevo').on('click', function () {
    const elemento = document.getElementById('modalCuentaMetaLabel');
    elemento.innerText = 'Nueva cuenta';

    limpiarTodo();
    $('#cuentaToken').prop('required', true);
    $('#modalCuentaMeta').modal('show');
});

$('.btn-edit').on('click', function () {
    const elemento = document.getElementById('modalCuentaMetaLabel');
    elemento.innerText = 'Editar cuenta';
    limpiarTodo();

    const id = $(this).data('id');
    const estado = $(this).data('estado');

    $('#cuentaActivo').prop('checked', estado == 1);
    $('#cuenta_id').val(id);
    $('#cuentaNegocio').val($(this).data('business'));
    $('#cuentaAdAccountId').val($(this).data('adaccount'));
    $('#cuentaNombre').val($(this).data('name'));
    $('#cuentaCampana').val($(this).data('campana'));
    $('#cuentaToken').prop('required', false);
    $('#modalCuentaMeta').modal('show');
});

//Guardar
$('#formCuentaMeta').on('submit', function (e) {
    e.preventDefault();

    let id = $('#cuenta_id').val();

    let url = id ? SiteConfig.urlActualizar :
        SiteConfig.urlGuardar;

    $.ajax({
        url: url,
        type: "POST",
        data: $(this).serialize(),
        success: function (resp) {
            if (resp.status === 'success') {
                $('#modalCuentaMeta').modal('hide');
                limpiarTodo();
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: 'Cuenta guardada correctamente',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                limpiarTodo();
                Swal.fire('Error', 'No se pudo guardar', 'error');
                $('#modalCuentaMeta').modal('hide');
            }
        },
        error: function (xhr) {
            Swal.fire('Error', xhr.responseJSON?.message || 'Error interno', 'error');
        }
    });
});

function limpiarTodo() {
    $('#formCuentaMeta')[0].reset();
    $('#cuenta_id').val('');
    $('#cuentaNegocio').val('');
    $('#cuentaAdAccountId').val('');
    $('#cuentaNombre').val('');
    $('#cuentaCampana').val('');
    $('#cuentaToken').val('');
    $('#cuentaActivo').prop('checked', true);
};
