<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark"><i class="fas fa-sliders-h mr-2 text-primary"></i>Matrices de Calidad · <?= esc($nombreCampana) ?></h1>
            <small class="text-muted">Parametriza los criterios y pesos de evaluación para esta campaña.</small>
        </div>
        <div class="mt-2 mt-sm-0">
            <button type="button" class="btn btn-outline-primary btn-sm" data-toggle="modal" data-target="#modalClonar">
                <i class="fas fa-copy mr-1"></i> Clonar desde plantilla
            </button>
            <button type="button" class="btn btn-primary btn-sm ml-1" data-toggle="modal" data-target="#modalNuevaVersion">
                <i class="fas fa-plus mr-1"></i> Nueva matriz desde cero
            </button>
        </div>
    </div>
</div>

<div class="card card-outline card-primary">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead class="thead-light">
                <tr>
                    <th>Código</th>
                    <th>Nombre de la matriz</th>
                    <th class="text-center">Criterios</th>
                    <th class="text-center">Suma de Pesos</th>
                    <th class="text-center">Estado</th>
                    <th class="text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($versiones)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Esta campaña aún no tiene matrices configuradas. Crea una nueva o clona una plantilla existente.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($versiones as $v):
                        $pesoOk = abs($v['suma_pesos'] - 100.0) <= 0.001;
                    ?>
                        <tr>
                            <td class="font-weight-bold"><?= esc($v['codigo']) ?></td>
                            <td>
                                <strong><?= esc($v['nombre']) ?></strong>
                                <?php if (!empty($v['descripcion'])): ?>
                                    <div class="small text-muted"><?= esc($v['descripcion']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="text-center"><span class="badge badge-info"><?= (int)$v['total_criterios'] ?> criterios</span></td>
                            <td class="text-center">
                                <span class="badge badge-<?= $pesoOk ? 'success' : 'warning' ?>">
                                    <?= number_format($v['suma_pesos'], 0) ?>% <?= $pesoOk ? 'OK' : '(Debe ser 100%)' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <?php if ($v['activa']): ?>
                                    <span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i>ACTIVA</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Inactiva</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-right">
                                <a href="<?= base_url('matriz-calidad/editar/' . $v['id']) ?>" class="btn btn-xs btn-outline-primary">
                                    <i class="fas fa-edit mr-1"></i> Configurar criterios
                                </a>
                                <?php if (!$v['activa'] && $pesoOk): ?>
                                    <form method="post" action="<?= base_url('matriz-calidad/activar/' . $v['id']) ?>" class="d-inline">
                                        <button type="submit" class="btn btn-xs btn-success ml-1">
                                            <i class="fas fa-check mr-1"></i> Activar
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Nueva Versión -->
<div class="modal fade" id="modalNuevaVersion" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" action="<?= base_url('matriz-calidad/crear-version') ?>" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nueva matriz para esta campaña</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Código corto (ej. v1, v2) *</label>
                    <input type="text" name="codigo" class="form-control" maxlength="20" placeholder="v1" required>
                </div>
                <div class="form-group">
                    <label>Nombre descriptivo *</label>
                    <input type="text" name="nombre" class="form-control" maxlength="150" placeholder="Matriz Ventas Móvil · 2026" required>
                </div>
                <div class="form-group mb-0">
                    <label>Descripción</label>
                    <textarea name="descripcion" rows="2" class="form-control"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Crear y configurar etapas</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Clonar Plantilla -->
<div class="modal fade" id="modalClonar" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" action="<?= base_url('matriz-calidad/clonar-base') ?>" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Clonar desde una matriz existente</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Matriz base a copiar *</label>
                    <select name="origen_id" class="form-control" required>
                        <?php foreach ($plantillas as $p): ?>
                            <option value="<?= $p['id'] ?>">
                                [<?= esc($p['nombre_campana'] ?? ('Campaña #' . $p['id_campana'])) ?>] <?= esc($p['codigo'] . ' · ' . $p['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Nuevo código *</label>
                    <input type="text" name="codigo" class="form-control" maxlength="20" placeholder="v1" required>
                </div>
                <div class="form-group mb-0">
                    <label>Nuevo nombre *</label>
                    <input type="text" name="nombre" class="form-control" maxlength="150" placeholder="Matriz Campaña Actual" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Clonar matriz</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function() {
    <?php if (session()->getFlashdata('success')): ?>
        Swal.fire('Listo', '<?= esc(session()->getFlashdata('success'), 'js') ?>', 'success');
    <?php elseif (session()->getFlashdata('error')): ?>
        Swal.fire('Atención', '<?= esc(session()->getFlashdata('error'), 'js') ?>', 'error');
    <?php endif; ?>
});
</script>
<?= $this->endSection() ?>