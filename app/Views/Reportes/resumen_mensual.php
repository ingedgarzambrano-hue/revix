<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="content-header">
    <div class="container-fluid">
        <h4 class="m-0"><?= $page_title ?></h4>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-7">
                    </div>
                    <div class="col-md-2">
                        <select class="form-control form-control-sm mt-2" id="ano" name="ano" required>
                            <option selected value="2026">2026</option>
                            <option value="2025">2025</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="button" id="btnFiltrar" class="btn btn-success mt-2 btn-sm">Consultar</button>
                        <button type="button" id="btnExcel" class="btn btn-success btn-sm mt-2 ml-4">Descargar</button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" style="font-size: 14px !important;">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Enero</th>
                                <th>Febrero</th>
                                <th>Marzo</th>
                                <th>Abril</th>
                                <th>Mayo</th>
                                <th>Junio</th>
                                <th>Julio</th>
                                <th>Agosto</th>
                                <th>Septiembre</th>
                                <th>Octubre</th>
                                <th>Noviembre</th>
                                <th>Diciembre</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyReporte">
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="modalProducto" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h5 class="modal-title  text-white" id="exampleModalLabel">Editar producto</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formLeads">
                    <?= csrf_field() ?>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <input type="hidden" name="id_leads" id="id_leads">
                                <div class="mb-3">
                                    <label for="nomCuenta">Nombre de la cuenta</label>
                                    <select name="nomCuenta" id="nomCuenta" class="form-control">
                                        <option value="1">WOM Colombia</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="nomCamp">Nombre campaña</label>
                                    <input type="text" name="nomCamp" id="nomCamp" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label for="constoConv">Costo por conversión por mensaje iniciada</label>
                                    <input type="text" name="constoConv" id="constoConv" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="clics">Clics en el enlace</label>
                                    <input type="text" name="clics" id="clics" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="frecuencia">Frecuencia</label>
                                    <input type="text" name="frecuencia" id="frecuencia" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="dia">Día</label>
                                    <input type="date" name="dia" id="dia" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label for="converIniciado">Conversaciones con mensaje iniciadas</label>
                                    <input type="text" name="converIniciado" id="converIniciado" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="importe">Importe gastado</label>
                                    <input type="text" name="importe" id="importe" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="alcance">Alcance</label>
                                    <input type="text" name="alcance" id="alcance" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="impresiones">Impresiones</label>
                                    <input type="text" name="impresiones" id="impresiones" class="form-control" required>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-info">Guardar Cambios</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- fin de modal -->

    <?= $this->endSection() ?>

    <?= $this->section('scripts') ?>
    <script>
        const SiteConfig = {
            baseUrl: '<?= base_url() ?>',
            urlLeadsFiltro: '<?= base_url('reportes/getMensual') ?>',
            urlMetaads: '<?= base_url('cron/meta-ads-sync') ?>',
            urlExportar: '<?= base_url('reportes/exportarMensual') ?>',
            csrfHash: '<?= csrf_hash() ?>'
        };
    </script>
    <script src="<?= base_url('assets/js/pages/resumen_mensual.js') ?>"></script>
    <?= $this->endSection() ?>