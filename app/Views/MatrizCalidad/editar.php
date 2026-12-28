<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="m-0 text-dark"><?= esc($version['nombre']) ?> <small class="text-muted">(<?= esc($version['codigo']) ?>)</small></h1>
            <span class="badge badge-<?= $sumaPesos === 100 ? 'success' : 'warning' ?>" style="font-size: 13px;">
                Suma actual de pesos: <?= $sumaPesos ?>% / 100%
            </span>
        </div>
        <div class="mt-2 mt-sm-0">
            <a href="<?= base_url('matriz-calidad') ?>" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left mr-1"></i> Volver
            </a>
            <?php if (!$version['activa'] && $sumaPesos === 100): ?>
                <form method="post" action="<?= base_url('matriz-calidad/activar/' . $version['id']) ?>" class="d-inline">
                    <button type="submit" class="btn btn-sm btn-success ml-1">
                        <i class="fas fa-check mr-1"></i> Activar esta matriz
                    </button>
                </form>
            <?php endif; ?>
            <button type="button" class="btn btn-sm btn-primary ml-1" onclick="abrirModalEtapa()">
                <i class="fas fa-plus mr-1"></i> Agregar etapa / criterio
            </button>
        </div>
    </div>
</div>

<?php if ($tieneAuditorias): ?>
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle mr-1"></i>
        <strong>Nota:</strong> Esta versión ya tiene auditorías registradas. Las auditorías pasadas conservarán su fotografía de puntajes, pero si deseas cambiar la estructura para nuevas evaluaciones se recomienda <strong>clonar esta versión</strong> como una nueva (ej. <code>v3</code>).
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-hover mb-0">
            <thead class="thead-light">
                <tr>
                    <th style="width: 60px;">#</th>
                    <th>Grupo</th>
                    <th>Etapa y Sub-criterios</th>
                    <th class="text-center" style="width: 110px;">Peso Etapa</th>
                    <th class="text-right" style="width: 150px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($version['etapas'])): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            No hay etapas configuradas. Haz clic en <strong>Agregar etapa / criterio</strong> para comenzar.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($version['etapas'] as $e): ?>
                        <tr>
                            <td class="font-weight-bold text-center"><?= sprintf('%02d', $e['numero']) ?></td>
                            <td><span class="badge badge-light border"><?= esc($e['grupo']) ?></span></td>
                            <td>
                                <strong><?= esc($e['nombre']) ?></strong>
                                <div class="small text-muted"><?= esc($e['descripcion']) ?></div>
                                <?php if (!empty($e['regla'])): ?>
                                    <div class="small text-danger mt-1"><strong>Límite:</strong> <?= esc($e['regla']) ?></div>
                                <?php endif; ?>
                                <?php if (!empty($e['items'])): ?>
                                    <ul class="small mt-2 mb-0 pl-3">
                                        <?php foreach ($e['items'] as $it): ?>
                                            <li><strong><?= esc($it['nombre']) ?>:</strong> <?= esc($it['descripcion']) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </td>
                            <td class="text-center align-middle">
                                <span class="badge badge-primary" style="font-size: 14px;"><?= $e['peso'] ?>%</span>
                            </td>
                            <td class="text-right align-middle">
                                <button type="button" class="btn btn-xs btn-outline-primary"
                                        onclick='abrirModalEtapa(<?= json_encode($e, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form method="post" action="<?= base_url('matriz-calidad/eliminar-etapa/' . $version['id'] . '/' . $e['id']) ?>"
                                      class="d-inline" onsubmit="return confirm('¿Eliminar esta etapa y sus criterios?');">
                                    <button type="submit" class="btn btn-xs btn-outline-danger ml-1">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Agregar / Editar Etapa -->
<div class="modal fade" id="modalEtapa" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="post" action="<?= base_url('matriz-calidad/guardar-etapa/' . $version['id']) ?>" class="modal-content">
            <input type="hidden" name="etapa_id" id="etapaId" value="0">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEtapaTitulo">Configurar Etapa</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-2 form-group">
                        <label>Orden (#) *</label>
                        <input type="number" name="numero" id="etapaNumero" class="form-control" min="1" max="50" required>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Bloque / Grupo *</label>
                        <input type="text" name="grupo" id="etapaGrupo" class="form-control" list="listaGrupos" required>
                        <datalist id="listaGrupos">
                            <option value="Preparar y conducir">
                            <option value="Entender y convertir">
                            <option value="Confirmar y acompañar">
                        </datalist>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Nombre de la etapa *</label>
                        <input type="text" name="nombre" id="etapaNombre" class="form-control" maxlength="150" required>
                    </div>
                    <div class="col-md-2 form-group">
                        <label>Peso (%) *</label>
                        <input type="number" name="peso" id="etapaPeso" class="form-control" min="1" max="100" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Descripción / Guía de evaluación</label>
                    <textarea name="descripcion" id="etapaDescripcion" rows="2" class="form-control"></textarea>
                </div>
                <div class="form-group">
                    <label>Regla o límite de actuación (opcional)</label>
                    <input type="text" name="regla" id="etapaRegla" class="form-control">
                </div>

                <hr>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <strong>Sub-criterios (opcional)</strong>
                        <small class="d-block text-muted">Si la etapa se divide en varios puntos calificables (ej. 3 intentos), el peso de la etapa se repartirá en partes exactas iguales entre ellos.</small>
                    </div>
                    <button type="button" class="btn btn-xs btn-outline-success" onclick="agregarSubCriterio()">
                        <i class="fas fa-plus mr-1"></i> Añadir sub-criterio
                    </button>
                </div>
                <div id="contenedorSubCriterios"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar etapa</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function agregarSubCriterio(nombre = '', desc = '') {
    const html = `
        <div class="form-row align-items-center mb-2 sub-row">
            <div class="col-md-5">
                <input type="text" name="sub_nombre[]" class="form-control form-control-sm" placeholder="Nombre del sub-criterio" value="${nombre.replace(/"/g, '&quot;')}" required>
            </div>
            <div class="col-md-6">
                <input type="text" name="sub_desc[]" class="form-control form-control-sm" placeholder="Descripción breve" value="${desc.replace(/"/g, '&quot;')}">
            </div>
            <div class="col-md-1 text-right">
                <button type="button" class="btn btn-xs btn-danger" onclick="$(this).closest('.sub-row').remove()"><i class="fas fa-times"></i></button>
            </div>
        </div>`;
    $('#contenedorSubCriterios').append(html);
}

function abrirModalEtapa(etapa = null) {
    $('#contenedorSubCriterios').empty();
    if (etapa) {
        $('#modalEtapaTitulo').text('Editar Etapa #' + etapa.numero);
        $('#etapaId').val(etapa.id);
        $('#etapaNumero').val(etapa.numero);
        $('#etapaGrupo').val(etapa.grupo);
        $('#etapaNombre').val(etapa.nombre);
        $('#etapaPeso').val(etapa.peso);
        $('#etapaDescripcion').val(etapa.descripcion || '');
        $('#etapaRegla').val(etapa.regla || '');
        if (etapa.items && etapa.items.length) {
            etapa.items.forEach(it => agregarSubCriterio(it.nombre, it.descripcion || ''));
        }
    } else {
        $('#modalEtapaTitulo').text('Nueva Etapa');
        $('#etapaId').val(0);
        $('#etapaNumero').val(<?= count($version['etapas']) + 1 ?>);
        $('#etapaGrupo').val('');
        $('#etapaNombre').val('');
        $('#etapaPeso').val('');
        $('#etapaDescripcion').val('');
        $('#etapaRegla').val('');
    }
    $('#modalEtapa').modal('show');
}

$(function() {
    <?php if (session()->getFlashdata('success')): ?>
        Swal.fire('Listo', '<?= esc(session()->getFlashdata('success'), 'js') ?>', 'success');
    <?php elseif (session()->getFlashdata('error')): ?>
        Swal.fire('Atención', '<?= esc(session()->getFlashdata('error'), 'js') ?>', 'error');
    <?php endif; ?>
});
</script>
<?= $this->endSection() ?>