let tabla = $("#tablaPreview").DataTable({ // Usa el ID real de tu tabla
    deferRender: true,
    processing: true,
    pageLength: 25,
    createdRow: function (row, data) {
        // data[5] es la columna error_validacion
        if (data[5] && data[5] !== "") {
            $(row).css("background-color", "#ffd6d6");
        }
    }
});

$("#btnDescargarPlantilla").click(function () {

    let encabezados = ["numero_orden", "estado_orden", "motivo_rechazo", "fecha_gestion", "anotacion"];
    let ejemplo = ["123456789", "Complete", "", "2026-08-18", "Cliente confirmó entrega"];

    let contenido = encabezados.join(";") + "\n" + ejemplo.join(";") + "\n";

    let blob = new Blob(["﻿" + contenido], { type: "text/csv;charset=utf-8;" });
    let url = URL.createObjectURL(blob);

    let link = document.createElement("a");
    link.href = url;
    link.download = "plantilla_actulizacion_orden.csv";
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);

});

$("#btnPreview").click(function () {

    let archivo = $("#archivoCSV")[0].files[0];

    if (!archivo) {
        Swal.fire({
            icon: 'warning',
            title: 'Archivo requerido',
            text: 'Debe seleccionar un archivo CSV'
        });

        return;
    }

    // validar extensión
    let extension = archivo.name.split('.').pop().toLowerCase();

    if (extension != "csv") {
        Swal.fire({
            icon: 'error',
            title: 'Archivo inválido',
            text: 'Solo se permiten archivos CSV'
        });
        return;
    }

    let formData = new FormData();
    formData.append("archivo", archivo);

    tabla.clear();

    // let total = 0;
    // let validos = 0;
    // let errores = 0;

    $.ajax({
        url: SiteConfig.urlSubirArchivo,
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        beforeSend: function () {
            Swal.fire({
                title: 'Procesando archivo...',
                text: 'Validando registros, por favor espera',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        },
        success: function (data) {
            let total = data.length;
            let validos = 0;
            let errores = 0;
            let filas = new Array(total);

            tabla.clear();

            for (let i = 0; i < total; i++) {
                let row = data[i];
                let errorMsg = row.error_validacion || "";

                if (errorMsg !== "") {
                    errores++;
                } else {
                    validos++;
                }

                filas[i] = [
                    row.numero_orden,
                    row.estado_orden,
                    row.motivo_rechazo,
                    row.fecha_gestion,
                    row.anotacion,
                    errorMsg
                ];
            }

            // Inserción masiva y un solo redibujado
            tabla.clear().rows.add(filas).draw();

            // data.forEach(function (row) {
            //     total++;
            //     let color = "";

            //     if (row.error_validacion != "") {
            //         errores++;
            //         color = "background:#ffd6d6";
            //     } else {
            //         validos++;
            //     }

            //     let fila = tabla.row.add([
            //         row.numero_orden,
            //         row.estado_orden,
            //         row.motivo_rechazo,
            //         row.fecha_gestion,
            //         row.anotacion,
            //         row.error_validacion
            //     ]).draw(false).node();

            //     $(fila).attr("style", color);

            // });

            $("#total_registros").text(total);
            $("#registros_validos").text(validos);
            $("#registros_error").text(errores);
            Swal.close();

        },
        error: function (xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Error al leer el archivo',
                text: 'Código ' + xhr.status + ': ' + (xhr.responseText || 'No se pudo procesar el archivo CSV.')
            });
        }

    });

});

$("#btnActualizar").click(function () {

    Swal.fire({

        title: '¿Actualizar ventas?',
        text: "Se actualizarán las órdenes válidas",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, actualizar'

    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({
                url: "importar/actualizarVentas",
                type: "POST",
                beforeSend: function () {

                    Swal.fire({
                        title: 'Actualizando ventas...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                },

                success: function (res) {

                    Swal.fire({
                        icon: 'success',
                        title: 'Proceso completado',
                        text: res
                    });

                }

            });
        }

    });
});

$("#btnErrores").click(function () {

    let errores = [];
    tabla.rows().every(function () {
        let data = this.data();

        if (data[5] != "") {
            errores.push({
                orden: data[0],
                estado: data[1],
                motivo: data[2],
                fecha: data[3],
                anotacion: data[4],
                error: data[5]
            });
        }

    });

    if (errores.length === 0) {
        Swal.fire({
            icon: 'info',
            title: 'Sin errores',
            text: 'El archivo no tiene registros con error para exportar'
        });
        return;
    }

    let ws = XLSX.utils.json_to_sheet(errores);
    let wb = XLSX.utils.book_new();

    XLSX.utils.book_append_sheet(wb, ws, "Errores");

    XLSX.writeFile(wb, "errores_importacion.xlsx");

});