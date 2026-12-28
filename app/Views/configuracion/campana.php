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
                <h3 class="card-title">Campañas</h3>
                <button type="button" style="padding: 0px 12px;" data-toggle="modal"
                    class="btn btn-outline-secondary ml-4 nuevo">Nuevo</button>
            </div>
            <div class="card-body">
                <table id="tablaRol" class="table table-bordered table-striped" style="font-size: 14px !important;">
                    <thead>
                        <tr>
                            <th>Acción</th>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Producto</th>
                            <th>Fecha Inicio</th>
                            <th>Fecha Fin</th>
                            <th>Activo</th>
                            <th>Empresa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($campanas)): ?>
                            <?php foreach ($campanas as $row): ?>
                                <tr>
                                    <td class="text-center">
                                        <button type="button" data-toggle="modal" class="btn btn-sm btn-info btn-edit m-2" data-target="#modalCampana"
                                            data-id="<?= $row['id_campana'] ?>"
                                            data-producto="<?= $row['producto'] ?>"
                                            data-ini="<?= $row['fecha_inicio'] ?>"
                                            data-fin="<?= $row['fecha_fin'] ?>"
                                            data-estado="<?= $row['activa'] ?>"
                                            data-name="<?= $row['nombre'] ?>"
                                            data-empresa="<?= $row['id_empresa'] ?>">
                                            <i class="fas fa-edit"></i></button>
                                        <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#exampleModal"><i class="fas fa-trash"></i></button>
                                    </td>
                                    <td><?= $row['id_campana'] ?></td>
                                    <td><?= $row['nombre'] ?></td>
                                    <td><?= $row['producto'] ?></td>
                                    <td><?= $row['fecha_inicio'] ?></td>
                                    <td><?= $row['fecha_fin'] ?></td>
                                    <td>
                                        <?php if ($row['activa'] == 1): ?>
                                            <span class="badge bg-success">Activo</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $row['empresa'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<!-- Modal -->
<div class="modal fade" id="modalCampana" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title" id="exampleModalLabel text-white">Editar campaña</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formCampana">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <input type="hidden" name="camp_id" id="camp_id">
                    <div class="form-group">
                        <label for="campanaNombre">Nombre</label>
                        <input type="text" name="campanaNombre" id="campanaNombre" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="campanaProducto">Producto</label>
                        <input type="text" name="campanaProducto" id="campanaProducto" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="campanaFechaIni">Fecha inicio</label>
                        <input type="text" name="campanaFechaIni" id="campanaFechaIni" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="campanaFechaFin">fecha fin</label>
                        <input type="text" name="campanaFechaFin" id="campanaFechaFin" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="campanaEmpresa">Empresa</label>
                        <select name="campanaEmpresa" id="campanaEmpresa" class="form-control">
                            <option value="1">WOM</option>
                            <option value="2">Claro</option>
                            <option value="3">Vodafone España</option>
                        </select>
                    </div>
                    <div class="form-check">
                        <input type="hidden" name="campanaActivo" value="0">
                        <input class="form-check-input" type="checkbox" id="campanaActivo"
                            name="campanaActivo" value="1">
                        <label class="form-check-label" for="campanaActivo">
                            Activo
                        </label>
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
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Definimos las rutas aquí porque este archivo SÍ procesa PHP
    const SiteConfig = {
        baseUrl: '<?= base_url() ?>',
        urlActualizar: '<?= base_url('configuracion/campana/actualizar') ?>',
        urlGuardar: '<?= base_url('configuracion/campana/guardar') ?>',
        urlEliminar: '<?= base_url('configuracion/campana/eliminar') ?>',
        csrfHash: '<?= csrf_hash() ?>'
    };
</script>
<script src="<?= base_url('assets/js/pages/campanas.js') ?>"></script>

<?= $this->endSection() ?>