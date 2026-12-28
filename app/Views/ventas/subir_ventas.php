<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="content-header">
    <div class="container-fluid">
        <h4 class="m-0"><?= $page_title ?></h4>
    </div>
</div>

<div class="container">
    <div class="card shadow">

        <div class="card-body">
            <div class="row mb-4">
                <div class="col-6">
                    <div id="drop-area" class="upload-area">
                        <input type="file" class="form-control" id="archivoCSV">
                    </div>
                </div>
                <div class="col-4">
                    <button id="btnPreview" class="btn btn-primary btn-sm">
                        Previsualizar archivo
                    </button>
                </div>
                <div class="col-2">
                    <button id="btnDescargarPlantilla" class="btn btn-info btn-sm">
                        <i class="fas fa-download"></i> Descargar plantilla
                    </button>
                </div>
                <hr>
            </div>
            <!-- Contadores -->
            <div class="row text-center">
                <div class="col-md-4">
                    <p class="text-center">
                        <strong>Total registros</strong>
                    </p>
                    <span id="total_registros">0</span>
                </div>

                <div class="col-md-4">
                    <p class="text-center"><strong>Registros válidos</strong></p>
                    <span id="registros_validos" class="text-success">0</span>
                </div>

                <div class="col-md-4">
                    <p class="text-center"><strong>Errores</strong></p>
                    <span id="registros_error" class="text-danger">0</span>
                </div>
            </div>
            <hr>

            <table id="tablaPreview"  class="table table-bordered table-striped" style="font-size: 14px !important;">
                <thead>
                    <tr>
                        <th>Orden</th>
                        <th>Estado</th>
                        <th>Motivo</th>
                        <th>Fecha</th>
                        <th>Observación</th>
                        <th>Validación</th>
                    </tr>
                </thead>
                <tbody></tbody>

            </table>

            <button class="btn btn-success btn-sm" id="btnActualizar">Actualizar ventas</button>
             <button class="btn btn-danger btn-sm" id="btnErrores">Exportar errores</button>
        </div>
    </div>

</div>

<!--- modal -->
<div class="modal fade" id="modalVenta" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title  text-white" id="exampleModalLabel">Editar registro de venta</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- fin modal-->

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
    // Definimos las rutas aquí porque este archivo SÍ procesa PHP
    const SiteConfig = {
        baseUrl: '<?= base_url() ?>',
        urlActualizar: '<?= base_url('ventas/actualizar') ?>',
        urlGuardar: '<?= base_url('ventas/guardar') ?>',
        urlEliminar: '<?= base_url('ventas/eliminar') ?>',
        urlProducto: '<?= base_url('ventas/getProductos') ?>',
        urlSubirArchivo: '<?= base_url('importar/subir_archivo') ?>',
        csrfHash: '<?= csrf_hash() ?>'
    };
</script>
<script src="<?= base_url('assets/js/pages/importarVentasActualizar.js') ?>"></script>

<?= $this->endSection() ?>