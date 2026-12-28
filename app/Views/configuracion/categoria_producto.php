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
                            <th>Activo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($categorias_producto)): ?>
                            <?php foreach ($categorias_producto as $row): ?>
                                <tr>
                                    <td class="text-center">
                                        <button type="button" data-toggle="modal" class="btn btn-sm btn-info btn-edit m-2" data-target="#modalRol"
                                            data-id="<?= $row['id_categoria'] ?>"
                                            data-activo="<?= $row['activo'] ?>"
                                            data-name="<?= $row['nombre'] ?>">
                                            <i class="fas fa-edit"></i></button>
                                        <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#exampleModal"><i class="fas fa-trash"></i></button>
                                    </td>
                                    <td><?= $row['id_categoria'] ?></td>
                                    <td><?= $row['nombre'] ?></td>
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
<div class="modal fade" id="modalRol" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title" id="exampleModalLabel text-white">Editar categoría</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formlRol">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <input type="hidden" name="rol_id" id="rol_id">
                    <div class="form-group">
                        <label for="cateNombre">Nombre</label>
                        <input type="text" name="cateNombre" id="cateNombre" class="form-control" required>
                    </div>
                    <div class="form-check">
                        <input type="hidden" name="prodActivo" value="0">
                        <input class="form-check-input" type="checkbox" id="prodActivo"
                            name="prodActivo" value="1">
                        <label class="form-check-label" for="prodActivo">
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
        urlActualizar: '<?= base_url('configuracion/rol/actualizar') ?>',
        urlGuardar: '<?= base_url('configuracion/rol/guardar') ?>',
        csrfHash: '<?= csrf_hash() ?>'
    };
</script>
<script src="<?= base_url('assets/js/pages/rol.js') ?>"></script>

<?= $this->endSection() ?>