<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    body.con-barra .content-wrapper { padding-bottom: 95px; }
    .stage-card.missing { border: 2px solid #dc3545 !important; }
    .seg-group { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; }
    .seg-group input[type="radio"] { position: absolute; opacity: 0; pointer-events: none; }
    .seg-group label {
        border: 1px solid #ced4da; border-radius: 6px; padding: 8px 6px; text-align: center;
        cursor: pointer; font-weight: 600; font-size: 13px; background: #f8f9fa; margin: 0;
        display: flex; flex-direction: column; justify-content: center; transition: all .15s;
    }
    .seg-group label span { font-weight: 400; font-size: 11px; color: #6c757d; }
    .seg-group input:checked + label.opt-c { background: #e3f4ea; border-color: #1a7f4b; color: #1a7f4b; }
    .seg-group input:checked + label.opt-p { background: #fdf1dc; border-color: #b26a00; color: #b26a00; }
    .seg-group input:checked + label.opt-n { background: #fbe5e3; border-color: #b3261e; color: #b3261e; }
    .seg-group input:checked + label span { color: inherit; }
    .score-bar {
        position: fixed; left: 0; right: 0; bottom: 0; background: #fff; border-top: 2px solid #dee2e6;
        padding: 10px 24px; z-index: 1035; box-shadow: 0 -2px 10px rgba(0,0,0,.08);
    }
    .score-num { font-size: 28px; font-weight: 800; line-height: 1; font-variant-numeric: tabular-nums; }
    .lvl-pill { font-size: 12px; font-weight: 700; text-transform: uppercase; padding: 4px 12px; border-radius: 99px; color: #fff; background: #6c757d; }
    .n-exc { background: #1a7f4b !important; } .n-bue { background: #2f7d9a !important; }
    .n-des { background: #b58a00 !important; } .n-baj { background: #d9680b !important; } .n-cri { background: #b3261e !important; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$hoy      = date('Y-m-d');
$niveles  = implode(';', array_map(fn($n) => "{$n['minimo']}|{$n['nombre']}|{$n['css']}", $version['niveles']));
$grupos   = array_unique(array_column($version['etapas'], 'grupo'));
$itemsSel = $datos['items'] ?? [];
$obsSel   = $datos['obs'] ?? [];
?>
<div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <div>
            <h1 class="m-0 text-dark">Nueva Auditoría</h1>
            <small class="text-muted"><?= esc($version['nombre']) ?></small>
        </div>
        <a href="<?= base_url('auditorias') ?>" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Volver al panel
        </a>
    </div>
</div>

<?php if (!empty($errores)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0 pl-3">
            <?php foreach ($errores as $err): ?>
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form id="formAuditoria" method="post" action="<?= base_url('auditorias/guardar') ?>" novalidate>
    <!-- Identificación -->
    <div class="card card-primary card-outline">
        <div class="card-header"><h3 class="card-title font-weight-bold">1. Identificación</h3></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-2 col-sm-6 form-group">
                    <label>Fecha de auditoría *</label>
                    <input type="date" name="fecha" class="form-control" value="<?= esc($datos['fecha'] ?? $hoy) ?>" max="<?= $hoy ?>" required>
                </div>
                <div class="col-md-3 col-sm-6 form-group">
                    <label>Auditor</label>
                    <input type="text" class="form-control bg-light" value="<?= esc($auditor) ?>" readonly>
                </div>
                <div class="col-md-3 col-sm-6 form-group">
                    <label>Asesor evaluado *</label>
                    <select name="asesor" id="selectAsesor" class="form-control select2" required>
                        <option value="">Seleccione un asesor…</option>
                        <?php foreach ($asesores as $as):
                            $nombreAsesor = trim((string)$as['nombre_completo']);
                        ?>
                            <option value="<?= esc($nombreAsesor) ?>" <?= ($datos['asesor'] ?? '') === $nombreAsesor ? 'selected' : '' ?>>
                                <?= esc($nombreAsesor) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 col-sm-6 form-group">
                    <label>Número de cuenta *</label>
                    <input type="text" name="cuenta" class="form-control" value="<?= esc($datos['cuenta'] ?? '') ?>" maxlength="80" required>
                </div>
                <div class="col-md-2 col-sm-12 form-group">
                    <label>Tipo de escucha *</label>
                    <select name="tipo" class="form-control">
                        <?php foreach (\App\Libraries\Calidad\Catalogo::TIPOS_ESCUCHA as $t): ?>
                            <option value="<?= esc($t) ?>" <?= ($datos['tipo'] ?? '') === $t ? 'selected' : '' ?>><?= esc($t) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Etapas por grupo -->
    <?php foreach ($grupos as $grupo): ?>
        <h5 class="text-uppercase text-muted font-weight-bold mt-4 mb-2"><?= esc($grupo) ?></h5>
        <?php foreach ($version['etapas'] as $e):
            if ($e['grupo'] !== $grupo) continue;
            $crits = array_filter($version['criterios'], fn($c) => $c['etapa'] === $e['codigo']);
        ?>
            <div class="card stage-card" id="s_<?= esc($e['codigo']) ?>" data-etapa="<?= esc($e['codigo']) ?>" data-nombre="<?= esc($e['numero'] . ' ' . $e['nombre']) ?>">
                <div class="card-header d-flex justify-content-between align-items-center py-2">
                    <div>
                        <span class="badge badge-primary mr-1">ETAPA <?= sprintf('%02d', $e['numero']) ?></span>
                        <strong class="h6 mb-0"><?= esc($e['nombre']) ?></strong>
                    </div>
                    <span class="badge badge-dark" style="font-size: 14px;"><?= $e['peso'] ?>% peso</span>
                </div>
                <div class="card-body py-3">
                    <p class="text-muted small mb-2"><?= esc($e['descripcion']) ?></p>
                    <?php if (!empty($e['regla'])): ?>
                        <div class="alert alert-warning py-2 px-3 small">
                            <strong>Límite de actuación:</strong> <?= esc($e['regla']) ?>
                        </div>
                    <?php endif; ?>

                    <?php foreach ($crits as $c):
                        $tieneSub = !empty($e['items']);
                        $wFloat   = $c['peso']->aFloat();
                    ?>
                        <div class="<?= $tieneSub ? 'border-top pt-2 mt-2' : '' ?>">
                            <?php if ($tieneSub): ?>
                                <div class="d-flex justify-content-between small font-weight-bold mb-1">
                                    <span><?= esc($c['nombre']) ?></span>
                                    <span class="text-muted"><?= number_format($wFloat, 2, ',', '.') ?>%</span>
                                </div>
                                <p class="text-muted small mb-2"><?= esc($c['descripcion']) ?></p>
                            <?php endif; ?>

                            <div class="seg-group" role="radiogroup">
                                <?php foreach ($version['opciones'] as $op):
                                    $idRadio = $c['codigo'] . '_' . $op['codigo'];
                                    $checked = (($itemsSel[$c['codigo']] ?? '') === $op['codigo']) ? 'checked' : '';
                                    $fFloat  = $op['factor']->aFloat();
                                ?>
                                    <div>
                                        <input type="radio"
                                               name="items[<?= esc($c['codigo']) ?>]"
                                               id="<?= esc($idRadio) ?>"
                                               value="<?= esc($op['codigo']) ?>"
                                               data-w="<?= $wFloat ?>"
                                               data-f="<?= $fFloat ?>"
                                               data-etapa="<?= esc($e['codigo']) ?>"
                                               <?= $checked ?>>
                                        <label class="opt-<?= esc($op['codigo']) ?>" for="<?= esc($idRadio) ?>">
                                            <?= esc($op['nombre']) ?>
                                            <span><?= (int)round($fFloat * 100) ?>% del peso</span>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <div class="form-group mt-3 mb-0">
                        <label class="small text-muted mb-1">Observación (qué se escuchó, minuto de la llamada)</label>
                        <textarea name="obs[<?= esc($e['codigo']) ?>]" rows="2" class="form-control form-control-sm" maxlength="10000"><?= esc($obsSel[$e['codigo']] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endforeach; ?>

    <!-- Controles críticos -->
    <div class="card card-danger card-outline mt-4">
        <div class="card-header"><h3 class="card-title font-weight-bold">Controles críticos</h3></div>
        <div class="card-body">
            <div class="custom-control custom-checkbox mb-2">
                <input type="checkbox" class="custom-control-input" id="critInfo" name="crit_info" value="1" <?= !empty($datos['crit_info']) ? 'checked' : '' ?>>
                <label class="custom-control-label" for="critInfo">
                    <strong>Información comercial incorrecta</strong>
                    <span class="d-block text-muted small">Se ofrecieron beneficios, valores o condiciones que no corresponden.</span>
                </label>
            </div>
            <div class="custom-control custom-checkbox mb-3">
                <input type="checkbox" class="custom-control-input" id="critAcep" name="crit_acep" value="1" <?= !empty($datos['crit_acep']) ? 'checked' : '' ?>>
                <label class="custom-control-label" for="critAcep">
                    <strong>Venta sin aceptación informada</strong>
                    <span class="d-block text-muted small">El cliente no comprende o no tiene claridad sobre lo contratado. Se escala como hallazgo crítico.</span>
                </label>
            </div>
            <div class="form-group mb-0">
                <label class="small font-weight-bold">Detalle del hallazgo crítico</label>
                <textarea name="crit_det" rows="2" class="form-control" maxlength="10000"><?= esc($datos['crit_det'] ?? '') ?></textarea>
            </div>
        </div>
    </div>

    <!-- Resultado y mejora -->
    <div class="card card-secondary card-outline mb-5">
        <div class="card-header"><h3 class="card-title font-weight-bold">Resultado y compromiso de mejora</h3></div>
        <div class="card-body">
            <div class="form-group">
                <label>Hallazgos</label>
                <textarea name="hallazgos" rows="2" class="form-control" maxlength="10000"><?= esc($datos['hallazgos'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>Fortalezas</label>
                <textarea name="fortalezas" rows="2" class="form-control" maxlength="10000"><?= esc($datos['fortalezas'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>Compromiso de mejora del asesor</label>
                <textarea name="compromiso" rows="2" class="form-control" maxlength="10000"><?= esc($datos['compromiso'] ?? '') ?></textarea>
            </div>
            <div class="row">
                <div class="col-md-6 form-group mb-0">
                    <label>Responsable del seguimiento</label>
                    <select name="responsable" class="form-control">
                        <option value="">Seleccionar…</option>
                        <?php foreach (\App\Libraries\Calidad\Catalogo::RESPONSABLES as $r): ?>
                            <option value="<?= esc($r) ?>" <?= ($datos['responsable'] ?? '') === $r ? 'selected' : '' ?>><?= esc($r) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 form-group mb-0">
                    <label>Fecha de nueva revisión</label>
                    <input type="date" name="revision" class="form-control" value="<?= esc($datos['revision'] ?? '') ?>">
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Barra fija inferior -->
<div class="score-bar" id="scoreBar" data-niveles="<?= esc($niveles) ?>" data-total="<?= count($version['criterios']) ?>">
    <div class="container d-flex align-items-center justify-content-between flex-wrap" style="max-width: 960px;">
        <div class="d-flex align-items-center">
            <span class="score-num mr-3" id="scoreN">0%</span>
            <span class="lvl-pill mr-3" id="lvlN">Sin calificar</span>
            <span class="text-muted small" id="prog">0 de <?= count($version['criterios']) ?> criterios evaluados</span>
        </div>
        <button type="submit" form="formAuditoria" id="btnEnviar" class="btn btn-primary font-weight-bold">
            <i class="fas fa-save mr-1"></i> Guardar auditoría
        </button>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/pages/auditoria.js') ?>?v=1"></script>
<?= $this->endSection() ?>