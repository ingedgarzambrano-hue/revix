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
                <h3 class="card-title">Productos</h3>
                <button type="button" style="padding: 0px 12px;" data-toggle="modal"
                    class="btn btn-outline-secondary ml-4 nuevo btnRol" id="btnNuevoProd">Nuevo</button>
                <input type="hidden" name="id_rol" id="id_rol" value="<?= $id_rol ?>">
            </div>
            <div class="card-body">
                <table id="tablaProducto" class="table table-bordered table-striped" style="font-size: 14px !important;">
                    <thead>
                        <tr>
                            <th>Acción</th>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th>Comisión</th>
                            <th>Tipo</th>
                            <th>Campaña</th>
                            <th>Activo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($productos)): ?>
                            <?php foreach ($productos as $row): ?>
                                <tr>
                                    <td class="text-center">
                                        <button type="button" data-toggle="modal" class="btn btn-sm btn-info btn-edit m-2 btnRol" data-target="#modalProducto"
                                            data-id="<?= $row['id_producto'] ?>" data-precio="<?= $row['precio'] ?>"
                                            data-name="<?= $row['nombre'] ?>" data-comision="<?= $row['comision'] ?>"
                                            data-detalle="<?= $row['detalle'] ?>" data-categoria="<?= $row['id_categoria'] ?>"
                                            data-tipo="<?= $row['id_tipo'] ?>"
                                            data-estado="<?= $row['activo'] ?>" data-campana="<?= $row['id_campana'] ?>">
                                            <i class="fas fa-edit"></i></button>

                                        <button type="button" class="btn btn-sm btn-danger btn-delete btnRol" data-toggle="modal" data-target="#exampleModal" data-id="<?= $row['id_producto'] ?>"><i class="fas fa-trash"></i></button>
                                    </td>
                                    <td><?= $row['id_producto'] ?></td>
                                    <td><?= $row['nombre'] ?></td>
                                    <td><?= $row['categoria'] ?></td>
                                    <td><?= $row['precio'] ?></td>
                                    <td><?= $row['comision'] ?></td>
                                    <td><?= $row['tipo'] ?></td>
                                    <td><?= $row['campania'] ?></td>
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
<div class="modal fade" id="modalProducto" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title  text-white" id="exampleModalLabel">Editar producto</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formProducto">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <input type="hidden" name="prod_id" id="prod_id">
                    <div class="form-group">
                        <label for="prodNombre">Nombre</label>
                        <input type="text" name="prodNombre" id="prodNombre" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="prodDetalle">Detalle</label>
                        <textarea type="text" name="prodDetalle" id="prodDetalle" class="form-control"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="prodPrecio">Precio</label>
                        <input type="text" name="prodPrecio" id="prodPrecio" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="prodComision">Comisión</label>
                        <input type="text" name="prodComision" id="prodComision" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="prodCampana">Campaña</label>
                        <select name="prodCampana" id="prodCampana" class="form-control">
                            <option value="">Seleccione...</option>

                            <?php foreach ($campanas as $c): ?>
                                <option value="<?= $c['id_campana'] ?>">
                                    <?= esc($c['nombre']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>
                    <div class="form-group">
                        <label for="prodCategoria">Categoría</label>
                        <select name="prodCategoria" id="prodCategoria" class="form-control">
                            <option value="">Seleccione...</option>

                            <?php foreach ($categorias_producto as $c): ?>
                                <option value="<?= $c['id_categoria'] ?>">
                                    <?= esc($c['nombre']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>
                    <div class="form-group">
                        <label for="prodTipo">Tipo</label>
                        <select name="prodTipo" id="prodTipo" class="form-control">
                            <option value="">Seleccione...</option>

                            <?php foreach ($tipos_producto as $c): ?>
                                <option value="<?= $c['id_tipo'] ?>">
                                    <?= esc($c['nombre']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>
                    <div class="form-check">
                        <input type="hidden" name="prodActivo" value="0">
                        <input class="form-check-input" type="checkbox" id="prodActivo"
                            name="prodActivo" value="1">
                        <label class="form-check-label" for="prodActivo">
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
    // Definimos las rutas aquí porque este archivo SÍ procesa PHP
    const SiteConfig = {
        baseUrl: '<?= base_url() ?>',
        urlActualizar: '<?= base_url('producto/actualizar') ?>',
        urlGuardar: '<?= base_url('producto/guardar') ?>',
        urlEliminar: '<?= base_url('producto/eliminar') ?>',
        csrfHash: '<?= csrf_hash() ?>'
    };
</script>
<script src="<?= base_url('assets/js/pages/producto.js') ?>"></script>

<?= $this->endSection() ?>