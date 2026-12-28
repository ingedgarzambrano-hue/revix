<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .lvl-badge { font-weight: 700; text-transform: uppercase; letter-spacing: .5px; padding: 4px 10px; border-radius: 99px; color: #fff; font-size: 11px; }
    .n-exc { background: #1a7f4b; } .n-bue { background: #2f7d9a; } .n-des { background: #b58a00; } .n-baj { background: #d9680b; } .n-cri { background: #b3261e; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center flex-wrap">
        <h1 class="m-0 text-dark"><i class="fas fa-clipboard-check mr-2 text-primary"></i>Panel de Calidad</h1>
        <div class="mt-2 mt-sm-0">
            <a href="<?= base_url('auditorias/nueva') ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-plus mr-1"></i> Nueva auditoría
            </a>
            <?php
            $qs = http_build_query(array_filter($filtros, fn($v) => $v !== ''));
            ?>
            <a href="<?= base_url('auditorias/exportarCsv') . ($qs ? '?' . $qs : '') ?>" class="btn btn-outline-success btn-sm ml-1">
                <i class="fas fa-file-csv mr-1"></i> Descargar CSV
            </a>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="card card-outline card-primary">
    <div class="card-body py-2">
        <form id="filtrosPanel" method="get" action="<?= base_url('auditorias') ?>" class="row align-items-end">
            <div class="col-md-2 col-sm-6 mb-2">
                <label class="small font-weight-bold mb-1">Asesor</label>
                <select name="asesor" class="form-control form-control-sm">
                    <option value="">Todos</option>
                    <?php foreach ($asesores as $a): ?>
                        <option value="<?= esc($a) ?>" <?= $filtros['asesor'] === $a ? 'selected' : '' ?>><?= esc($a) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 col-sm-6 mb-2">
                <label class="small font-weight-bold mb-1">Auditor</label>
                <select name="auditor" class="form-control form-control-sm">
                    <option value="">Todos</option>
                    <?php foreach ($auditores as $au): ?>
                        <option value="<?= esc($au) ?>" <?= $filtros['auditor'] === $au ? 'selected' : '' ?>><?= esc($au) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 col-sm-6 mb-2">
                <label class="small font-weight-bold mb-1">Versión</label>
                <select name="version" class="form-control form-control-sm">
                    <option value="">Todas</option>
                    <?php foreach ($versiones as $v): ?>
                        <option value="<?= esc($v['codigo']) ?>" <?= $filtros['version'] === $v['codigo'] ? 'selected' : '' ?>>
                            <?= esc($v['codigo'] . ' · ' . $v['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 col-sm-6 mb-2">
                <label class="small font-weight-bold mb-1">Seguimiento</label>
                <select name="estado" class="form-control form-control-sm">
                    <option value="">Todos</option>
                    <option value="PENDIENTE" <?= $filtros['estado'] === 'PENDIENTE' ? 'selected' : '' ?>>Pendiente</option>
                    <option value="REALIZADO" <?= $filtros['estado'] === 'REALIZADO' ? 'selected' : '' ?>>Realizado</option>
                    <option value="NO_APLICA" <?= $filtros['estado'] === 'NO_APLICA' ? 'selected' : '' ?>>No aplica</option>
                </select>
            </div>
            <div class="col-md-2 col-sm-6 mb-2">
                <label class="small font-weight-bold mb-1">Crítico</label>
                <select name="critico" class="form-control form-control-sm">
                    <option value="">Todos</option>
                    <option value="si" <?= $filtros['critico'] === 'si' ? 'selected' : '' ?>>Con hallazgo crítico</option>
                    <option value="no" <?= $filtros['critico'] === 'no' ? 'selected' : '' ?>>Sin hallazgo crítico</option>
                </select>
            </div>
            <div class="col-md-2 col-sm-6 mb-2">
                <label class="small font-weight-bold mb-1">Desde / Hasta</label>
                <div class="input-group input-group-sm">
                    <input type="date" name="desde" value="<?= esc($filtros['desde']) ?>" class="form-control" title="Desde">
                    <input type="date" name="hasta" value="<?= esc($filtros['hasta']) ?>" class="form-control" title="Hasta">
                </div>
            </div>
            <div class="col-12 text-right mb-1">
                <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-filter mr-1"></i> Filtrar</button>
                <?php if (array_filter($filtros, fn($v) => $v !== '')): ?>
                    <a href="<?= base_url('auditorias') ?>" class="btn btn-sm btn-default">Limpiar</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php if (empty($auditorias)): ?>
    <div class="card">
        <div class="card-body text-center py-5 text-muted">
            <h5>No hay auditorías registradas con los filtros actuales.</h5>
            <a href="<?= base_url('auditorias/nueva') ?>" class="btn btn-primary mt-2">Registrar primera auditoría</a>
        </div>
    </div>
<?php else: ?>
    <!-- KPIs -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3><?= $resumen['total'] ?></h3>
                    <p>Auditorías evaluadas</p>
                </div>
                <div class="icon"><i class="fas fa-headphones"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3><?= number_format($resumen['promedio'], 2, ',', '.') ?>%</h3>
                    <p>Calificación promedio</p>
                </div>
                <div class="icon"><i class="fas fa-award"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3><?= $resumen['criticas'] ?></h3>
                    <p>Con hallazgo crítico</p>
                </div>
                <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3><?= $resumen['porcentajeBajo'] ?>%</h3>
                    <p>Por debajo de 85%</p>
                </div>
                <div class="icon"><i class="fas fa-chart-line"></i></div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Distribución por nivel -->
        <div class="col-md-5">
            <div class="card">
                <div class="card-header"><h3 class="card-title font-weight-bold">Distribución por nivel</h3></div>
                <div class="card-body">
                    <?php
                    $cssMapa = ['Excelente' => 'n-exc', 'Bueno' => 'n-bue', 'En desarrollo' => 'n-des', 'Bajo' => 'n-baj', 'Crítico' => 'n-cri'];
                    foreach ($resumen['porNivel'] as $niv => $cant):
                        $pct = round($cant * 100 / max($resumen['total'], 1), 1);
                    ?>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small font-weight-bold">
                                <span><?= esc($niv) ?></span>
                                <span><?= $cant ?> (<?= $pct ?>%)</span>
                            </div>
                            <div class="progress progress-xs">
                                <div class="progress-bar <?= $cssMapa[$niv] ?? 'bg-secondary' ?>" style="width: <?= $pct ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Cumplimiento por etapa -->
        <div class="col-md-7">
            <div class="card">
                <div class="card-header"><h3 class="card-title font-weight-bold">Cumplimiento por etapa (menor a mayor)</h3></div>
                <div class="card-body" style="max-height: 290px; overflow-y: auto;">
                    <?php foreach ($resumen['porEtapa'] as $et):
                        $bar = $et['porcentaje'] >= 95 ? 'bg-success' : ($et['porcentaje'] >= 85 ? 'bg-warning' : 'bg-danger');
                    ?>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small">
                                <span><strong><?= sprintf('%02d', $et['numero']) ?></strong> <?= esc($et['nombre']) ?></span>
                                <span class="font-weight-bold"><?= number_format($et['porcentaje'], 1, ',', '.') ?>%</span>
                            </div>
                            <div class="progress progress-xs">
                                <div class="progress-bar <?= $bar ?>" style="width: <?= $et['porcentaje'] ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Ranking por asesor -->
    <div class="card">
        <div class="card-header"><h3 class="card-title font-weight-bold">Resumen por asesor</h3></div>
        <div class="card-body table-responsive p-0">
            <table class="table table-sm table-hover mb-0">
                <thead>
                    <tr>
                        <th>Asesor</th>
                        <th class="text-right">Auditorías</th>
                        <th class="text-right">Promedio</th>
                        <th>Nivel</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resumen['porAsesor'] as $as): ?>
                        <tr>
                            <td><?= esc($as['asesor']) ?></td>
                            <td class="text-right"><?= $as['cantidad'] ?></td>
                            <td class="text-right font-weight-bold"><?= number_format($as['promedio'], 2, ',', '.') ?>%</td>
                            <td><span class="lvl-badge n-<?= esc($as['nivel_css']) ?>"><?= esc($as['nivel']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Listado de auditorías -->
    <div class="card">
        <div class="card-header"><h3 class="card-title font-weight-bold">Auditorías registradas</h3></div>
        <div class="card-body table-responsive">
            <table id="tablaAuditorias" class="table table-bordered table-striped table-sm w-100">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fecha</th>
                        <th>Asesor</th>
                        <th>Cuenta</th>
                        <th>Auditor</th>
                        <th>Tipo</th>
                        <th class="text-right">Puntaje</th>
                        <th>Nivel</th>
                        <th>Estado / Alertas</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($auditorias as $a): ?>
                        <tr>
                            <td>#<?= $a['id'] ?></td>
                            <td><?= esc($a['fecha']) ?></td>
                            <td><?= esc($a['asesor']) ?></td>
                            <td><?= esc($a['numero_cuenta']) ?></td>
                            <td><?= esc($a['auditor']) ?></td>
                            <td><?= esc($a['tipo_escucha']) ?></td>
                            <td class="text-right font-weight-bold"><?= number_format((float)$a['puntaje_total'], 2, ',', '.') ?>%</td>
                            <td><span class="lvl-badge n-<?= esc($a['nivel_css']) ?>"><?= esc($a['nivel']) ?></span></td>
                            <td>
                                <?php if ($a['es_critica']): ?>
                                    <span class="badge badge-danger">Crítico</span>
                                <?php endif; ?>
                                <?php if ($a['estado_seguimiento'] === 'PENDIENTE'): ?>
                                    <span class="badge badge-warning">Seguimiento pendiente</span>
                                <?php elseif ($a['estado_seguimiento'] === 'REALIZADO'): ?>
                                    <span class="badge badge-success">Seguimiento OK</span>
                                <?php endif; ?>
                                <span class="badge badge-light border"><?= esc($a['version_codigo']) ?></span>
                            </td>
                            <td>
                                <a href="<?= base_url('auditorias/detalle/' . $a['id']) ?>" class="btn btn-xs btn-outline-primary">
                                    <i class="fas fa-eye"></i> Detalle
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function() {
    if ($('#tablaAuditorias').length) {
        $('#tablaAuditorias').DataTable({
            order: [[0, 'desc']],
            pageLength: 25,
            language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' }
        });
    }
    <?php if (session()->getFlashdata('success')): ?>
        Swal.fire('Listo', '<?= esc(session()->getFlashdata('success'), 'js') ?>', 'success');
    <?php elseif (session()->getFlashdata('error')): ?>
        Swal.fire('Atención', '<?= esc(session()->getFlashdata('error'), 'js') ?>', 'error');
    <?php endif; ?>
});
</script>
<?= $this->endSection() ?>