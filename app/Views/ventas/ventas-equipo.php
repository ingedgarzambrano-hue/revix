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
                <h3 class="card-title">Ventas</h3>
                <button type="button" style="padding: 0px 12px;" data-toggle="modal"
                    class="btn btn-outline-secondary ml-4 nuevo">Nueva</button>
                <input type="hidden" name="id_rol" id="id_rol" value="<?= $id_rol ?>">
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tablaVentas" class="table table-bordered table-striped" style="font-size: 14px !important;">
                        <thead>
                            <tr>
                                <th>Acción</th>
                                <th>ID</th>
                                <th>Fecha venta</th>
                                <th>Numero orden</th>
                                <th>Asesor</th>
                                <th>Cliente</th>
                                <th>Identificación</th>
                                <th>Equipo vendido</th>
                                <th>código ekia</th>
                                <th>Financiado</th>
                                <th>Reporte riesgo</th>
                                <th>Resultado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($venta_equipos)): ?>
                                <?php foreach ($venta_equipos as $row): ?>
                                    <tr>
                                        <td class="text-center">
                                            <button type="button" data-toggle="modal" class="btn btn-sm btn-info btn-edit m-2" data-target="#modalVenta"
                                                data-id="<?= $row['id_venta_equipo'] ?>"
                                                data-codigo="<?= $row['codigo'] ?>"
                                                data-numero-orden="<?= $row['numero_orden'] ?>"
                                                data-fecha-venta="<?= $row['dia_venta'] ?>"
                                                data-cliente="<?= $row['cliente'] ?>"
                                                data-identificacion="<?= $row['identificacion'] ?>"
                                                data-correo="<?= $row['correo'] ?>"
                                                data-celular-chat="<?= $row['celular_whatsapp'] ?>"
                                                data-quincena="<?= $row['quincena'] ?>"
                                                data-asesor-venta="<?= $row['id_agente'] ?>"
                                                data-celular-llamada="<?= $row['celular_llamada'] ?>"
                                                data-cuenta_cedula="<?= $row['cuenta_cedula'] ?>"
                                                data-municipio="<?= $row['municipio'] ?>"
                                                data-diresim="<?= $row['direccion_envio_sim'] ?>"
                                                data-barrio="<?= $row['barrio'] ?>"
                                                data-resultado="<?= $row['resultado'] ?>"
                                                data-internet="<?= $row['internet'] ?>"
                                                data-equipo="<?= $row['equipo'] ?>"
                                                data-cuota="<?= $row['cuota_inicial'] ?>"
                                                data-financiado="<?= $row['financiado'] ?>"
                                                data-reporte-riesgo="<?= $row['reporte_riesgo'] ?>"
                                                data-departamento="<?= $row['id_departamento'] ?>"
                                                data-observacion="<?= $row['observacion'] ?>">

                                                <i class="fas fa-edit"></i></button>
                                            <button type="button" class="btn btn-sm btn-danger btn-delete" data-toggle="modal" data-id="<?= $row['id_venta_equipo'] ?>" data-target="#exampleModal"><i class="fas fa-trash"></i></button>
                                        </td>
                                        <td><?= $row['id_venta_equipo'] ?></td>
                                        <td><?= $row['dia_venta'] ?></td>
                                        <td><?= $row['numero_orden'] ?></td>
                                        <td><?= $row['agente'] ?></td>
                                        <td><?= $row['cliente'] ?></td>
                                        <td><?= $row['identificacion'] ?></td>
                                        <td><?= $row['equipo'] ?></td>
                                        <td><?= $row['codigo'] ?></td>
                                        <td><?= $row['financiado'] ?></td>
                                        <td><?= $row['reporte_riesgo'] ?></td>
                                        <td><?= $row['resultado'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!--- modal -->
<div class="modal fade" id="modalVenta" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-secondary">
                <h5 class="modal-title  text-white" id="exampleModalLabel">Editar registro de venta</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formVenta">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <input type="hidden" name="id_venta_equipo" id="id_venta_equipo">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="cliente" class="form-label">Nombre completo del cliente</label>
                                    <input type="text" name="cliente" id="edit_cliente" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="identificacion" class="form-label">Identificación</label>
                                    <input type="text" class="form-control" id="identificacion" name="identificacion" required />
                                </div>
                                <div class="mb-3">
                                    <label for="cuenta_cedula" class="form-label">Cedula original</label>
                                    <select class="form-control" id="cuenta_cedula" name="cuenta_cedula" required>
                                        <option selected disabled value="">Seleccione...</option>
                                        <option value="si">Si</option>
                                        <option value="no">No</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="correo" class="form-label">Correo electrónico</label>
                                    <input type="text" class="form-control" id="correo" name="correo" />
                                </div>
                                <div class="mb-3">
                                    <label for="celular_llamada" class="form-label">Numero de llamada</label>
                                    <input type="text" class="form-control" id="celular_llamada" name="celular_llamada" required />
                                </div>
                                <div class="mb-3">
                                    <label for="celular_chat" class="form-label">Numero WhatsApp</label>
                                    <input type="text" class="form-control" id="celular_chat" name="celular_chat" required />
                                </div>
                                <div class="mb-3">
                                    <label for="equipo" class="form-label">Equipo vendido (Copiar y pegar el nombre completo de Ekia Express)</label>
                                    <textarea type="text" class="form-control" id="equipo" name="equipo"> </textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="codigo" class="form-label">Código de Ekia Express (Copiar y pegar el código de Ekia Express )</label>
                                    <input type="text" class="form-control" id="codigo" name="codigo" />
                                </div>
                                <div class="mb-3">
                                    <label for="financiado" class="form-label">Financiado </label>
                                    <select class="form-control" id="financiado" name="financiado" required>
                                        <option selected disabled value="">Seleccione...</option>
                                        <option value="Payjoy">Payjoy</option>
                                        <option value="KrediYA">KrediYA</option>
                                        <option value="Addi">Addi</option>
                                        <option value="Alo">Aló Credit</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="numero_orden" class="form-label">Numero de orden</label>
                                    <input type="text" class="form-control" id="numero_orden" name="numero_orden" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="fecha_venta" class="form-label">Fecha venta</label>
                                    <input type="date" class="form-control" id="fecha_venta" name="fecha_venta" required />
                                </div>
                                <div class="mb-3 slAgente">
                                    <label for="asesor" class="form-label slAgente">Asesor de venta</label>
                                    <select name="asesor" id="asesor" class="form-control slAgente">
                                        <option value="">Seleccione...</option>

                                        <?php foreach ($usuarios as $c): ?>
                                            <option value="<?= $c['id_usuario'] ?>">
                                                <?= esc($c['nombre']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="departamento" class="form-label">Departamento</label>
                                    <select class="form-control" id="departamento" name="departamento" required>
                                        <option value="">Seleccione...</option>

                                        <?php foreach ($departamento as $c): ?>
                                            <option value="<?= $c['id_departamento'] ?>">
                                                <?= esc($c['departamento']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="municipio" class="form-label">Ciudad / municipios</label>
                                    <input type="text" class="form-control" id="municipio" name="municipio" required />
                                </div>
                                <div class="mb-3">
                                    <label for="direccionSIM" class="form-label">Dirección de envío de Tarjeta SIM</label>
                                    <input type="text" class="form-control" id="direccionSIM" name="direccionSIM" />
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="barrio">Barrio y/o complemento de dirección</label>
                                    <input type="text" class="form-control" id="barrio" name="barrio" />
                                </div>
                                <div class="mb-3">
                                    <label for="cuota_inicial" class="form-label">Cuenta para la cuota inicial</label>
                                    <select class="form-control" id="cuota_inicial" name="cuota_inicial" required>
                                        <option selected disabled value="">Seleccione...</option>
                                        <option value="si">Si</option>
                                        <option value="no">No</option>
                                    </select>
                                </div>

                                <div class="mb-3"></br>
                                    <label for="quincena" class="form-label">Pago quincenal</label>
                                    <select class="form-control" id="quincena" name="quincena" required>
                                        <option selected disabled value="">Seleccione...</option>
                                        <option value="si">Si</option>
                                        <option value="no">No</option>
                                    </select>
                                </div>
                                <div class="mb-3"></br>
                                    <label for="reporte_riesgo" class="form-label">Tiene algún reporte negativo en centrales de riesgo</label>
                                    <select class="form-control" id="reporte_riesgo" name="reporte_riesgo" required>
                                        <option selected disabled value="">Seleccione...</option>
                                        <option value="si">Si</option>
                                        <option value="no">No</option>
                                        <option value="no sabe">No sabe</option>
                                        <option value="ninguno ">Ninguno</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="internet" class="form-label">Cuenta con internet</label>
                                    <select class="form-control" id="internet" name="internet" required>
                                        <option selected disabled value="">Seleccione...</option>
                                        <option value="si">Si</option>
                                        <option value="no">No</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="resultado" class="form-label">Estado</label>
                                    <select class="form-control" id="resultado" name="resultado">
                                        <option value="">Seleccione...</option>
                                        <option value="Rechazado">Rechazado</option>
                                        <option value="Programado">Programado</option>
                                        <option value="No contacto">No contacto</option>
                                        <option value="No finaliza">No finaliza</option>
                                        <option value="Aprobado">Aprobado </option>
                                        <option value="Completa">Completa</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="observacion" class="form-label">Observación</label>
                                    <textarea type="text" class="form-control" style="height: 140px;" id="observacion" name="observacion"></textarea>
                                </div>
                            </div>
                        </div>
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

<!-- fin modal-->

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Definimos las rutas aquí porque este archivo SÍ procesa PHP
    const SiteConfig = {
        baseUrl: '<?= base_url() ?>',
        urlActualizar: '<?= base_url('ventas/actualizar_equipo') ?>',
        urlGuardar: '<?= base_url('ventas/guardar_equipo') ?>',
        urlEliminar: '<?= base_url('ventas/actualizar_equipo') ?>',
        csrfHash: '<?= csrf_hash() ?>'
    };
</script>
<script src="<?= base_url('assets/js/pages/ventas-equipo.js') ?>"></script>

<?= $this->endSection() ?>