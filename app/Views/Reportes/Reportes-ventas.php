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
                <input type="hidden" name="id_rol" id="id_rol" value="<?= $id_rol ?>">
                <input type="hidden" name="id_rol" id="id_campana" value="<?= $id_campana ?>">
                <div class="row">
                    <div class="col-md-3">
                        <label>Fecha Inicio:</label>
                        <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label>Fecha Fin:</label>
                        <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" required>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Tipo de Reporte</th>
                            <th style="width: 200px">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (session()->get('user_idrol') == "1" || session()->get('user_idproyecto') == "1"): ?>
                            <tr class="align-middle">
                                <td>Reporte General de Ventas WOM</td>
                                <td>
                                    <button type="button" data-metodo="exportarVentas" class="btn btn-success btn-block btn-sm btn-descargar">
                                        <i class="fas fa-file-excel"></i> Descargar
                                    </button>
                                </td>
                            </tr>
                            <tr class="align-middle">
                                <td>Reporte de Ventas de Equipo WOM</td>
                                <td>
                                    <button type="button" data-metodo="exportarEquipos" class="btn btn-success btn-block btn-sm btn-descargar">
                                        <i class="fas fa-file-excel"></i> Descargar
                                    </button>
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php if (session()->get('user_idrol') == "1"): ?>
                            <tr class="align-middle">
                                <td>Reporte Agentes</td>
                                <td>
                                    <button type="button" data-metodo="exportarAgentes" class="btn btn-success btn-block btn-sm btn-descargar">
                                        <i class="fas fa-file-excel"></i> Descargar
                                    </button>
                                </td>
                            </tr>
                            <tr class="align-middle">
                                <td>Reporte General de Ventas Vodafone</td>
                                <td>
                                    <button type="button" data-metodo="exportarVentas" class="btn btn-success btn-block btn-sm btn-descargar">
                                        <i class="fas fa-file-excel"></i> Descargar
                                    </button>
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php if (session()->get('user_idrol') == "1" || session()->get('user_idproyecto') == "3"): ?>
                            <tr class="align-middle">
                                <td>Reporte General de Ventas CLARO</td>
                                <td>
                                    <button type="button" data-metodo="exportarVentasClaro" class="btn btn-success btn-block btn-sm btn-descargar">
                                        <i class="fas fa-file-excel"></i> Descargar
                                    </button>
                                </td>
                            </tr>
                            <tr class="align-middle">
                                <td>Reporte General de Ventas CLARO con productos</td>
                                <td>
                                    <button type="button" data-metodo="exportarVentasClaroProducto" class="btn btn-success btn-block btn-sm btn-descargar">
                                        <i class="fas fa-file-excel"></i> Descargar
                                    </button>
                                </td>
                            </tr>
                            <tr class="align-middle">
                                <td>Reporte Hora a Hora CLARO</td>
                                <td>
                                    <button type="button" id="btnHoraHoraClaro" class="btn btn-success btn-block btn-sm">
                                        <i class="fas fa-file-excel"></i> Generar
                                    </button>
                                </td>
                            </tr>
                            <tr class="align-middle">
                                <td>Mapa de Calor CLARO</td>
                                <td>
                                    <button type="button" data-metodo="exportarMapaCalor" class="btn btn-success btn-block btn-sm btn-descargar">
                                        <i class="fas fa-file-excel"></i> Descargar
                                    </button>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?= $this->endSection() ?>

    <?= $this->section('scripts') ?>
    <script>
        const SiteConfig = {
            baseUrl: '<?= base_url() ?>',
            urlReporte: '<?= base_url('reportes') ?>',
            csrfHash: '<?= csrf_hash() ?>'
        };
    </script>
    <script src="<?= base_url('assets/js/pages/reportes.js') ?>"></script>
    <?= $this->endSection() ?>