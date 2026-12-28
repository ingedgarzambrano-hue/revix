
const rolUser = document.getElementById("id_rol").value;

const botones = document.querySelectorAll('.btnRol');
if (rolUser == 1 || rolUser == 8) { } else {
    botones.forEach(boton => {
        boton.disabled = true;
        boton.style.display = "none";
    });
};

$('#tablaProducto').DataTable({
    "responsive": true,
    "language": {
        "url": "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
    }
});



$('.nuevo').on('click', function () {
    const elemento = document.getElementById('exampleModalLabel');
    elemento.innerText = 'Nuevo producto';

    const botones = document.querySelectorAll('.btn-guardar');

    botones.forEach(boton => {
        boton.disabled = true;
    });


    limpiarTodo();
    $('#modalProducto').modal('show');
});

$('.btn-edit').on('click', function () {
    const elemento = document.getElementById('exampleModalLabel');
    elemento.innerText = 'Editar venta';

    limpiarTodo();

    const id = $(this).data('id');
    $('#prod_id').val(id);
    const estado = $(this).data('estado');

    $('#prodActivo').prop('checked', estado == 1);
    $('#prodNombre').val($(this).data('name'));
    $('#prodDetalle').val($(this).data('detalle'));
    $('#prodPrecio').val($(this).data('precio'));
    $('#prodComision').val($(this).data('comision'));
    $('#prodCampana').val($(this).data('campana'));
    $('#prodCategoria').val($(this).data('categoria'));
    $('#prodTipo').val($(this).data('tipo'));
    $('#modalProducto').modal('show');
});

//Guardar
$('#formProducto').on('submit', function (e) {
    e.preventDefault();

    let id = $('#prod_id').val();

    let url = id ? SiteConfig.urlActualizar :
        SiteConfig.urlGuardar;

    $.ajax({
        url: url,
        type: "POST",
        data: $(this).serialize(),
        success: function (resp) {
            if (resp.status === 'success') {
                $('#modalProducto').modal('hide');
                limpiarTodo();
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: 'Producto guardado correctamente',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                limpiarTodo();
                Swal.fire('Error', 'No se pudo guardar', 'error');
                $('#modalProducto').modal('hide');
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
        title: '¿Eliminar producto?',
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
                        $('#tablaProducto').DataTable()
                            .row(fila)
                            .remove()
                            .draw();

                        Swal.fire(
                            'Eliminado',
                            'El producto fue eliminado correctamente',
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
    $('#formProducto')[0].reset();
    $('#prod_id').val('');
    $('#prodDetalle').val('');
    $('#prodNombre').val('');
    $('#prodActivo').prop('checked');
    $('#prodPrecio').val('');
    $('#prodComision').val('');
    $('#prodCampana').val('');
    $('#prodCategoria').val('');
    $('#prodTipo').val('');
};
