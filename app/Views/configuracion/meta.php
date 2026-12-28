<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="content-header">
    <div class="container-fluid">
        <h4 class="m-0"><?= $page_title ?></h4>
    </div>
</div>

<?php
$nombresMeses = [
    1 => 'Enero',
    2 => 'Febrero',
    3 => 'Marzo',
    4 => 'Abril',
    5 => 'Mayo',
    6 => 'Junio',
    7 => 'Julio',
    8 => 'Agosto',
    9 => 'Septiembre',
    10 => 'Octubre',
    11 => 'Noviembre',
    12 => 'Diciembre'
];
?>

<div class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-4">
                        <button type="button" data-toggle="modal"
                            class="btn btn-outline-secondary nuevo btn-sm">Nuevo</button>
                        <button type="button" id="btnMetaProyeccion" data-toggle="modal" data-target="#modalMetaProyeccion"
                            class="btn btn-outline-secondary btn-sm">Meta proyección</button>
                    </div>
                    <div class="col-md-3">
                        <select class="form-control form-control-sm" id="filtroMes" name="filtroMes">
                            <option value="" <?= empty($filtroMes) ? 'selected' : '' ?>>Mes...</option>
                            <?php foreach ($nombresMeses as $num => $nombre): ?>
                                <option value="<?= $num ?>" <?= (string) $filtroMes === (string) $num ? 'selected' : '' ?>><?= $nombre ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="filtroAno" id="filtroAno" class="form-control form-control-sm" placeholder="Año" value="<?= esc($filtroAno ?? '') ?>">
                    </div>
                    <div class="col-md-2">
                        <button type="button" id="btnFiltrar" class="btn btn-success btn-sm"> Consultar</button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table id="tablaMeta" class="table table-bordered table-striped" style="font-size: 14px !important;">
                    <thead>
                        <tr>
                            <th>Acción</th>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Mes</th>
                            <th>Año</th>
                            <th>Meta diaria</th>
                            <th>Meta mensual</th>
                            <th>% Meta Gross</th>
                            <th>Meta equipo</th>
                            <th>Meta monto</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($metas)): ?>
                            <?php foreach ($metas as $row): ?>
                                <tr>
                                    <td class="text-center">
                                        <button type="button" data-toggle="modal" class="btn btn-sm btn-info btn-edit m-2" data-target="#modalMeta"
                                            data-id="<?= $row['id_meta'] ?>"
                                            data-agente="<?= $row['id_agente'] ?>" data-mes="<?= $row['mes'] ?>"
                                            data-ano="<?= $row['ano'] ?>" data-diaria="<?= $row['meta_diaria'] ?>"
                                            data-gross="<?= $row['meta_gross'] ?>"
                                            data-equipo="<?= $row['meta_equipo'] ?>"
                                            data-dias="<?= $row['dias_laborados'] ?>"
                                            data-mensual="<?= $row['meta_mensual'] ?>"
                                            data-monto="<?= $row['meta_monto'] ?>">
                                            <i class="fas fa-edit"></i></button>

                                        <button type="button" class="btn btn-sm btn-danger btn-delete" data-toggle="modal" data-target="#exampleModal" data-id="<?= $row['id_meta'] ?>"><i class="fas fa-trash"></i></button>
                                    </td>
                                    <td><?= $row['id_meta'] ?></td>
                                    <td><?= $row['usuario'] ?></td>
                                    <td><?= $nombresMeses[$row['mes']] ?></td>
                                    <td><?= $row['ano'] ?></td>
                                    <td><?= $row['meta_diaria'] ?></td>
                                    <td><?= $row['meta_mensual'] ?></td>
                                    <td><?= $row['meta_gross'] ?></td>
                                    <td><?= $row['meta_equipo'] ?></td>
                                    <td><?= $row['meta_monto'] ?></td>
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
<div class="modal fade" id="modalMeta" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title" id="exampleModalLabel text-white">Editar meta</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formMeta">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <input type="hidden" name="meta_id" id="meta_id">
                    <div class="form-group">
                        <label for="metaNombre">Agente</label>
                        <select name="metaNombre" id="metaNombre" class="form-control" required>
                            <option value="">Seleccione...</option>
                            <option value="0">Todos</option>
                            <?php foreach ($usuarios as $c): ?>
                                <option value="<?= $c['id_usuario'] ?>">
                                    <?= esc($c['nombre']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>
                    <div class="form-group">
                        <label for="metaMes">Mes</label>
                        <select class="form-control" id="metaMes" name="metaMes" required>
                            <option selected disabled value="">Seleccione...</option>
                            <option value=1>Enero</option>
                            <option value=2>febrero</option>
                            <option value=3>Marzo</option>
                            <option value=4>Abril</option>
                            <option value=5>Mayo</option>
                            <option value=6>Junio</option>
                            <option value=7>Julio</option>
                            <option value=8>Agosto</option>
                            <option value=9>Septiembre</option>
                            <option value=10>Octubre</option>
                            <option value=11>Noviembre</option>
                            <option value=12>Diciembre</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="metaAno">Año</label>
                        <input type="text" name="metaAno" id="metaAno" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="metaDia">Meta diaria</label>
                        <input type="text" name="metaDia" id="metaDia" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="metaMensual">Meta mensual</label>
                        <input type="text" name="metaMensual" id="metaMensual" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="metaGross">% Meta GROSS</label>
                        <input type="text" name="metaGross" id="metaGross" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="metaEquipo">Meta equipo</label>
                        <input type="text" name="metaEquipo" id="metaEquipo" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="metaMonto">Meta monto</label>
                        <input type="text" name="metaMonto" id="metaMonto" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="metaDias">Dias laborados</label>
                        <input type="text" name="metaDias" id="metaDias" class="form-control" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-info">Guardar Cambios</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="modalMetaProyeccion" tabindex="-1" role="dialog" aria-labelledby="modalMetaProyeccionLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title text-white" id="modalMetaProyeccionLabel">Meta proyección</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formMetaProyeccion">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="valorProyeccion">Meta proyección (ventas por día por agente)</label>
                        <input type="number" step="0.01" min="0.01" name="valorProyeccion" id="valorProyeccion"
                            class="form-control" value="<?= esc($metaProyeccion ?? 6) ?>" required>
                        <small class="form-text text-muted">Se usa como línea de referencia en la gráfica de ventas por agente del Dashboard.</small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-info">Guardar Cambios</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- fin de modal -->

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Definimos las rutas aquí porque este archivo SÍ procesa PHP
    const SiteConfig = {
        baseUrl: '<?= base_url() ?>',
        urlIndex: '<?= base_url('configuracion/meta') ?>',
        urlActualizar: '<?= base_url('configuracion/meta/actualizar') ?>',
        urlGuardar: '<?= base_url('configuracion/meta/guardar') ?>',
        urlEliminar: '<?= base_url('configuracion/meta/eliminar') ?>',
        urlGuardarProyeccion: '<?= base_url('configuracion/meta/proyeccion/guardar') ?>',
        csrfHash: '<?= csrf_hash() ?>'
    };
</script>
<script src="<?= base_url('assets/js/pages/metas.js') ?>"></script>

<?= $this->endSection() ?>