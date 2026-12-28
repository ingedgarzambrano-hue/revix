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
                <h3 class="card-title">Cuentas</h3>
                <button type="button" style="padding: 0px 12px;" data-toggle="modal"
                    class="btn btn-outline-secondary ml-4 nuevo">Nuevo</button>
            </div>
            <div class="card-body">
                <table id="tablaCuentasMeta" class="table table-bordered table-striped" style="font-size: 14px !important;">
                    <thead>
                        <tr>
                            <th>Acción</th>
                            <th>ID</th>
                            <th>Negocio</th>
                            <th>ID Cuenta de Anuncios</th>
                            <th>Nombre de Cuenta</th>
                            <th>Campaña</th>
                            <th>Activo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($cuentas)): ?>
                            <?php foreach ($cuentas as $row): ?>
                                <tr>
                                    <td class="text-center">
                                        <button type="button" data-toggle="modal" class="btn btn-sm btn-info btn-edit m-2" data-target="#modalCuentaMeta"
                                            data-id="<?= $row['id'] ?>"
                                            data-business="<?= esc($row['business_name']) ?>"
                                            data-adaccount="<?= esc($row['ad_account_id']) ?>"
                                            data-name="<?= esc($row['account_name']) ?>"
                                            data-campana="<?= $row['id_campana'] ?>"
                                            data-estado="<?= $row['activo'] ?>">
                                            <i class="fas fa-edit"></i></button>
                                        <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#exampleModal"><i class="fas fa-trash"></i></button>
                                    </td>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= esc($row['business_name']) ?></td>
                                    <td><?= esc($row['ad_account_id']) ?></td>
                                    <td><?= esc($row['account_name']) ?></td>
                                    <td><?= esc($row['campana'] ?? 'Sin asignar') ?></td>
                                    <td>
                                        <?php if ($row['activo'] == 1): ?>
                                            <span class="badge bg-success">Activo</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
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
<div class="modal fade" id="modalCuentaMeta" tabindex="-1" role="dialog" aria-labelledby="modalCuentaMetaLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title text-white" id="modalCuentaMetaLabel">Editar cuenta</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formCuentaMeta">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <input type="hidden" name="cuenta_id" id="cuenta_id">

                    <div class="form-group">
                        <label for="cuentaNegocio">Negocio</label>
                        <input type="text" name="cuentaNegocio" id="cuentaNegocio" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="cuentaAdAccountId">ID Cuenta de Anuncios</label>
                        <input type="text" name="cuentaAdAccountId" id="cuentaAdAccountId" class="form-control" placeholder="act_1234567890" required>
                    </div>
                    <div class="form-group">
                        <label for="cuentaNombre">Nombre de Cuenta</label>
                        <input type="text" name="cuentaNombre" id="cuentaNombre" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="cuentaCampana">Campaña</label>
                        <select name="cuentaCampana" id="cuentaCampana" class="form-control" required>
                            <option value="">Seleccione...</option>

                            <?php foreach ($campanas as $c): ?>
                                <option value="<?= $c['id_campana'] ?>">
                                    <?= esc($c['nombre']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>
                    <div class="form-group">
                        <label for="cuentaToken">Token de Acceso <small class="text-muted">(dejar vacío para mantener el actual)</small></label>
                        <textarea name="cuentaToken" id="cuentaToken" class="form-control" rows="3" placeholder="EAAG..."></textarea>
                    </div>
                    <div class="form-check">
                        <input type="hidden" name="cuentaActivo" value="0">
                        <input class="form-check-input" type="checkbox" id="cuentaActivo"
                            name="cuentaActivo" value="1" checked>
                        <label class="form-check-label" for="cuentaActivo">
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
        urlActualizar: '<?= base_url('leads/metaAdsCuentas/actualizar') ?>',
        urlGuardar: '<?= base_url('leads/metaAdsCuentas/guardar') ?>',
        csrfHash: '<?= csrf_hash() ?>'
    };
</script>
<script src="<?= base_url('assets/js/pages/cuentas_meta.js') ?>"></script>

<?= $this->endSection() ?>
