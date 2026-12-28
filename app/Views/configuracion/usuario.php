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
                <h3 class="card-title">Usuarios</h3>
                <button type="button" style="padding: 0px 12px;" data-toggle="modal"
                    class="btn btn-outline-secondary ml-4 nuevo">Nuevo</button>
            </div>
            <div class="card-body">
                <table id="tablaUsuarios" class="table table-bordered table-striped" style="font-size: 14px !important;">
                    <thead>
                        <tr>
                            <th>Acción</th>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Rol</th>
                            <th>Campaña</th>
                            <th>Usuario</th>
                            <th>Activo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($usuarios)): ?>
                            <?php foreach ($usuarios as $row): ?>
                                <tr>
                                    <td class="text-center">
                                        <button type="button" data-toggle="modal" class="btn btn-sm btn-info btn-edit m-2" data-target="#modalUsuario"
                                            data-id="<?= $row['id_usuario'] ?>"
                                            data-name="<?= $row['nombre'] ?>"
                                            data-email="<?= $row['correo'] ?>"
                                            data-role="<?= $row['id_rol'] ?>"
                                            data-campana="<?= $row['id_campana'] ?>"
                                            data-estado="<?= $row['activo'] ?>"
                                            data-usuario="<?= $row['usuario'] ?>">
                                            <i class="fas fa-edit"></i></button>
                                        <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#exampleModal"><i class="fas fa-trash"></i></button>
                                    </td>
                                    <td><?= $row['id_usuario'] ?></td>
                                    <td><?= $row['nombre'] ?></td>
                                    <td><?= $row['correo'] ?></td>
                                    <td><?= $row['rol'] ?></td>
                                    <td><?= $row['campania'] ?? 'Sin asignar' ?></td>
                                    <td><?= $row['usuario'] ?></td>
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
<div class="modal fade" id="modalUsuario" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title text-white" id="exampleModalLabel">Editar registro de usuario</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formUsuario">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">

                    <div class="form-group">
                        <label for="usuNombre">Nombre</label>
                        <input type="text" name="usuNombre" id="usuNombre" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="usuUsuario">Usuario</label>
                        <input type="text" name="usuUsuario" id="usuUsuario" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="usuCorreo">Correo</label>
                        <input type="text" name="usuCorreo" id="usuCorreo" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="usuCampana">Campaña</label>
                        <select name="usuCampana" id="usuCampana" class="form-control">
                            <option value="">Seleccione...</option>

                            <?php foreach ($campanas as $c): ?>
                                <option value="<?= $c['id_campana'] ?>">
                                    <?= esc($c['nombre']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>
                    <div class="form-group">
                        <label for="usuRol">Rol</label>
                        <select name="usuRol" id="usuRol" class="form-control" require>
                            <option value="">Seleccione...</option>

                            <?php foreach ($roles as $c): ?>
                                <option value="<?= $c['id_rol'] ?>">
                                    <?= esc($c['nombre']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>
                    <div class="form-group">
                        <label for="usuContrasena">Contraseña <small class="text-muted">(dejar vacío para asignar por rol)</small></label>
                        <input type="text" name="usuContrasena" id="usuContrasena" class="form-control" placeholder="Opcional">
                    </div>
                    <div class="form-check">
                        <input type="hidden" name="usuActivo" value="0">
                        <input class="form-check-input" type="checkbox" id="usuActivo"
                            name="usuActivo" value="1">
                        <label class="form-check-label" for="usuActivo">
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
        urlActualizar: '<?= base_url('configuracion/usuario/actualizar') ?>',
        urlGuardar: '<?= base_url('configuracion/usuario/guardar') ?>',
        csrfHash: '<?= csrf_hash() ?>'
    };
</script>
<script src="<?= base_url('assets/js/pages/usuario.js') ?>"></script>

<?= $this->endSection() ?>