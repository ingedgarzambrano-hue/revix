const hoy = new Date();
const fechaHoy =
  hoy.getFullYear() + '-' +
  String(hoy.getMonth() + 1).padStart(2, '0') + '-' +
  String(hoy.getDate()).padStart(2, '0');

$('#fecha_inicio').val(fechaHoy);
$('#fecha_fin').val(fechaHoy);

const rolUser = document.getElementById("id_rol").value;
const id_campana = document.getElementById("id_campana").value;

console.log("id_rol: ",rolUser, "campana_id: ", id_campana)

$('.btn-descargar').on('click', function () {
    const metodo = $(this).data('metodo');
    const fechaInicio = $('input[name="fecha_inicio"]').val();
    const fechaFin = $('input[name="fecha_fin"]').val();

    if (!fechaInicio || !fechaFin) {
        Swal.fire('Atención', 'Seleccione ambas fechas', 'warning');
        return;
    }

    window.location.href = SiteConfig.urlReporte+'/'+metodo+'?fecha_inicio='+fechaInicio+'&fecha_fin='+fechaFin;
});

$('#btnHoraHoraClaro').on('click', function () {

    Swal.fire({
        title: 'Reporte Hora a Hora CLARO',
        html:
            '<div class="text-left">' +
            '<label class="form-label d-block text-left mb-1">Hora de corte</label>' +
            '<select id="swalCorte" class="swal2-input" style="display:block;">' +
                '<option value="11:30">11:30 am</option>' +
                '<option value="14:30">2:30 pm</option>' +
                '<option value="17:30">5:30 pm</option>' +
            '</select>' +
            '<label class="form-label d-block text-left mb-1">Meta servicios digitados</label>' +
            '<input type="number" min="0" id="swalMetaServiciosDigitados" class="swal2-input" placeholder="0">' +
            '<label class="form-label d-block text-left mb-1">Meta internet digitados</label>' +
            '<input type="number" min="0" id="swalMetaInternetDigitados" class="swal2-input" placeholder="0">' +
            '<label class="form-label d-block text-left mb-1">Meta servicios instalados</label>' +
            '<input type="number" min="0" id="swalMetaServiciosInstalados" class="swal2-input" placeholder="0">' +
            '<label class="form-label d-block text-left mb-1">Meta internet instalados</label>' +
            '<input type="number" min="0" id="swalMetaInternetInstalados" class="swal2-input" placeholder="0">' +
            '</div>',
        confirmButtonText: 'Generar',
        showCancelButton: true,
        cancelButtonText: 'Cancelar',
        focusConfirm: false,
        preConfirm: () => {
            return {
                corte: document.getElementById('swalCorte').value,
                metaServiciosDigitados: document.getElementById('swalMetaServiciosDigitados').value || 0,
                metaInternetDigitados: document.getElementById('swalMetaInternetDigitados').value || 0,
                metaServiciosInstalados: document.getElementById('swalMetaServiciosInstalados').value || 0,
                metaInternetInstalados: document.getElementById('swalMetaInternetInstalados').value || 0,
            };
        }
    }).then((result) => {
        if (!result.isConfirmed) {
            return;
        }

        const d = result.value;
        const url = SiteConfig.urlReporte + '/exportarHoraHoraClaro'
            + '?corte=' + encodeURIComponent(d.corte)
            + '&meta_servicios_digitados=' + encodeURIComponent(d.metaServiciosDigitados)
            + '&meta_internet_digitados=' + encodeURIComponent(d.metaInternetDigitados)
            + '&meta_servicios_instalados=' + encodeURIComponent(d.metaServiciosInstalados)
            + '&meta_internet_instalados=' + encodeURIComponent(d.metaInternetInstalados);

        window.location.href = url;
    });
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
