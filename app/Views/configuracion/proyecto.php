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
                <h3 class="card-title">Proyectos</h3>
                <button type="button" style="padding: 0px 12px;" data-toggle="modal"
                    class="btn btn-outline-secondary ml-4 nuevo">Nuevo</button>
            </div>
            <div class="card-body">
                <table id="tablaProyecto" class="table table-bordered table-striped" style="font-size: 14px !important;">
                    <thead>
                        <tr>
                            <th>Acción</th>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>NIT</th>
                            <th>Activo</th>
                            <th>Fecha Creación</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($empresas_clientes)): ?>
                            <?php foreach ($empresas_clientes as $row): ?>
                                <tr>
                                    <td class="text-center">
                                        <button type="button" data-toggle="modal" class="btn btn-sm btn-info btn-edit m-2" data-target="#modalProyecto"
                                            data-id="<?= $row['id_empresa'] ?>" 
                                            data-name="<?= $row['nombre'] ?>" data-nit="<?= $row['nit'] ?>"
                                            data-estado="<?= $row['activo'] ?>" data-creacion="<?= $row['fecha_creacion'] ?>">
                                            <i class="fas fa-edit"></i></button>

                                        <button type="button" class="btn btn-sm btn-danger btn-delete" data-toggle="modal" data-target="#exampleModal" data-id="<?= $row['id_empresa'] ?>"><i class="fas fa-trash"></i></button>
                                    </td>
                                    <td><?= $row['id_empresa'] ?></td>
                                    <td><?= $row['nombre'] ?></td>
                                    <td><?= $row['nit'] ?></td>
                                    <td>
                                        <?php if ($row['activo'] == 1): ?>
                                            <span class="badge bg-success">Activo</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $row['fecha_creacion'] ?></td>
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
<div class="modal fade" id="modalProyecto" tabindex="-1" role="dialog" aria-labelledby="proyectoModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title" id="proyectoModalLabel text-white">Editar Proyecto</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formProyecto">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <input type="hidden" name="pro_id" id="pro_id">
                    <div class="form-group">
                        <label for="proNombre">Nombre</label>
                        <input type="text" name="proNombre" id="proNombre" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="pronit">NIT</label>
                        <input type="text" name="pronit" id="pronit" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="proCreacion">Fecha creación</label>
                        <input type="text" name="proCreacion" id="proCreacion" class="form-control">
                    </div>
                    <div class="form-check">
                        <input type="hidden" name="proActivo" value="0">
                        <input class="form-check-input" type="checkbox" id="proActivo"
                            name="proActivo" value="1">
                        <label class="form-check-label" for="proActivo">
                            Activo
                        </label>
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
    const SiteConfig = {
        baseUrl: '<?= base_url() ?>',
        urlActualizar: '<?= base_url('configuracion/proyecto/actualizar') ?>',
        urlGuardar: '<?= base_url('configuracion/proyecto/guardar') ?>',
        csrfHash: '<?= csrf_hash() ?>'
    };
</script>
<script src="<?= base_url('assets/js/pages/proyecto.js') ?>"></script>

<?= $this->endSection() ?>