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
                <div class="row">
                    <div class="col-md-3">
                        <h3 class="card-title">Ventas</h3>
                        <button type="button" data-toggle="modal"
                            class="btn btn-outline-secondary ml-4  btn-sm nuevo">Nueva</button>
                        <input type="hidden" name="id_rol" id="id_rol" value="<?= $id_rol ?>">
                    </div>
                    <div class="col-md-3">
                        <div class="col-sm-12">
                            <input type="date" class="form-control form-control-sm" id="fecha_inicio" name="fecha_inicio" value="<?= esc($fecha_inicio) ?>" required />
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="col-sm-12">
                            <input type="date" class="form-control form-control-sm" id="fecha_fin" name="fecha_fin" value="<?= esc($fecha_fin) ?>" required />
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="col-sm-10">
                            <button type="button" id="btnFiltrar" class="btn btn-success btn-sm"> Consultar
                            </button>
                        </div>
                    </div>
                    <div class="col-md-1">
                            <button type="button" id="buscar" class="btn btn-outline-secondary btn-sm" data-toggle="modal" data-target="#modalBuscar"><i class="fas fa-search"></i>
                            </button>
                    </div>
                </div>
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
                                <th>Estado orden EKIA</th>
                                <th>Asesor</th>
                                <th>Cliente</th>
                                <th>Identificación</th>
                                <th>Origen </th>
                                <th>celular llamada</th>
                                <th>celular migrado</th>
                                <th>Tipo Venta</th>
                                <th>Tipo plan</th>
                                <th>Estado de venta</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($ventas)): ?>
                                <?php foreach ($ventas as $row): ?>
                                    <tr>
                                        <td class="text-center">
                                            <button type="button" data-toggle="modal" class="btn btn-sm btn-info btn-edit m-2" data-target="#modalVenta"
                                                data-id="<?= $row['id_venta'] ?>" data-nip="<?= $row['nip'] ?>" data-fecha-vencimiento="<?= $row['fecha_vencimiento'] ?>" data-numero-orden="<?= $row['numero_orden'] ?>"
                                                data-cliente="<?= $row['cliente'] ?>" data-identificacion="<?= $row['identificacion'] ?>" data-correo="<?= $row['correo'] ?>" data-celular-migrado="<?= $row['celular_migrado'] ?>"
                                                data-tipo-plan="<?= $row['tipo_plan'] ?>" data-asesor-venta="<?= $row['id_agente'] ?>"
                                                data-celular-llamada="<?= $row['celular_llamada'] ?>" data-telefono="<?= $row['celular_adicional'] ?>"
                                                data-expedicion="<?= $row['fecha_expedicion'] ?>"
                                                data-fechaventa="<?= $row['dia_venta'] ?>" data-tipodocumento="<?= $row['tipo_documento'] ?>"
                                                data-municipio="<?= $row['municipio'] ?>" data-opeante="<?= $row['operador_anterior'] ?>"
                                                data-diresim="<?= $row['direccion_envio_sim'] ?>"
                                                data-barrio="<?= $row['barrio'] ?>" data-modalidad="<?= $row['modalidad'] ?>"
                                                data-tipo-venta="<?= $row['tipo_venta'] ?>"
                                                data-estado="<?= $row['estado_venta'] ?>" data-sexo="<?= $row['sexo'] ?>"
                                                data-entregaekia="<?= $row['tipo_entrega_ekia'] ?>"
                                                data-referido="<?= $row['referido'] ?>" data-fecha-gestion="<?= $row['fecha_gestion'] ?>"
                                                data-modelo="<?= $row['modelo_celular'] ?>" data-departamento="<?= $row['id_departamento'] ?>"
                                                data-observacion="<?= $row['observacion'] ?>" data-estado-orden="<?= $row['estado_orden'] ?>"
                                                data-resultado-wa="<?= $row['resultado_wa'] ?>" data-motivo-wa="<?= $row['motivo_wa'] ?>"
                                                data-observacionekia="<?= $row['observacion_ekia'] ?>" data-estadoordenekia="<?= $row['estado_orden_ekia'] ?>"
                                                data-observacionback="<?= $row['observacion_backoffice'] ?>">

                                                <i class="fas fa-edit"></i></button>
                                            <button type="button" class="btn btn-sm btn-danger btn-delete" data-toggle="modal" data-target="#exampleModal" data-id="<?= $row['id_venta'] ?>"><i class="fas fa-trash"></i></button>
                                        </td>
                                        <td><?= $row['id_venta'] ?></td>
                                        <td><?= $row['dia_venta'] ?></td>
                                        <td><?= $row['numero_orden'] ?></td>
                                        <td><?= $row['estado_orden_ekia'] ?></td>
                                        <td><?= $row['agente'] ?></td>
                                        <td><?= $row['cliente'] ?></td>
                                        <td><?= $row['identificacion'] ?></td>
                                        <td><?= $row['referido'] ?></td>
                                        <td><?= $row['celular_llamada'] ?></td>
                                        <td><?= $row['celular_migrado'] ?></td>
                                        <td><?= $row['tipo_venta'] ?></td>
                                        <td><?= $row['producto'] ?></td>
                                        <td><?= $row['estado_venta'] ?></td>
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
            <div class="modal-header bg-info">
                <h5 class="modal-title  text-white" id="exampleModalLabel">Editar registro de venta</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formVenta" autocomplete="off">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <input type="hidden" name="id_venta" id="id_venta">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="cliente" class="form-label">Nombre completo del cliente</label>
                                    <input type="text" name="edit_cliente" id="edit_cliente" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label for="tipo_documento">Tipo documento</label>
                                    <select name="tipo_documento" class="form-control" id="tipo_documento" required>
                                        <option value="CC">Cédula de ciudadanía</option>
                                        <option value="PEP">Cédula de extranjería</option>
                                        <option value="PPT">Permiso por Protección Temporal </option>
                                        <option value="NIT">NIT</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="identificacion" class="form-label">Identificación</label>
                                    <input type="text" class="form-control" id="identificacion" autocomplete="off" name="identificacion" required />
                                </div>
                                <div class="mb-3">
                                    <label for="expedicion" class="form-label">Fecha de expedición</label>
                                    <input type="date" class="form-control" id="expedicion" autocomplete="off" name="expedicion" required />
                                </div>
                                <div class="mb-3">
                                    <label for="sexo" class="form-label">Sexo</label>
                                    <select class="form-control" id="sexo" name="sexo" required>
                                        <option selected disabled value="">Seleccione...</option>
                                        <option value="Masculino">Masculino</option>
                                        <option value="Femenino">Femenino</option>
                                        <option value="Otros">Otros</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="correo" class="form-label">Correo electrónico</label>
                                    <input type="text" class="form-control" id="correo" autocomplete="off" name="correo" />
                                </div>
                                <div class="mb-3">
                                    <label for="celular_portado" class="form-label">Celular portado o migrado</label>
                                    <input type="text" class="form-control celular-numerico" id="celular_portado" autocomplete="off" name="celular_portado" inputmode="numeric" pattern="\d{10}" minlength="10" maxlength="10" title="El celular debe tener 10 dígitos numéricos" required />
                                </div>
                                <div class="mb-3">
                                    <label for="celular_llamada" class="form-label">Celular de grabación o llamada</label>
                                    <input type="text" class="form-control celular-numerico" id="celular_llamada" name="celular_llamada" inputmode="numeric" pattern="\d{10}" minlength="10" maxlength="10" title="El celular debe tener 10 dígitos numéricos" required />
                                </div>
                                <div class="mb-3">
                                    <label for="celular_adicional" class="form-label">Celular adicional/Whatsapp</label>
                                    <input type="text" class="form-control celular-numerico" id="celular_adicional" autocomplete="off" name="celular_adicional" inputmode="numeric" pattern="\d{10}" minlength="10" maxlength="10" title="El celular debe tener 10 dígitos numéricos" required />
                                </div>

                                <div class="mb-3">
                                    <label for="tipo_venta" class="form-label">Tipo de venta</label>
                                    <select class="form-control" id="tipo_venta" name="tipo_venta" required>
                                        <option selected disabled value="">Seleccione...</option>
                                        <option value="Portabilidad">Portabilidad</option>
                                        <option value="Linea nueva">Línea nueva</option>
                                        <option value="Portabilidad E-sim">Portabilidad E-sim</option>
                                        <option value="Handset - Device">Handset - Device</option>
                                        <option value="Migracion">Migración</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="modelo" class="form-label">Modelo de celular</label>
                                    <input type="text" class="form-control" autocomplete="off" id="modelo" name="modelo" />
                                </div>
                                <div class="mb-3">
                                    <div class="row">
                                        <div class="col-6">
                                            <label for="nip" class="form-label">NIP</label>
                                            <input type="text" class="form-control" autocomplete="off" id="nip" name="nip" inputmode="numeric" pattern="\d{5}" maxlength="5" minlength="5" title="El NIP debe tener 5 dígitos" />
                                        </div>
                                        <div class="col-6">
                                            <label for="fecha_vencimiento" class="form-label">F. Vto.</label>
                                            <input type="date" class="form-control" id="fecha_vencimiento" name="fecha_vencimiento" required />
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="modalidad_portar" class="form-label">Modalidad de plan actual a portar</label>
                                    <select class="form-control" id="modalidad_portar" name="modalidad_portar" required>
                                        <option selected disabled value="">Seleccione...</option>
                                        <option value="Postpago">Pospago</option>
                                        <option value="Linea Nueva">Línea nueva</option>
                                        <option value="Prepago">Prepago</option>
                                        <option value="N/A">N/A</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="numero_caso" class="form-label">Número de caso</label>
                                    <input type="number" class="form-control" id="numero_caso" name="numero_caso" maxLength="6" /> 
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="fecha_venta" class="form-label">Fecha de venta</label>
                                    <input type="date" class="form-control" id="fecha_venta" name="fecha_venta" required />
                                </div>
                                <div class="mb-3 slAgente">
                                    <label for="asesor" class="form-label slAgente">Asesor de venta</label>
                                    <select name="asesor" id="asesor" class="form-control slAgente" required>
                                        <option value="">Seleccione...</option>

                                        <?php foreach ($agentes as $c): ?>
                                            <option value="<?= $c['id_usuario'] ?>">
                                                <?= esc($c['nombre']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="tipo_plan" class="form-label">Tipo de plan</label>
                                    <select class="form-control" id="tipo_plan" name="tipo_plan" required>
                                        <option value="">Seleccione...</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="numero_orden" class="form-label">Numero de orden</label>
                                    <input type="text" class="form-control" autocomplete="off" id="numero_orden" name="numero_orden" required />
                                </div>
                                <div class="mb-3">
                                    <label for="departamento" class="form-label">Departamento</label>
                                    <select class="form-control" id="departamento" autocomplete="off" name="departamento" required>
                                        <option value="">Seleccione...</option>

                                        <?php foreach ($departamento as $c): ?>
                                            <option value="<?= $c['id_departamento'] ?>">
                                                <?= esc($c['departamento']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="ventaMunicipio" class="form-label">Ciudad / municipios</label>
                                    <input type="text" class="form-control" autocomplete="off" id="ventaMunicipio" name="ventaMunicipio" required />
                                </div>
                                <div class="mb-3">
                                    <label for="direccionSIM" class="form-label">Dirección de envío de Tarjeta SIM</label>
                                    <input type="text" class="form-control" autocomplete="off" id="direccionSIM" name="direccionSIM" />
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="ventaBarrio">Barrio y/o complemento de dirección</label>
                                    <input type="text" class="form-control" autocomplete="off" id="ventaBarrio" name="ventaBarrio" />
                                </div>
                                <div class="mb-3">
                                    <label for="operador_anterior" class="form-label">Operador anterior</label>
                                    <select class="form-control" id="operador_anterior" name="operador_anterior" required>
                                        <option selected disabled value="">Seleccione...</option>
                                        <option value="Tigo">Tigo</option>
                                        <option value="Claro">Claro</option>
                                        <option value="Movistar">Movistar</option>
                                        <option value="ETB">ETB</option>
                                        <option value="Virgin mobile">Virgin mobile</option>
                                        <option value="Movil exito">Móvil éxito</option>
                                        <option value="Operadores Moviles Virtuales">Operadores Moviles Virtuales</option>
                                        <option value="Línea nueva ">Línea nueva</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="estado_venta" class="form-label">Estado de la venta</label>
                                    <select class="form-control" id="estado_venta" autocomplete="off" name="estado_venta" required>
                                        <option selected disabled value="">Seleccione...</option>
                                        <option value="Venta Completa">Venta completa</option>
                                        <option value="Venta Incompleta">Venta incompleta </option>
                                        <option value="Eliminar">Eliminar</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="referido" class="form-label">Origen de venta</label>
                                    <select class="form-control" id="referido" name="referido" required>
                                        <option selected disabled value="">Seleccione...</option>
                                        <option value="Leads digital">Leads digital</option>
                                        <option value="Base de datos">Base de datos</option>
                                        <option value="Referidos leads">Referidos leads</option>
                                        <option value="Referidos asesor">Referidos asesor</option>
                                        <option value="WhatsApp masivos">WhatsApp masivos</option>
                                        <option value="Referidos base">Referidos base</option>
                                        <option value="Landign page">Landing page</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="tipo_entrega_ekia" class="form-label">Tipo de entrega escogido en EKIA</label>
                                    <select class="form-control" id="tipo_entrega_ekia" name="tipo_entrega_ekia" required>
                                        <option selected disabled value="">Seleccione...</option>
                                        <option value="Despacho por domicilio">Despacho por domicilio </option>
                                        <option value="Recogida en tienda">Recogida en tienda</option>
                                        <option value="eSIM">eSIM</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="observacion" class="form-label">Observación</label>
                                    <textarea type="text" class="form-control" id="observacion" name="observacion"></textarea>
                                </div>
                                <div class="mb-3">
                                    <div class="row">
                                        <div class="col-6">
                                            <label for="ofrecio_equipo" class="form-label">Ofrecio celular?</label>
                                            <select class="form-control" id="ofrecio_equipo" name="ofrecio_equipo">
                                                <option selected disabled value="">Seleccione...</option>
                                                <option value="Si">Si</option>
                                                <option value="No">No</option>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label for="resumen_plan" class="form-label">Envio Resumen de plan</label>
                                            <select class="form-control" id="resumen_plan" name="resumen_plan">
                                                <option selected disabled value="">Seleccione...</option>
                                                <option value="Si">Si</option>
                                                <option value="No">No</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row card-info card-outline" style="padding-top: 16px;box-shadow: 0 0 1px rgba(0, 0, 0, .125), 0 1px 3px rgba(0, 0, 0, .2);
                        background-clip: border-box; border: 0 solid rgba(0, 0, 0, .125); border-radius: .25rem;border-top: 3px solid rgba(0, 0, 0, .125);">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="fecha_gestion" class="form-label">Fecha gestión</label>
                                    <input type="text" class="form-control" id="fecha_gestion" name="fecha_gestion" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" hidden></label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="estado_orden_ekia" class="form-label">Estado orden EKIA</label>
                                    <select class="form-control" id="estado_orden_ekia" name="estado_orden_ekia">
                                        <option selected value="">Seleccione...</option>
                                        <option value="Complete">Complete</option>
                                        <option value="Reject">Reject</option>
                                        <option value="Cancelled">Cancelled</option>
                                        <option value="En Proceso Logistico">En Proceso Logistico</option>
                                        <option value="Send out">Send out</option>
                                        <option value="ABD Reject">ABD Reject</option>
                                        <option value="Waiting broadcast">Waiting broadcast</option>
                                        <option value="Terminacion">Terminación</option>

                                    </select>
                                </div>
                            </div>

                            <!--<div class="col-md-6">
                                <div class="mb-3">
                                    <label for="resultado_wa" class="form-label">Resultado BeeTrack</label>
                                    <input type="text" class="form-control" id="resultado_wa" name="resultado_wa" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="motivo_wa" class="form-label">Motivo BeeTrack</label>
                                    <input type="text" class="form-control" name="motivo_wa" id="motivo_wa" />
                                </div>
                            </div>-->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="motivo_wa" class="form-label">Motivo de rechazo</label>
                                    <select class="form-control" id="motivo_wa" name="motivo_wa">
                                        <option selected value="">Seleccione...</option>
                                        <option value="NIP">NIP</option>
                                        <option value="OPERADOR ERRADO">OPERADOR ERRADO</option>
                                        <option value="TITULARIDAD">TITULARIDAD</option>
                                        <option value="YA PORTADA">YA PORTADA</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="observacionEkia" class="form-label">Observación eKia</label>
                                    <textarea type="text" class="form-control" id="observacionEkia" name="observacionEkia"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="observacionBack" class="form-label">Observación backoffice</label>
                                    <textarea type="text" class="form-control" id="observacionBack" name="observacionBack"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-info" id="btnGuardarVenta">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!--- modal buscar -->
<div class="modal fade" id="modalBuscar" tabindex="-1" role="dialog" aria-labelledby="modalBuscarLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="formBuscarVenta">
                <div class="modal-header bg-info">
                    <h5 class="modal-title text-white" id="modalBuscarLabel">Buscar venta</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="buscar_termino">Identificación o número de celular</label>
                        <input type="text" class="form-control" id="buscar_termino" name="buscar_termino" placeholder="Ej: 1020304050" required>
                    </div>
                    <div id="buscarSinResultados" class="alert alert-warning d-none">No se encontraron ventas con ese criterio.</div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped d-none" id="tablaBuscarResultados" style="font-size: 14px !important;">
                            <thead>
                                <tr>
                                    <th>Cliente</th>
                                    <th>Identificación</th>
                                    <th>Celular migrado</th>
                                    <th>Número orden</th>
                                    <th>Agente</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-info" id="btnBuscarVenta">Buscar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- fin modal buscar -->

<!-- fin modal-->

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Definimos las rutas aquí porque este archivo SÍ procesa PHP
    const SiteConfig = {
        baseUrl: '<?= base_url() ?>',
        urlVentas: '<?= base_url('ventas/ventas') ?>',
        urlActualizar: '<?= base_url('ventas/actualizar') ?>',
        urlGuardar: '<?= base_url('ventas/guardar') ?>',
        urlEliminar: '<?= base_url('ventas/eliminar') ?>',
        urlProducto: '<?= base_url('ventas/getProductos') ?>',
        urlBuscarVenta: '<?= base_url('ventas/buscarVenta') ?>',
        csrfHash: '<?= csrf_hash() ?>'
    };
</script>
<script src="<?= base_url('assets/js/pages/ventas.js') ?>"></script>

<?= $this->endSection() ?>
