
$('#tablaUsuarios').DataTable({
    "responsive": true,
    "language": {
        "url": "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
    }
});


$('.nuevo').on('click', function () {
    const elemento = document.getElementById('exampleModalLabel');
    elemento.innerText = 'Nuevo usuario';

    limpiarTodo();
    $('#modalUsuario').modal('show');
});

$('.btn-edit').on('click', function () {
    const elemento = document.getElementById('exampleModalLabel');
    elemento.innerText = 'Editar usuario';
    limpiarTodo();
    const id = $(this).data('id');

    const estado = $(this).data('estado');

    $('#usuActivo').prop('checked', estado == 1);
    $('#edit_id').val(id);
    $('#usuNombre').val($(this).data('name'));
    $('#usuCorreo').val($(this).data('email'));
    $('#usuUsuario').val($(this).data('usuario'));
    $('#usuCampana').val($(this).data('campana'));
    $('#usuRol').val($(this).data('role'));
    $('#modalUsuario').modal('show');
});

//Guardar
$('#formUsuario').on('submit', function (e) {
    e.preventDefault();

    let id = $('#edit_id').val();

    let url = id ? SiteConfig.urlActualizar :
        SiteConfig.urlGuardar;

    $.ajax({
        url: url,
        type: "POST",
        data: $(this).serialize(),
        success: function (resp) {
            if (resp.status === 'success') {
                $('#modalUsuario').modal('hide');
                limpiarTodo();
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: 'Usuario guardado correctamente',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                limpiarTodo();
                Swal.fire('Error', 'No se pudo guardar', 'error');
                $('#modalUsuario').modal('hide');
            }
        },
        error: function (xhr) {
            Swal.fire('Error', xhr.responseJSON?.message || 'Error interno', 'error');
        }
    });
});

function limpiarTodo() {
    $('#formUsuario')[0].reset();
    $('#edit_id').val('');
    $('#usuNombre').val('');
    $('#usuUsuario').val('');
    $('#usuCorreo').val('');
    $('#usuCampana').val('');
    $('#usuRol').val('');
    $('#usuActivo').prop('checked', 0);
};
