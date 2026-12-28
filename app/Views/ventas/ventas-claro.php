<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="content-header">
</div>

<div class="content">
    <div class="container-fluid">
        <div class="card collapsed-card" id="cardFormularioVenta">
            <div class="card-header">
                <h3 class="card-title">Registro de Venta</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                        <i class="bi bi-dash-lg"></i> </button>
                </div>
            </div>
            <div class="card-body">
                <div class="progress m-3" style="height: 20px;">
                    <div id="form-progress" class="progress-bar bg-info progress-bar-striped progress-bar-animated" role="progressbar" style="width: 20%;">Paso 1 de 5</div>
                </div>

                <form id="formVentaVodafone" autocomplete="off">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_venta" id="id_venta">
                    <input type="hidden" name="productos_json" id="productos_json" value="">
                    <div class="card-body">

                        <div class="step step-1">
                            <h5 class="text-success border-bottom pb-2">Datos de Inicio <span class="step-cliente-info text-muted" style="font-size:0.9rem;"></span></h5>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="fecha_venta">Fecha de venta *</label>
                                    <input type="date" name="fecha_venta" id="fecha_venta" class="form-control" value="<?= date('Y-m-d') ?>">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Tipo de venta*</label>
                                    <select name="tipo_venta" id="tipo_venta" class="form-control" required>
                                        <option selected value="">Seleccione...</option>
                                        <option value="Venta nueva">Venta nueva</option>
                                        <!--<option value="Traslado">Traslado</option>-->
                                        <option value="Empaquetamiento">Empaquetamiento</option>
                                    </select>
                                </div>
                                <div class="col-md-6 form-group slAgente">
                                    <label class="slAgente">Asesor de Venta *</label>
                                    <select name="id_agente" id="id_agente" class="form-control  select2">

                                        <?php foreach ($agentes as $c): ?>
                                            <option value="<?= $c['id_usuario'] ?>">
                                                <?= esc($c['nombre']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label>Tipo cliente *</label>
                                    <select name="tipo_cliente" id="tipo_cliente" class="form-control" required>
                                        <option selected value="">Seleccione...</option>
                                        <option value="Residencial">Residencial</option>
                                        <!--<option value="Pyme">Pyme</option>-->
                                        <option value="Soho">Soho</option>
                                    </select>
                                </div>
                                <div class="col-md-3 form-group campo-lowi">
                                    <label for="referido" class="form-label">Origen de venta</label>
                                    <select class="form-control" id="referido" name="referido" required>
                                        <option selected disabled value="">Seleccione...</option>
                                        <option value="Leads digital">Leads digital</option>
                                        <option value="Base de datos">Base de datos</option>
                                        <option value="Referidos leads">Referidos leads</option>
                                        <option value="Referidos asesor">Referidos asesor</option>
                                        <option value="WhatsApp masivos">WhatsApp masivos</option>
					<option value="Referidos base">Referidos base</option>
					<option value="Landing page">Landing page</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="step step-2 d-none">
                            <h5 class="text-success border-bottom pb-2">Datos cliente <span class="step-cliente-info text-muted" style="font-size:0.9rem;"></span></h5>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label>Nombre y apellidos *</label>
                                    <input type="text" id="cliente_nombre" name="cliente_nombre" class="form-control" required>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label>Tipo documento *</label>
                                    <select name="tipo_documento" class="form-control">
                                        <option value="Cédula de ciudadania">Cédula de ciudadania</option>
                                        <option value="Cédula de extranjeria">Cédula de extranjeria</option>
                                        <!--<option value="NIT">NIT</option>
                                        <option value="PPT">Permiso por Protección Temporal</option>-->
                                    </select>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label>Identificación *</label>
                                    <input type="text" id="documento_numero" name="documento_numero" class="form-control" placeholder="11223344" required>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label>Fecha nacimiento </label>
                                    <input type="date" id="fecha_nacimiento" class="form-control" id="fecha_nacimiento" autocomplete="off" name="fecha_nacimiento" />
                                </div>
                                <div class="col-md-3 form-group">
                                    <label for="sexo" class="form-label">Sexo *</label>
                                    <select class="form-control" id="sexo" name="sexo" required>
                                        <option selected value="">Seleccione...</option>
                                        <option value="Masculino">Masculino</option>
                                        <option value="Femenino">Femenino</option>
                                        <option value="Otros">Otros</option>
                                    </select>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="telefono_grabacion">Telefono de grabación*</label>
                                    <input type="text" name="telefono_grabacion" id="telefono_grabacion" class="form-control" required>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label>Teléfono contacto *</label>
                                    <input type="text" name="telefono_1" id="telefono_1" class="form-control">
                                </div>
                                <div class="col-md-3 form-group">
                                    <label>Teléfono contacto adicional</label>
                                    <input type="text" id="telefono_2" name="telefono_2" class="form-control">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Correo electrónico *</label>
                                    <input type="email" id="email_cliente" name="email_cliente" class="form-control"
                                        pattern="[^\s@]+@[^\s@]+\.[a-zA-Z]{2,}"
                                        title="Ingresa un correo válido, ej: nombre@dominio.com" required>
                                </div>
                            </div>
                        </div>

                        <div class="step step-3 d-none">
                            <h5 class="text-success border-bottom pb-2">Dirección <span class="step-cliente-info text-muted" style="font-size:0.9rem;"></span></h5>
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label for="departamento" class="form-label">Departamento *</label>
                                    <select class="form-control" id="departamento" autocomplete="off" name="departamento" required>
                                        <option value="">Seleccione...</option>
                                        <?php foreach ($departamento as $c): ?>
                                            <option value="<?= $c['id_departamento'] ?>" data-regional="<?= esc($c['regional']) ?>">
                                                <?= esc($c['departamento']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="ventaMunicipio" class="form-label">Ciudad / municipios</label>
                                    <input type="text" class="form-control" autocomplete="off" id="ventaMunicipio" name="ventaMunicipio" required />

                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="direccionClaro" class="form-label">Dirección</label>
                                    <input type="text" class="form-control" autocomplete="off" id="direccionClaro" name="direccionClaro" required />
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="form-label" for="ventaBarrio">Barrio y/o complemento de dirección</label>
                                    <input type="text" class="form-control" autocomplete="off" id="ventaBarrio" name="ventaBarrio" required />
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="form-label" for="estrato">Estrato</label>
                                    <input type="text" class="form-control" autocomplete="off" id="estrato" name="estrato" required/>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="regional" class="form-label">Regional</label>
                                    <select class="form-control" id="regional" name="regional" required>
                                        <option selected disabled value="">Seleccione...</option>
                                        <option value="R1">R1</option>
                                        <option value="R2">R2</option>
                                        <option value="R3">R3</option>
                                        <option value="R4">R4</option>
                                        <option value="R5">R5</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="step step-4 d-none">
                            <h5 class="text-success border-bottom pb-2">Productos <span class="step-cliente-info text-muted" style="font-size:0.9rem;"></span></h5>

                            <!-- Tipo de paquete + campos compartidos -->
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label>Tipo de paquete *</label>
                                    <select id="tipoPaquete" name="tipo_paquete" class="form-control" required>
                                        <option value="">Seleccione...</option>
                                        <option value="Sencillo">Sencillo</option>
                                        <option value="Doble">Doble</option>
                                        <option value="Triple">Triple</option>
                                        <option value="FWA">FWA</option>
                                    </select>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label>Movimiento</label>
                                    <select id="movimiento" class="form-control">
                                        <option>Nuevo</option>
                                        <option>Upgrade</option>
                                    </select>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label>Cantidad</label>
                                    <input type="number" id="cantidad" class="form-control" value="1">
                                </div>
                            </div>

                            <!-- SENCILLO: Producto Internet + Adicional -->
                            <div id="grupoSencillo" class="d-none border rounded p-3 mb-3 bg-light">
                                <div class="row">
                                    <div class="col-md-8 form-group mb-0">
                                        <label>Producto Internet</label>
                                        <select id="planInternetS" class="form-control col-md-6">
                                            <option value="">Seleccione...</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12 form-group mb-0">
                                        <label>Adicionales</label>
                                        <div id="checkAdicionalS" class="border rounded p-2 bg-white" style="min-height:42px;">
                                            <small class="text-muted">Seleccione un tipo de paquete primero</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- DOBLE: Internet Hogar + Televisión Hogar + Adicional -->
                            <div id="grupoDoble" class="d-none border rounded p-3 mb-3 bg-light">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Internet Hogar</label>
                                        <select id="planInternetD" class="form-control">
                                            <option value="">Seleccione...</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Televisión Hogar</label>
                                        <select id="planTvD" class="form-control">
                                            <option value="">Seleccione...</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12 form-group">
                                        <label>Adicionales / Equipos</label>
                                        <div id="checkAdicionalD" class="border rounded p-2 bg-white" style="min-height:42px;">
                                            <small class="text-muted">Cargando...</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- TRIPLE: Televisión Hogar + Telefonía Hogar + Internet Hogar + Adicional -->
                            <div id="grupoTriple" class="d-none border rounded p-3 mb-3 bg-light">
                                <div class="row">
                                    <div class="col-md-4 form-group mb-0">
                                        <label>Televisión Hogar</label>
                                        <select id="planTvT" class="form-control">
                                            <option value="">Seleccione...</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 form-group mb-0">
                                        <label>Internet Hogar</label>
                                        <select id="planInternetT" class="form-control">
                                            <option value="">Seleccione...</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 form-group mb-0">
                                        <label>Telefonía Hogar</label>
                                        <select id="planTelefoniaT" class="form-control">
                                            <option value="">Seleccione...</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12 form-group">
                                        <label>Adicionales / Equipos</label>
                                        <div id="checkAdicionalT" class="border rounded p-2 bg-white" style="min-height:42px;">
                                            <small class="text-muted">Cargando...</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- WFA: Producto Internet + Adicional -->
                            <div id="grupoFWA" class="d-none border rounded p-3 mb-3 bg-light">
                                <div class="row">
                                    <div class="col-md-8 form-group mb-0">
                                        <label>Producto Internet</label>
                                        <select id="planInternetF" class="form-control col-md-6">
                                            <option value="">Seleccione...</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <!-- Botón agregar -->
                            <div id="btnAgregarContainer" class="d-none mb-3">
                                <button type="button" onclick="agregarProducto()" class="btn btn-success btn-sm">
                                    <i class="fas fa-plus"></i> Agregar
                                </button>
                            </div>

                            <hr>

                            <table class="table table-bordered" id="tablaProductos">
                                <thead>
                                    <tr>
                                        <th>Producto</th>
                                        <th>Plan</th>
                                        <th>Movimiento</th>
                                        <th>Cantidad</th>
                                        <th>Eliminar</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                            <div class="row mt-2">
                                <div class="col-md-4 offset-md-8">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text font-weight-bold">Total</span>
                                        </div>
                                        <input type="text" id="totalProductos" name="precio_paquete" class="form-control text-right font-weight-bold precio-paquete-input" value="$ 0" placeholder="$ 0" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                            <p class="text-muted mt-2"><small><i class="fas fa-info-circle"></i> Los productos se guardarán junto con la venta al enviar el formulario.</small></p>
                        </div>

                        <div class="step step-5 d-none">
                            <h5 class="text-success border-bottom pb-2">Datos adicionales <span class="step-cliente-info text-muted" style="font-size:0.9rem;"></span></h5>
                            <div class="row">
                                <div class="col-md-3 form-group">
                                    <label for="fecha_agenda">Fecha agenda asesor *</label>
                                    <input type="date" id="fecha_agenda" name="fecha_agenda" class="form-control"
                                        value="<?= date('Y-m-d') ?>" required>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label for="franja" class="form-label">Franja *</label>
                                    <select class="form-control" id="franja" name="franja" required>
                                        <option selected disabled value="">Seleccione...</option>
                                        <option value="AM">AM</option>
                                        <option value="PM">PM</option>
                                        <option value="N/A">N/A</option>
                                    </select>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label for="cuenta">Cuenta *</label>
                                    <input type="number" id="cuenta" name="cuenta" class="form-control"
                                        value="" required>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label for="ot">OT *</label>
                                    <input type="number" id="ot" name="ot" class="form-control"
                                        value="" required>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label for="cuenta_matrix" class="form-label">Numero cuenta matriz</label>
                                    <input type="number" class="form-control" autocomplete="off" id="cuenta_matrix" name="cuenta_matrix" />
                                </div>
                                <div class="col-md-3 form-group">
                                    <label>Tipo de contrato *</label>
                                    <select name="decodificador" id="decodificador" class="form-control" required>
                                        <option value="">Seleccione...</option>
                                        <option value="Digital">Digital</option>
                                        <option value="Grabado">Grabado</option>
                                    </select>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label for="validacion_identidad">Validación de identidad *</label>
                                    <select name="validacion_identidad" id="validacion_identidad" class="form-control" required>
                                        <option value="">Seleccione...</option>
                                        <option value="OTP INTERNO">OTP INTERNO</option>
                                        <option value="ID VISIÓN">ID VISIÓN</option>
                                        <option value="CLARO SAFE">CLARO SAFE</option>
                                        <option value="ID CLARO DIGITAL">ID CLARO DIGITAL</option>
                                        <option value="BIOMETRÍA FACIAL">BIOMETRÍA FACIAL</option>
                                    </select>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label for="estado_venta">Estado venta *</label>
                                    <select name="estado_venta" id="estado_venta" class="form-control" required>
                                        <option value="">Seleccione...</option>
                                        <option value="Digitada">Digitada</option>
                                        <option value="Pendiente por creación">Pendiente por creación</option>
                                        <option value="Eliminar">Eliminar</option>
                                    </select>
                                </div>
                                <div class="col-md-3 form-group">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="formFileSm">ATDP (JPG o PDF)</label>
                                        <input class="form-control form-control-sm" id="formFileSm" name="archivo_soporte" type="file"
                                            accept=".jpg,.jpeg,.pdf,image/jpeg,application/pdf">
                                        <input type="hidden" name="eliminar_archivo_soporte" id="eliminar_archivo_soporte" value="0">
                                        <div class="mt-1">
                                            <a href="#" id="linkArchivoActual" target="_blank" class="d-none small mr-2">
                                                <i class="fas fa-paperclip"></i> Ver archivo actual
                                            </a>
                                            <button type="button" id="btnBorrarArchivoSoporte" class="btn btn-outline-danger btn-xs d-none">
                                                <i class="fas fa-trash"></i> Borrar
                                            </button>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="formFileValidacion">Validación de identidad (JPG, PNG o PDF)</label>
                                        <input class="form-control form-control-sm" id="formFileValidacion" name="archivo_validacion" type="file"
                                            accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf">
                                        <input type="hidden" name="eliminar_archivo_validacion" id="eliminar_archivo_validacion" value="0">
                                        <div class="mt-1">
                                            <a href="#" id="linkArchivoValidacion" target="_blank" class="d-none small mr-2">
                                                <i class="fas fa-paperclip"></i> Ver archivo actual
                                            </a>
                                            <button type="button" id="btnBorrarArchivoValidacion" class="btn btn-outline-danger btn-xs d-none">
                                                <i class="fas fa-trash"></i> Borrar
                                            </button>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="formFileVentaDigital">Venta digital (JPG, PNG o PDF)</label>
                                        <input class="form-control form-control-sm" id="formFileVentaDigital" name="archivo_venta_digital" type="file"
                                            accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf">
                                        <input type="hidden" name="eliminar_archivo_venta_digital" id="eliminar_archivo_venta_digital" value="0">
                                        <div class="mt-1">
                                            <a href="#" id="linkArchivoVentaDigital" target="_blank" class="d-none small mr-2">
                                                <i class="fas fa-paperclip"></i> Ver archivo actual
                                            </a>
                                            <button type="button" id="btnBorrarArchivoVentaDigital" class="btn btn-outline-danger btn-xs d-none">
                                                <i class="fas fa-trash"></i> Borrar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Observaciones</label>
                                    <textarea name="observaciones" id="observaciones" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                            <div class="col-12 slAgente">
                                <div class="card card-outline card-secondary slAgente">
                                    <div class="card-header slAgente">
                                        <h3 class="card-title text-sm fw-bold">Estado de orden</h3>
                                    </div>
                                    <div class="row p-2 slAgente">
                                        <div class="col-md-3 form-group">
                                            <label>Fecha gestión</label>
                                            <input type="date" class="form-control" id="fecha_instalacion" name="fecha_instalacion" />
                                        </div>
                                        <div class="col-md-3 form-group">
                                            <label>Estado orden</label>
                                            <select class="form-control" id="estado_orden" name="estado_orden">
                                                <!--<option selected value="">Seleccione...</option>
                                                    <option value="Instalado">Instalado</option>
                                                    <option value="Programado">Programado</option>
                                                    <option value="Reprogramado">Reprogramado</option>
                                                    <option value="No realizado">No realizado</option>
                                                    <option value="rechazada">rechazada</option>-->
                                                <option selected value="">Seleccione...</option>
                                                <option value="Instalado">Instalado</option>
                                                <option value="Agendada">Agendada</option>
                                                <option value="Pendiente">Pendiente</option>
                                                <option value="Seguimiento">Seguimiento</option>
                                                <option value="Reprogramado">Reprogramado</option>
                                                <option value="Cancelada">Cancelada</option>
                                                <option value="Recuperda">Recuperda</option>
						<option value="Devuelta">Devuelta</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 form-group">
                                            <label>Sub estado orden</label>
                                            <select class="form-control" id="subestado_orden" name="subestado_orden">
                                                <option selected value="">Seleccione...</option>
                                                <!--<option value="Devuelta al asesor ">Devuelta al asesor</option>
                                                    <option value="Legalizado Sap">Legalizado Sap</option>
                                                    <option value="Cliente solicita reprogramar">Cliente solicita reprogramar</option>-->
                                                <option value="Pendiente creación hhpp">Pendiente creación hhpp</option>
                                                <option value="Pendiente cartera">Pendiente cartera</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 form-group">
                                            <label>Motivo de cancelación</label>
                                            <select class="form-control" id="motivo_cancelacion" name="motivo_cancelacion">
                                                <option selected value="">Seleccione...</option>
                                                <option value="Devuelta al asesor">Devuelta al asesor</option>
                                                <option value="Legalizado Sap">Legalizado Sap </option>
                                                <option value="Cliente solicita reprogramar ">Cliente solicita reprogramar</option>
                                                <option value="Suscritor no desea el servicio">Suscritor no desea el servicio</option>
                                                <option value="Dirección op datos errados">Dirección op datos errados</option>
                                                <option value="Fuera de zona">Fuera de zona</option>
                                                <option value="No contacto con el cliente">No contacto con el cliente</option>
                                                <option value="Inclunplimiento aliado">Inclunplimiento aliado</option>
                                                <option value="Problemas con el nodo">Problemas con el nodo</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label for="observacion_orden" class="form-label">Observación de orden</label>
                                            <textarea type="text" class="form-control" id="observacion_orden" name="observacion_orden"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="card-footer" style="border-radius: 6px;">
                        <button type="button" class="btn btn-default" id="btnPrev" disabled>Atrás</button>
                        <button type="button" class="btn btn-primary float-right" id="btnNext">Siguiente</button>
                        <button type="submit" class="btn btn-success float-right d-none" id="btnSubmit">Enviar Formulario</button>
                    </div>
                </form>
            </div>
        </div>
        <!----- card body-->
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-3">
                        <h3 class="card-title">Ventas</h3>
                        <button type="button" id="btnNuevaVenta"
                            class="btn btn-outline-secondary btn-sm ml-4 nuevo">Nueva</button>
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
                    <div class="col-md-3">
                        <div class="col-sm-10">
                            <button type="button" id="btnFiltrar" class="btn btn-success btn-sm"> Consultar
                            </button>
                        </div>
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
                                <th>Asesor</th>
                                <th>Cliente</th>
                                <th>Documento</th>
                                <th>Contrato </th>
                                <th>Teléfono</th>
                                <th>OT</th>
                                <th>Cuenta</th>
                                <th>Estado venta</th>
                                <th>Estado orden</th>
                                <th>Documentos</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($ventas_claro)): ?>
                                <?php foreach ($ventas_claro as $row): ?>
                                    <tr>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-info btn-edit m-2"
                                                data-id="<?= $row['id_venta'] ?>"
                                                data-asesor="<?= $row['id_agente'] ?>"
                                                data-fecha="<?= $row['fecha_venta'] ?>"
                                                data-tipoventa="<?= $row['tipo_venta'] ?>"
                                                data-tipocliente="<?= $row['tipo_cliente'] ?>"
                                                data-tipodocumento="<?= $row['tipo_documento'] ?>"
                                                data-cliente="<?= $row['cliente_nombre'] ?>"
                                                data-nacimiento="<?= $row['fecha_nacimiento'] ?>"
                                                data-identificacion="<?= $row['documento_numero'] ?>"
                                                data-sexo="<?= $row['sexo'] ?>"
                                                data-telefonograbacion="<?= $row['telefono_grabacion'] ?>"
                                                data-telefono1="<?= $row['telefono_1'] ?>"
                                                data-telefono2="<?= $row['telefono_2'] ?>"
                                                data-correo="<?= $row['correo'] ?>"
                                                data-departamento="<?= $row['id_departamento'] ?>"
                                                data-municipio="<?= $row['municipio'] ?>"
                                                data-direccion="<?= $row['direccion'] ?>"
                                                data-barrio="<?= $row['barrio'] ?>"
                                                data-estrato="<?= $row['estrato'] ?>"
                                                data-fechaagenda="<?= $row['fecha_agenda'] ?>"
                                                data-franja="<?= $row['franja'] ?>"
                                                data-cuenta="<?= $row['cuenta'] ?>"
                                                data-ot="<?= $row['ot'] ?>"
                                                data-regional="<?= $row['regional'] ?>"
                                                data-tipocontrato="<?= $row['tipo_contrato'] ?>"
                                                data-referido="<?= $row['referido'] ?>"
                                                data-validacion="<?= $row['validacion_identidad'] ?>"
                                                data-estadoventa="<?= $row['estado_venta'] ?>"
                                                data-observaciones="<?= esc($row['observaciones']) ?>"
                                                data-fechainstalacion="<?= $row['fecha_instalacion'] ?>"
                                                data-estadoorden="<?= $row['estado_orden'] ?>"
                                                data-subestado="<?= $row['subestado_orden'] ?>"
                                                data-motivocancelacion="<?= $row['motivo_cancelacion'] ?>"
                                                data-observacionorden="<?= esc($row['observacion_orden']) ?>"
                                                data-tipopaquete="<?= esc($row['tipo_paquete'] ?? '') ?>"
                                                data-totalprod="<?= $row['total_producto'] ?? '' ?>"
                                                data-archivo="<?= $row['archivo_soporte'] ?? '' ?>"
                                                data-archivovalidacion="<?= $row['archivo_validacion'] ?? '' ?>"
                                                data-archivoventadigital="<?= $row['archivo_venta_digital'] ?? '' ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger btn-delete" data-toggle="modal" data-target="#exampleModal" data-id="<?= $row['id_venta'] ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                        <td><?= $row['id_venta'] ?></td>
                                        <td><?= $row['dia_venta'] ?></td>
                                        <td><?= $row['agente'] ?></td>
                                        <td><?= $row['cliente_nombre'] ?></td>
                                        <td><?= $row['documento_numero'] ?></td>
                                        <td><?= $row['tipo_contrato'] ?></td>
                                        <td><?= $row['telefono_grabacion'] ?></td>
                                        <td><?= $row['ot'] ?></td>
                                        <td><?= $row['cuenta'] ?></td>
                                        <td><?= $row['estado_venta'] ?></td>
                                        <td><?= $row['estado_orden'] ?></td>
                                        <td class="text-center">
                                            <?php if (!empty($row['archivo_soporte'])): ?>
                                                <a href="<?= base_url('claro/archivo/' . $row['id_venta']) ?>" target="_blank" class="badge badge-info" title="ATDP">ATDP</a>
                                            <?php endif; ?>
                                            <?php if (!empty($row['archivo_validacion'])): ?>
                                                <a href="<?= base_url('claro/archivoValidacion/' . $row['id_venta']) ?>" target="_blank" class="badge badge-primary" title="Validación de identidad">VI</a>
                                            <?php endif; ?>
                                            <?php if (!empty($row['archivo_venta_digital'])): ?>
                                                <a href="<?= base_url('claro/archivoVentaDigital/' . $row['id_venta']) ?>" target="_blank" class="badge badge-secondary" title="Venta digital">VD</a>
                                            <?php endif; ?>
                                            <?php if (empty($row['archivo_soporte']) && empty($row['archivo_validacion']) && empty($row['archivo_venta_digital'])): ?>
                                                <span class="text-muted">&mdash;</span>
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
        urlVentasClaro: '<?= base_url('claro/ventasClaro') ?>',
        urlActualizar: '<?= base_url('claro/actualizar') ?>',
        urlGuardar: '<?= base_url('claro/guardar') ?>',
        urlEliminar: '<?= base_url('claro/eliminar') ?>',
        urlProductoCategoria: '<?= base_url('producto/getProductosCategoria') ?>',
        urlGetProductosVenta: '<?= base_url('claro/getProductosVenta') ?>',
        urlArchivoClaro: '<?= base_url('claro/archivo') ?>',
        urlArchivoValidacion: '<?= base_url('claro/archivoValidacion') ?>',
        urlArchivoVentaDigital: '<?= base_url('claro/archivoVentaDigital') ?>',
        csrfHash: '<?= csrf_hash() ?>'
    };
</script>
<script src="<?= base_url('assets/js/pages/ventas-claro.js') ?>"></script>

<?= $this->endSection() ?>
