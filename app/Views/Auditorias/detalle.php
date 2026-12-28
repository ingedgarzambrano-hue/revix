<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .lvl-badge { font-weight: 700; text-transform: uppercase; padding: 4px 12px; border-radius: 99px; color: #fff; font-size: 12px; }
    .n-exc { background: #1a7f4b; } .n-bue { background: #2f7d9a; } .n-des { background: #b58a00; } .n-baj { background: #d9680b; } .n-cri { background: #b3261e; }
    .resp-c { color: #1a7f4b; font-weight: 700; } .resp-p { color: #b26a00; font-weight: 700; } .resp-n { color: #b3261e; font-weight: 700; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$a      = $auditoria;
$hoy    = date('Y-m-d');
$respTxt = ['c' => 'Cumple', 'p' => 'Cumple parcialmente', 'n' => 'No cumple'];
$estTxt  = ['NO_APLICA' => 'No aplica', 'PENDIENTE' => 'Pendiente', 'REALIZADO' => 'Realizado'];
?>
<div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <a href="<?= base_url('auditorias') ?>" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Volver al panel
        </a>
        <a href="<?= base_url('auditorias/nueva') ?>" class="btn btn-sm btn-primary">
            <i class="fas fa-plus mr-1"></i> Nueva auditoría
        </a>
    </div>
</div>

<!-- Cabecera -->
<div class="card card-outline card-primary">
    <div class="card-body d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <span class="badge badge-secondary">AUDITORÍA #<?= $a['id'] ?> · <?= esc($a['fecha']) ?></span>
            <h3 class="mt-1 mb-1 font-weight-bold"><?= esc($a['asesor']) ?> <small class="text-muted">· Cuenta <?= esc($a['numero_cuenta']) ?></small></h3>
            <p class="text-muted small mb-0">
                <?= esc($a['tipo_escucha']) ?> · Auditor: <strong><?= esc($a['auditor']) ?></strong> · <?= esc($a['version_nombre']) ?> · Registrada: <?= esc($a['creado_en']) ?>
            </p>
        </div>
        <div class="text-right mt-2 mt-sm-0">
            <div style="font-size: 36px; font-weight: 800; line-height: 1;"><?= number_format((float)$a['puntaje_total'], 2, ',', '.') ?>%</div>
            <span class="lvl-badge n-<?= esc($a['nivel_css']) ?>"><?= esc($a['nivel']) ?></span>
        </div>
    </div>
    <?php if ($a['crit_info'] || $a['crit_acep'] || !empty($a['detalle_critico'])): ?>
        <div class="card-footer bg-danger text-white">
            <?php if ($a['crit_info']): ?><div><strong>Crítico:</strong> Información comercial incorrecta</div><?php endif; ?>
            <?php if ($a['crit_acep']): ?><div><strong>Crítico:</strong> Venta sin aceptación informada</div><?php endif; ?>
            <?php if (!empty($a['detalle_critico'])): ?><div class="mt-1"><strong>Detalle crítico:</strong> <?= esc($a['detalle_critico']) ?></div><?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Calificación por etapa -->
<div class="card">
    <div class="card-header"><h3 class="card-title font-weight-bold">Calificación por etapa</h3></div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-sm mb-0">
            <thead class="thead-light">
                <tr>
                    <th>Etapa</th>
                    <th>Criterio</th>
                    <th>Respuesta</th>
                    <th class="text-right">Cumplimiento Etapa</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($version['etapas'] as $e):
                    $crits = array_values(array_filter($version['criterios'], fn($c) => $c['etapa'] === $e['codigo']));
                    $pctEt = $a['etapas_pct'][$e['codigo']] ?? null;
                    foreach ($crits as $idx => $c):
                        $r = $a['items'][$c['codigo']] ?? '';
                ?>
                    <tr>
                        <?php if ($idx === 0): ?>
                            <td rowspan="<?= count($crits) ?>" class="align-middle font-weight-bold">
                                <?= sprintf('%02d', $e['numero']) ?> <?= esc($e['nombre']) ?>
                            </td>
                        <?php endif; ?>
                        <td><?= $c['codigo'] === $e['codigo'] ? '—' : esc($c['nombre']) ?></td>
                        <td class="resp-<?= esc($r) ?>"><?= esc($respTxt[$r] ?? $r) ?></td>
                        <?php if ($idx === 0): ?>
                            <td rowspan="<?= count($crits) ?>" class="text-right align-middle font-weight-bold">
                                <?= $pctEt !== null ? number_format((float)$pctEt, 1, ',', '.') . '%' : '—' ?>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
                    <?php if (!empty($a['obs'][$e['codigo']])): ?>
                        <tr class="bg-light">
                            <td></td>
                            <td colspan="3" class="small text-muted"><strong>Observación:</strong> <?= esc($a['obs'][$e['codigo']]) ?></td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Resultado y mejora -->
<div class="card">
    <div class="card-header"><h3 class="card-title font-weight-bold">Resultado y mejora</h3></div>
    <div class="card-body">
        <p class="mb-2"><strong>Hallazgos:</strong> <?= esc($a['hallazgos'] ?: '—') ?></p>
        <p class="mb-2"><strong>Fortalezas:</strong> <?= esc($a['fortalezas'] ?: '—') ?></p>
        <p class="mb-2"><strong>Compromiso de mejora:</strong> <?= esc($a['compromiso'] ?: '—') ?></p>
        <p class="mb-0">
            <strong>Responsable del seguimiento:</strong> <?= esc($a['responsable_seguimiento'] ?: 'Sin asignar') ?>
            <?= !empty($a['fecha_revision']) ? ' · Nueva revisión: ' . esc($a['fecha_revision']) : '' ?>
        </p>
    </div>
</div>

<!-- Seguimiento -->
<div class="card card-outline card-info" id="seguimiento">
    <div class="card-header"><h3 class="card-title font-weight-bold">Seguimiento</h3></div>
    <div class="card-body">
        <p><strong>Estado actual:</strong> <?= esc($estTxt[$a['estado_seguimiento']] ?? $a['estado_seguimiento']) ?></p>

        <?php if (!empty($a['seguimientos'])): ?>
            <p class="font-weight-bold mb-1">Historial de seguimiento:</p>
            <ul class="pl-3">
                <?php foreach ($a['seguimientos'] as $s): ?>
                    <li class="mb-1">
                        <strong><?= $s['estado'] === 'REALIZADO' ? 'Realizado' : 'Reabierto / pendiente' ?></strong>
                        <?= !empty($s['fecha_seguimiento']) ? ' el ' . esc($s['fecha_seguimiento']) : '' ?>
                        <?= !empty($s['resultado']) ? ' · ' . esc($s['resultado']) : '' ?>
                        <?= !empty($s['observacion']) ? ' · ' . esc($s['observacion']) : '' ?>
                        <span class="text-muted small">(<?= esc(($s['registrado_por'] ? $s['registrado_por'] . ', ' : '') . $s['creado_en']) ?>)</span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <hr>
        <?php if ($a['estado_seguimiento'] !== 'REALIZADO'): ?>
            <form method="post" action="<?= base_url('auditorias/seguimiento/' . $a['id']) ?>">
                <input type="hidden" name="estado" value="REALIZADO">
                <div class="row">
                    <div class="col-md-3 form-group">
                        <label>Fecha del seguimiento</label>
                        <input type="date" name="fecha" class="form-control" value="<?= $hoy ?>" min="<?= esc($a['fecha']) ?>" max="<?= $hoy ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Resultado del seguimiento *</label>
                    <textarea name="resultado" rows="2" class="form-control" maxlength="10000" required></textarea>
                </div>
                <div class="form-group">
                    <label>Observación</label>
                    <textarea name="observacion" rows="2" class="form-control" maxlength="10000"></textarea>
                </div>
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="fas fa-check mr-1"></i> Marcar seguimiento realizado
                </button>
            </form>
        <?php else: ?>
            <form method="post" action="<?= base_url('auditorias/seguimiento/' . $a['id']) ?>">
                <input type="hidden" name="estado" value="PENDIENTE">
                <div class="form-group">
                    <label>Motivo para reabrir seguimiento (opcional)</label>
                    <textarea name="observacion" rows="2" class="form-control" maxlength="10000"></textarea>
                </div>
                <button type="submit" class="btn btn-warning btn-sm">
                    <i class="fas fa-redo mr-1"></i> Reabrir seguimiento
                </button>
            </form>
        <?php endif; ?>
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