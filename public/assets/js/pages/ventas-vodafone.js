
let currentStep = 1;
const totalSteps = 5;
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

function moveStep(step) {
    // Validar campos obligatorios del paso actual antes de avanzar
    if (step > currentStep) {
        let valid = true;
        $(`.step-${currentStep} [required]`).each(function () {
            if ($(this).val() === "") {
                $(this).addClass('is-invalid');
                valid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        if (!valid) {
            Swal.fire('Atención', 'Por favor rellena los campos obligatorios (*)', 'warning');
            return false;
        }
    }

    currentStep = step;

    // Mostrar/Ocultar secciones
    $('.step').addClass('d-none');
    $(`.step-${currentStep}`).removeClass('d-none');

    let progressPercent = (currentStep / totalSteps) * 100;
    $('#form-progress').css('width', progressPercent + '%').text(`Página ${currentStep} de ${totalSteps}`);

    $('#btnPrev').prop('disabled', currentStep === 1);

    if (currentStep === totalSteps) {
        $('#btnNext').addClass('d-none');
        $('#btnSubmit').removeClass('d-none');
    } else {
        $('#btnNext').removeClass('d-none');
        $('#btnSubmit').addClass('d-none');
    }
}

$('#btnNext').click(function () {
    moveStep(currentStep + 1);
});

$('#btnPrev').click(function () {
    moveStep(currentStep - 1);
});

$('#tablaVentas').DataTable({
    "responsive": true,
    "language": {
        "url": "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
    },
    "columnDefs": [{
        "targets": 11,
        "render": function (data, type, row) {

            if (data === null || data.trim() === "") {
                return '<span class="badge badge-warning" style="padding: 5px 10px;">' +
                    '<i class="fas fa-exclamation-triangle"></i> Sin Estado </span>';
            }
            if (data == 'CANCELADO' || data == "ABD Reject") {
                return '<span class="badge badge-danger" style="padding: 5px 10px;">' +
                    '<i class="fas fa-exclamation-triangle"></i> ' + data + ' </span>';
            }
            return data;
        }
    }, {
        "targets": 12,
        "createdCell": function (td, cellData, rowData, row, col) {
            let valorColumna3 = rowData[3];

            if (cellData === "Lowi") {
                $(td).css({
                    'background-color': '#ff9307',
                    'color': '#000',
                    'font-weight': 'bold',
                    'border': '1px solid #ff9811'
                });
            }
        }
    }]
});

//Guardar
$('#formVentaVodafone').on('submit', function (e) {
    e.preventDefault();
    let id = $('#id_venta').val();
    let grupos = [];

    $('.linea-dinamica').each(function () {

        let movil = $(this).find('input[name="movil[]"]').val();
        let tarifa = $(this).find('select[name="tarifa[]"]').val();
        let operador = $(this).find('select[name="operador[]"]').val();
        let tipo = $(this).find('select[name="tipo[]"]').val();

        if (movil && movil.trim() !== "") {
            grupos.push(`${movil.trim()},${tarifa},${tipo},${operador}`);
        }
    });
    const cadenaFinal = grupos.join(';');
    $('#detalle_lineas_cadena').val(cadenaFinal);

    console.log("Moviles: ", cadenaFinal);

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

$('#btnNuevaVenta').on('click', function () {
    const cardSelector = '#cardFormularioVenta';
    const formSelector = '#formVentaVodafone';

    if ($(cardSelector).hasClass('collapsed-card')) {
        $(cardSelector).find('[data-lte-toggle="card-collapse"]').click();
    }

    limpiarTodo();
    cargarProductos(0);
});

$('.btn-edit').on('click', function () {

    const cardSelector = '#cardFormularioVenta';
    if ($(cardSelector).hasClass('collapsed-card')) {
        $(cardSelector).find('[data-lte-toggle="card-collapse"]').click();
    }

    limpiarTodo();
    let productoId = $(this).data('producto');
    cargarProductos(productoId);
    const id = $(this).data('id');
    let tipoVenta = $(this).data('tipoventa');
    const cadenaDeLaBD = $(this).data('datos');
    const selectCliente = $('#tipo_cliente');

    if (tipoVenta === "Vodafone") {
        selectCliente.append('<option value="Particular">Particular</option>');
        selectCliente.append('<option value="Empresa">Empresa</option>');


        $('.campo-vodafone').fadeIn();
        $('.req-voda').prop('required', true);
        $('.campo-lowi').hide();
        $('.req-lowi').prop('required', false).val('');

    } else if (tipoVenta === "Lowi") {
        selectCliente.append('<option value="Particular">Particular</option>');
        selectCliente.append('<option value="Autonomo">Autónomo</option>');

        $('.campo-lowi').fadeIn();
        $('.req-lowi').prop('required', true);
        $('.campo-vodafone').hide();
        $('.req-voda').prop('required', false).val('');
    }

    // Llenar los campos del modal
    $('#id_venta').val(id);
    $('#tipo_venta').val(tipoVenta);
    $('#detalle_lineas_cadena').val(cadenaDeLaBD);
    $('#id_agente').val($(this).data('asesor'));
    $('#tipo_cliente').val($(this).data('tipocliente'));
    $('#razon_social').val($(this).data('razonsocial'));
    $('#cliente_nombre').val($(this).data('cliente'));
    $('#tipo_documento').val($(this).data('tipodocumento'));
    $('#fecha_nacimiento').val($(this).data('nacimiento'));
    $('#documento_numero').val($(this).data('identificacion'));
    $('#telefono_1').val($(this).data('telefono1'));
    $('#telefono_2').val($(this).data('telefono2'));
    $('#email_cliente').val($(this).data('correo'));
    $('#calle').val($(this).data('calle'));
    $('#piso_puerta').val($(this).data('pisopuerta'));
    $('#cp').val($(this).data('cp'));
    $('#localidad').val($(this).data('localidad'));
    $('#provincia').val($(this).data('provincia'));
    $('#paquete_tv').val($(this).data('paquete'));
    $('#linea_fija').val($(this).data('lineafija'));
    $('#iua').val($(this).data('iua'));
    $('#tipo_alta_fijo').val($(this).data('tipoaltafijo'));
    $('#numero_fijo_aportar').val($(this).data('numerofijoaportar'));
    $('#operador_donante_Fijo').val($(this).data('operadordonanteFijo'));
    $('#television').val($(this).data('television'));
    $('#tipo_television').val($(this).data('tipotelevision'));
    $('#television_adicional').val($(this).data('televisionadicional'));
    $('#decodificador').val($(this).data('decodificador'));
    $('#lineas_moviles').val($(this).data('lineasmoviles'));
    $('#num_lineas_moviles').val($(this).data('numlineasmoviles'));
    $('#cuota_mensual').val($(this).data('cuota'));
    $('#promocion').val($(this).data('promocion'));
    $('#precio_final').val($(this).data('precio'));
    $('#observaciones').val($(this).data('observacion'));
    $('#sexo').val($(this).data('sexo'));
    $('#iban_voda').val($(this).data('iban'));
    $('#email_tt').val($(this).data('emailtt'));
    $('#estado_orden').val($(this).data('estado'));
    $('#subestado_orden').val($(this).data('subestado'));
    $('#observacion_orden').val($(this).data('observacionorden'));
    $('#fecha_instalacion').val($(this).data('fechainstalacion'));
    $('#motivo_cancelacion').val($(this).data('motivocancelacion'));

    reconstruirLineasDesdeCadena(cadenaDeLaBD);
});

function limpiarTodo() {
    $('#formVentaVodafone')[0].reset();
    $('#id_venta').val('');
    $('#tipo_venta').val('');
    $('#id_agente').val('');
    $('#tipo_cliente').val('');
    $('#razon_social').val('');
    $('#cliente_nombre').val('');
    $('#tipo_documento').val('');
    $('#fecha_nacimiento').val('');
    $('#documento_numero').val('');
    $('#telefono_1').val('');
    $('#telefono_2').val('');
    $('#email_cliente').val('');
    $('#calle').val('');
    $('#piso_puerta').val('');
    $('#cp').val('');
    $('#localidad').val('');
    $('#provincia').val('');
    $('#producto_id').val('');
    $('#linea_fija').val('');
    $('#iua').val('');
    $('#tipo_alta_fijo').val('');
    $('#numero_fijo_aportar').val('');
    $('#operador_donante_Fijo').val('');
    $('#television').val('');
    $('#tipo_television').val('');
    $('#television_adicional').val('');
    $('#decodificador').val('');
    $('#lineas_moviles').val('');
    $('#num_lineas_moviles').val('');
    $('#paquete_tv').val('');
    $('#promocion').val('');
    $('#precio_final').val('');
    $('#observaciones').val('');
    $('#cuota_mensual').val('');
    $('#sexo').val('');
    $('#iban_voda').val('');
    $('#email_tt').val('');
    $('#detalle_lineas_cadena').val('');
    $('#estado_orden').val('');
    $('#subestado_orden').val('');
    $('#observacion_orden').val('');
    $('#fecha_instalacion').val('');
    $('#motivo_cancelacion').val('');

    const contenedor = $('#contenedor-lineas');

    contenedor.empty();

};

function cargarProductos(productoId = null) {

    $.ajax({
        url: SiteConfig.urlProducto,
        type: 'POST',
        data: { producto_id: productoId },
        success: function (response) {

            let select = $('#producto_id');
            select.empty();

            select.append(`<option value="">Seleccione...</option>`);

            response.forEach(function (p) {

                let selected = (p.id_producto == productoId) ? 'selected' : '';

                let texto = p.nombre;
                if (p.activo == 0) {
                    texto += ' (INACTIVO)';
                }

                select.append(
                    `<option value="${p.id_producto}" ${selected}>
                        ${texto}
                     </option>`
                );
            });
        }
    });
}

$('#num_lineas_moviles').on('change', function () {
    const cantidad = parseInt($(this).val());
    const contenedor = $('#contenedor-lineas');

    contenedor.empty();

    if (cantidad > 0) {
        for (let i = 1; i <= cantidad; i++) {
            const html = `
                    <div class="col-6 mb-3 linea-dinamica">
                        <div class="card card-outline card-secondary">
                            <div class="card-header">
                                <h3 class="card-title text-sm fw-bold">Configuración Línea ${i}</h3>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="movil_linea_${i}">Número móvil línea ${i}</label>
                                    <input type="text" name="movil[]" id="movil_linea_${i}" class="form-control" placeholder="Ej: 600000000">
                                </div>
                                <div class="form-group">
                                    <label for="tarifa_linea_${i}">Tarifa móvil línea ${i}</label>
                                    <select name="tarifa[]" id="tarifa_linea_${i}" class="form-control">
                                        <option value="">Seleccione tarifa...</option>
                                        <option value="MOVIL 160GB">MOVIL 160GB</option>
                                        <option value="MOVIL 30GB">MOVIL 30GB</option>
                                        <option value="MOVIL 60GB">MOVIL 60GB</option>
                                        <option value="MOVIL ILIMITADO">MOVIL ILIMITADO</option>
                                        <option value="MOVIL 25GB">MOVIL 25GB</option>
                                        <option value="MOVIL 50GB">MOVIL 50GB</option>
                                        <option value="MOVIL 100GB">MOVIL 100GB</option>
                                        <option value="MOVIL 150GB">MOVIL 150GB</option>
                                        <option value="MOVIL 300GB">MOVIL 300GB</option>
                                        <option value="MOVIL ADICIONAL CONVERGENTE 10GB">MOVIL ADICIONAL CONVERGENTE 10GB</option>
                                        <option value="MOVIL ADICIONAL CONVERGENTE 50GB">MOVIL ADICIONAL CONVERGENTE 50GB</option>
                                        <option value="MOVIL ADICIONAL CONVERGENTE 100GB">MOVIL ADICIONAL CONVERGENTE 100GB</option>
                                        <option value="MOVIL ADICIONAL CONVERGENTE 150GB">MOVIL ADICIONAL CONVERGENTE 150GB</option>
                                        <option value="MOVIL ADICIONAL CONVERGENTE 300GB">MOVIL ADICIONAL CONVERGENTE 300GB</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Tipo Alta Móvil ${i}</label>
                                    <select name="tipo[]" class="form-control" id="tipo_linea_${i}" >
                                        <option value="">Selecciona la respuesta</option>
                                        <option value="Línea nueva">Línea nueva</option>
                                        <option value="Línea portada">Línea portada</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Operador donante del Móvil ${i}</label>
                                    <select name="operador[]" class="form-control" id="operador_linea_${i}" >
                                        <option value="">Selecciona la respuesta</option>
                                        <option value="AVATEL">AVATEL</option>
                                        <option value="DIGI">DIGI</option>
                                        <option value="EUSKALTEL">EUSKALTEL</option>
                                        <option value="FINETWORK">FINETWORK</option>
                                        <option value="GUUK">GUUK</option>
                                        <option value="JAZZTEL">JAZZTEL</option>
                                        <option value="LEBARA">LEBARA</option>
                                        <option value="LLAMAYA">LLAMAYA</option>
                                        <option value="LOWI">LOWI</option>
                                        <option value="LYCAMOBILE">LYCAMOBILE</option>
                                        <option value="MASMOVIL">MASMOVIL</option>
                                        <option value="MOVISTAR">MOVISTAR</option>
                                        <option value="O2">O2</option>
                                        <option value="ORANGE">ORANGE</option>
                                        <option value="OTROS (Indicar en Comentarios)">OTROS (Indicar en Comentarios)</option>
                                        <option value="PEPEPHONE">PEPEPHONE</option>
                                        <option value="R">R</option>
                                        <option value="SYMIO">SYMIO</option>
                                        <option value="TELECABLE">TELECABLE</option>
                                        <option value="TUENTI">TUENTI</option>
                                        <option value="VIRGIN TELCO">VIRGIN TELCO</option>
                                        <option value="VODAFONE">VODAFONE</option>
                                        <option value="YOIGO">YOIGO</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            contenedor.append(html);
        }
    }
});

$('#tipo_venta').on('change', function () {

    const venta = $(this).val();
    const selectCliente = $('#tipo_cliente');

    selectCliente.empty();

    if (venta === "Vodafone") {
        selectCliente.append('<option value="Particular">Particular</option>');
        selectCliente.append('<option value="Empresa">Empresa</option>');


        $('.campo-vodafone').fadeIn();
        $('.req-voda').prop('required', true);
        $('.campo-lowi').hide();
        $('.req-lowi').prop('required', false).val('');

    } else if (venta === "Lowi") {
        selectCliente.append('<option value="Particular">Particular</option>');
        selectCliente.append('<option value="Autonomo">Autónomo</option>');

        $('.campo-lowi').fadeIn();
        $('.req-lowi').prop('required', true);
        $('.campo-vodafone').hide();
        $('.req-voda').prop('required', false).val('');
    }
});

function reconstruirLineasDesdeCadena(cadena) {
    if (!cadena || cadena.trim() === "") return;

    const contenedor = $('#contenedor-lineas');
    const selectorCantidad = $('#num_lineas_moviles');

    contenedor.empty();

    const grupos = cadena.split(';');

    // 3. Actualizamos el selector de cantidad de líneas
    //selectorCantidad.val(grupos.length);

    // 4. Iteramos sobre cada grupo para crear e inyectar los campos
    grupos.forEach((grupo, index) => {
        const i = index + 1;
        const valores = grupo.split(',').map(v => v.trim());

        const movilVal = valores[0] || '';
        const tarifaVal = valores[1] || '';
        const tipoVal = valores[2] || '';
        const operadorVal = valores[3] || '';

        // 5. Inyectamos el HTML (Asegúrate de usar la clase 'linea-dinamica' que definimos antes)
        const html = `
            <div class="col-md-6 linea-dinamica" id="grupo_linea_${i}">
                <div class="card card-outline card-secondary shadow-sm">
                    <div class="card-header">
                        <h3 class="card-title text-sm fw-bold">Configuración Línea ${i}</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Número móvil</label>
                            <input type="text" name="movil[]" class="form-control" value="${movilVal}">
                        </div>
                        <div class="form-group">
                            <label>Tarifa</label>
                            <select name="tarifa[]" class="form-control">
                                <option value="MOVIL 160GB" ${tarifaVal === 'MOVIL 160GB' ? 'selected' : ''}>MOVIL 160GB</option>
                                <option value="MOVIL 30GB" ${tarifaVal === 'MOVIL 30GB' ? 'selected' : ''}>MOVIL 30GB</option>
                                <option value="MOVIL 60GB" ${tarifaVal === 'MOVIL 60GB' ? 'selected' : ''}>MOVIL 60GB</option>
                                <option value="MOVIL ILIMITADO" ${tarifaVal === 'MOVIL ILIMITADO' ? 'selected' : ''}>MOVIL ILIMITADO</option>
                                <option value="MOVIL 25GB" ${tarifaVal === 'MOVIL 25GB' ? 'selected' : ''}>MOVIL 25GB</option>
                                <option value="MOVIL 50GB" ${tarifaVal === 'MOVIL 50GB' ? 'selected' : ''}>MOVIL 50GB</option>
                                <option value="MOVIL 100GB" ${tarifaVal === 'MOVIL 100GB' ? 'selected' : ''}>MOVIL 100GB</option>
                                <option value="MOVIL 150GB" ${tarifaVal === 'MOVIL 150GB' ? 'selected' : ''}>MOVIL 150GB</option>
                                <option value="MOVIL 300GB" ${tarifaVal === 'MOVIL 300GB' ? 'selected' : ''}>MOVIL 300GB</option>
                                <option value="MOVIL ADICIONAL CONVERGENTE 10GB" ${tarifaVal === 'MOVIL ADICIONAL CONVERGENTE 10GB' ? 'selected' : ''}>MOVIL ADICIONAL CONVERGENTE 10GB</option>
                                <option value="MOVIL ADICIONAL CONVERGENTE 50GB" ${tarifaVal === 'MOVIL ADICIONAL CONVERGENTE 50GB' ? 'selected' : ''}>MOVIL ADICIONAL CONVERGENTE 50GB</option>
                                <option value="MOVIL ADICIONAL CONVERGENTE 100GB" ${tarifaVal === 'MOVIL ADICIONAL CONVERGENTE 100GB' ? 'selected' : ''}>MOVIL ADICIONAL CONVERGENTE 100GB</option>
                                <option value="MOVIL ADICIONAL CONVERGENTE 150GB" ${tarifaVal === 'MOVIL ADICIONAL CONVERGENTE 150GB' ? 'selected' : ''}>MOVIL ADICIONAL CONVERGENTE 150GB</option>
                                <option value="MOVIL ADICIONAL CONVERGENTE 300GB" ${tarifaVal === 'MOVIL ADICIONAL CONVERGENTE 300GB' ? 'selected' : ''}>MOVIL ADICIONAL CONVERGENTE 300GB</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tipo Alta Móvil ${i}</label>
                            <select name="tipo[]" class="form-control">
                                <option value="Línea nueva" ${tipoVal === 'Línea nueva' ? 'selected' : ''}>Línea nueva</option>
                                <option value="Línea portada" ${tipoVal === 'Línea portada' ? 'selected' : ''}>Línea portada</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Operador</label>
                            <select name="operador[]" class="form-control">
                                        <option value="AVATEL" ${operadorVal === 'AVATEL' ? 'selected' : ''}>AVATEL</option>
                                        <option value="DIGI" ${operadorVal === 'DIGI' ? 'selected' : ''}>DIGI</option>
                                        <option value="EUSKALTEL" ${operadorVal === 'EUSKALTEL' ? 'selected' : ''}>EUSKALTEL</option>
                                        <option value="FINETWORK" ${operadorVal === 'FINETWORK' ? 'selected' : ''}>FINETWORK</option>
                                        <option value="GUUK" ${operadorVal === 'GUUK' ? 'selected' : ''}>GUUK</option>
                                        <option value="JAZZTEL" ${operadorVal === 'JAZZTEL' ? 'selected' : ''}>JAZZTEL</option>
                                        <option value="LEBARA" ${operadorVal === 'LEBARA' ? 'selected' : ''}>LEBARA</option>
                                        <option value="LLAMAYA" ${operadorVal === 'LLAMAYA' ? 'selected' : ''}>LLAMAYA</option>
                                        <option value="LOWI" ${operadorVal === 'LOWI' ? 'selected' : ''}>LOWI</option>
                                        <option value="LYCAMOBILE" ${operadorVal === 'LYCAMOBILE' ? 'selected' : ''}>LYCAMOBILE</option>
                                        <option value="MASMOVIL" ${operadorVal === 'MASMOVIL' ? 'selected' : ''}>MASMOVIL</option>
                                        <option value="MOVISTAR" ${operadorVal === 'MOVISTAR' ? 'selected' : ''}>MOVISTAR</option>
                                        <option value="O2" ${operadorVal === 'O2' ? 'selected' : ''}>O2</option>
                                        <option value="ORANGE" ${operadorVal === 'ORANGE' ? 'selected' : ''}>ORANGE</option>
                                        <option value="OTROS (Indicar en Comentarios)" ${operadorVal === 'OTROS (Indicar en Comentarios)' ? 'selected' : ''}>OTROS (Indicar en Comentarios)</option>
                                        <option value="PEPEPHONE" ${operadorVal === 'PEPEPHONE' ? 'selected' : ''}>PEPEPHONE</option>
                                        <option value="R" ${operadorVal === 'R' ? 'selected' : ''}>R</option>
                                        <option value="SYMIO" ${operadorVal === 'SYMIO' ? 'selected' : ''}>SYMIO</option>
                                        <option value="TELECABLE" ${operadorVal === 'TELECABLE' ? 'selected' : ''}>TELECABLE</option>
                                        <option value="TUENTI" ${operadorVal === 'TUENTI' ? 'selected' : ''}>TUENTI</option>
                                        <option value="VIRGIN TELCO" ${operadorVal === 'VIRGIN TELCO' ? 'selected' : ''}>VIRGIN TELCO</option>
                                        <option value="VODAFONE" ${operadorVal === 'VODAFONE' ? 'selected' : ''}>VODAFONE</option>
                                        <option value="YOIGO" ${operadorVal === 'YOIGO' ? 'selected' : ''}>YOIGO</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        `;
        contenedor.append(html);
    });
}

