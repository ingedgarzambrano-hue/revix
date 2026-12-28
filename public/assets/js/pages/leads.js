const hoy = new Date();
const fechaHoy =
    hoy.getFullYear() + '-' +
    String(hoy.getMonth() + 1).padStart(2, '0') + '-' +
    String(hoy.getDate()).padStart(2, '0');

$('#fecha_inicio').val(fechaHoy);
$('#fecha_fin').val(fechaHoy);
$('#dia').val(fechaHoy);

$('#btnFiltrar').on('click', function () {
    tablaMetaAds.ajax.reload();
    //total();
});

$('.nuevo').on('click', function () {
    const elemento = document.getElementById('exampleModalLabel');
    elemento.innerText = 'Nuevo';

    const botones = document.querySelectorAll('.btn-guardar');

    botones.forEach(boton => {
        boton.disabled = true;
    });


    //limpiarTodo();
    $('#modalProducto').modal('show');
});


function total() {
    $.ajax({
        url: SiteConfig.urlTotal,
        type: 'POST',
        data: {
            fecha: $('#fecha').val(),
            id_punto: $('#puntoFiltro').val()
        },
        dataType: 'json',
        success: function (data) {
            console.log("dataaaaa ", data);
            const totalVenta = data.totalVenta[0].total;
            const totalEgreso = data.totalEgreso[0].total;

            if (totalVenta !== totalVenta || totalVenta == null || totalVenta == undefined || totalVenta == Infinity) {
                totalVenta = 0;
            }

            if (totalEgreso !== totalEgreso || totalEgreso == null || totalEgreso == undefined || totalEgreso == Infinity) {
                totalEgreso = 0;
            }

            const totalIngreso = (totalVenta - totalEgreso);

            if (totalIngreso !== totalIngreso || totalIngreso == null || totalIngreso == undefined || totalIngreso == Infinity) {
                totalIngreso = 0;
            }

            document.getElementById('totalFactura').innerText = formatCOP(totalVenta);
            document.getElementById('totalEgreso').innerText = formatCOP(totalEgreso);
            document.getElementById('totalIngresado').innerText = formatCOP(totalIngreso);
            /*$.each(data, function (index, barrio) {
                //$selectBarrio.append(new Option(barrio.barrio, barrio.id_barrio));
            });*/
        }
    });

};

let tablaMetaAds = $('#tablaMetaAds').DataTable({
    processing: true,
    searching: false,
    paging: true,
    pageLength: 20,
    lengthChange: false,
    info: false,
    order: [[0, 'desc']],
    ajax: {
        url: SiteConfig.urlLeadsFiltro,
        type: "POST",
        data: function (d) {
            d.fechaInicio = $('#fecha_inicio').val();
            d.fechaFin = $('#fecha_fin').val();
            d.id_proyecto = $('#puntoFiltro').val();
        }
    },
    "language": {
        "url": "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
    },
    createdRow: function(row, data, dataIndex) {

        if (data.campaign_name === 'Todos') {

            $(row).addClass('fila-total');
        }
    },
    columns: [
        { data: 'fecha' },
        { data: 'campaign_name' },
        { data: 'conversacion_mensajes_iniciados' },
        {
            data: 'costo_conversacion',
            render: function (data, type, row) {

                if (type === 'display' || type === 'filter') {
                    return new Intl.NumberFormat('es-CO', {
                        style: 'currency',
                        currency: 'COP',
                        minimumFractionDigits: 0
                    }).format(data);
                }

                return data;
            }
        },
        {
            data: 'spend',
            render: function (data, type, row) {

                if (type === 'display' || type === 'filter') {
                    return new Intl.NumberFormat('es-CO', {
                        style: 'currency',
                        currency: 'COP',
                        minimumFractionDigits: 0
                    }).format(data);
                }

                return data;
            }
        },
        { data: 'clics_enlace' },
        { data: 'reach' },
        { data: 'frequency' },
        { data: 'impressions' },
        { data: 'cpc' },
        { data: 'cpp' },
        { data: 'cpm' }
    ]
});

function obtenerFechas() {
    let fechaInicio, fechaFin;

    const hoy = new Date().toLocaleDateString('es-CO');
    fechaInicio = hoy;
    fechaFin = hoy;

    if (rolUser == 1 || rolUser == 8) {
        const ini = $('#fecha_inicio').val();
        const fin = $('#fecha_fin').val();

        if (ini && fin) {
            fechaInicio = ini;
            fechaFin = fin;
        }
    }
    return { fechaInicio, fechaFin };
}

//Guardar
$('#formLeads').on('submit', function (e) {
    e.preventDefault();
    let id = $('#id_leads').val();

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


$('#btnActualizarMeta').on('click', function(){

    let btn = $(this);
    btn.prop('disabled', true);
    btn.html('Actualizando...');

    $.ajax({
        url: SiteConfig.urlMetaads,
        type: "GET",
        success: function(response){
            console.log("Meta: ",response)
            tablaMetaAds.ajax.reload();
            Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: 'Datos Meta actualizados',
                    timer: 1500,
                    showConfirmButton: false
                });
        },

        error: function(){
             Swal.fire('Error','Error al actualizar');
        },

        complete: function(){
            btn.prop('disabled', false);
            btn.html('Actualizar Meta');
        }

    });

});