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
                    <div class="col-md-4">
                        <button type="button" data-toggle="modal"
                            class="btn btn-sm btn-outline-secondary mr-2 nuevo btnRol" id="btnNuevoProd">Nuevo</button>
                        <button class="btn btn-primary btn-sm" id="btnActualizarMeta">
                            Actualizar Meta
                        </button>
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control form-control-sm mt-2" required>
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="fecha_fin" id="fecha_fin" class="form-control form-control-sm mt-2" required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" id="btnFiltrar" class="btn btn-success mt-2 btn-sm">Consultar</button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tablaMetaAds" class="table table-hover" style="font-size: 14px !important;">
                        <thead>
                            <tr>
                                <th>Día</th>
                                <th>Nombre de la </br> campaña</th>
                                <th>Conversaciones con </br> mensajes iniciadas</th>
                                <th>Consto por conversación </br> con mensaje iniciada</th>
                                <th>Importe </br> gastado</th>
                                <th>Clics en </br> el enlace</th>
                                <th>Alcance</th>
                                <th>Frecuencia</th>
                                <th>Impresiones</th>
                                <th>CPC</th>
                                <th>CPP</th>
                                <th>CPM</th>
                            </tr>
                        </thead>
                    </table>
                    <!--<div class="d-flex justify-content-between border-top border-dashed">
                        <tbody>
                            <tr class="align-middle">
                                <td></td>
                                <td>Total</td>
                                <td>0</td>
                                <td>0</td>
                                <td>0</td>
                                <td>0</td>
                                <td>0</td>
                                <td>0</td>
                                <td>0</td>
                            </tr>
                        </tbody>
                        </h5>
                    </div>-->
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
            urlLeadsFiltro: '<?= base_url('leads/getLeads') ?>',
            urlMetaads: '<?= base_url('cron/meta-ads-sync') ?>',
            csrfHash: '<?= csrf_hash() ?>'
        };
    </script>
    <script src="<?= base_url('assets/js/pages/leads.js') ?>"></script>
    <?= $this->endSection() ?>