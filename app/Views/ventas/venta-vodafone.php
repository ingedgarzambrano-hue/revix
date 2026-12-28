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
                    <!--<button type="button" class="btn btn-tool" data-lte-toggle="card-remove">
                        <i class="bi bi-x-lg"></i>
                    </button>-->
                </div>
            </div>
            <div class="card-body">
                <div class="progress m-3" style="height: 20px;">
                    <div id="form-progress" class="progress-bar bg-info progress-bar-striped progress-bar-animated" role="progressbar" style="width: 20%;">Paso 1 de 5</div>
                </div>

                <form id="formVentaVodafone" autocomplete="off">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_venta" id="id_venta">
                    <input type="hidden" name="detalle_lineas_cadena" id="detalle_lineas_cadena" value="">
                    <div class="card-body">

                        <div class="step step-1">
                            <h5 class="text-success border-bottom pb-2">Datos de Inicio</h5>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label>Fecha de venta *</label>
                                    <input type="date" name="fecha_venta" class="form-control" value="<?= date('Y-m-d') ?>" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Empresa vendedora *</label>
                                    <select name="tipo_venta" id="tipo_venta" class="form-control" required>
                                        <option value="Vodafone">Vodafone</option>
                                        <option value="Lowi">Lowi</option>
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
                                <div class="col-md-6 form-group">
                                    <label>Tipo cliente *</label>
                                    <select name="tipo_cliente" id="tipo_cliente" class="form-control" required>
                                        <option value="Particular">Particular</option>
                                    </select>
                                </div>
                                <div class="col-md-6 form-group campo-vodafone">
                                    <label>Razón Social (solo empresas)</label>
                                    <input type="text" name="razon_social" id="razon_social" class="form-control" placeholder="Escriba su respuesta">
                                </div>
                            </div>
                        </div>

                        <div class="step step-2 d-none">
                            <h5 class="text-success border-bottom pb-2">Datos cliente</h5>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label>Nombre y apellidos *</label>
                                    <input type="text" id="cliente_nombre" name="cliente_nombre" class="form-control" required>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label>Tipo documento *</label>
                                    <select name="tipo_documento" class="form-control">
                                        <option value="DNI">DNI</option>
                                        <option value="NIF">NIF</option>
                                        <option value="NIE">NIE</option>
                                        <option value="CIF">CIF</option>
                                    </select>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label>Fecha nacimiento *</label>
                                    <input type="date" id="fecha_nacimiento" class="form-control" id="fecha_nacimiento" autocomplete="off" name="fecha_nacimiento" required />
                                </div>
                                <div class="col-md-3 form-group">
                                    <label>Indicar el DNI/NIF/NIE *</label>
                                    <input type="text" id="documento_numero" name="documento_numero" class="form-control" placeholder="12345678A" required>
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
                                    <label>Teléfono contacto *</label>
                                    <input type="text" name="telefono_1" id="telefono_1" class="form-control" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Teléfono contacto adicional</label>
                                    <input type="text" id="telefono_2" name="telefono_2" class="form-control">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Correo electrónico *</label>
                                    <input type="email" id="email_cliente" name="email_cliente" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="step step-3 d-none">
                            <h5 class="text-success border-bottom pb-2">Dirección</h5>
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label>Calle *</label>
                                    <input type="text" id="calle" name="calle" class="form-control" required>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label>Número-Piso-Puerta</label>
                                    <input type="text" id="piso_puerta" name="piso_puerta" class="form-control">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label>Código postal *</label>
                                    <input type="text" id="cp" name="cp" class="form-control" required>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label>Localidad *</label>
                                    <input type="text" id="localidad" name="localidad" class="form-control" required>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label>Provincia *</label>
                                    <select name="provincia" id="provincia" class="form-control">
                                        <option value="A Coruña">A Coruña</option>
                                        <option value="Albacete">Albacete</option>
                                        <option value="Alicante/Alacant">Alicante/Alacant</option>
                                        <option value="Almería">Almería</option>
                                        <option value="Araba/Álava">Araba/Álava</option>
                                        <option value="Asturias">Asturias</option>
                                        <option value="Ávila">Ávila</option>
                                        <option value="Badajoz">Badajoz</option>
                                        <option value="Balears, Illes" formula id="1174814000002463688">Balears, Illes</option>
                                        <option value="Barcelona" formula id="1174814000002463690">Barcelona</option>
                                        <option value="Bizkaia" formula id="1174814000002463692">Bizkaia</option>
                                        <option value="Burgos" formula id="1174814000002463694">Burgos</option>
                                        <option value="Cantabria" formula id="1174814000002463696">Cantabria</option>
                                        <option value="Castellón/Castelló" formula id="1174814000002463698">Castellón/Castelló</option>
                                        <option value="Ceuta" formula id="1174814000002463700">Ceuta</option>
                                        <option value="Ciudad Real" formula id="1174814000002463702">Ciudad Real</option>
                                        <option value="Cuenca" formula id="1174814000002463704">Cuenca</option>
                                        <option value="Cáceres" formula id="1174814000002463706">Cáceres</option>
                                        <option value="Cádiz" formula id="1174814000002463708">Cádiz</option>
                                        <option value="Córdoba" formula id="1174814000002463710">Córdoba</option>
                                        <option value="Gipuzkoa" formula id="1174814000002463712">Gipuzkoa</option>
                                        <option value="Girona" formula id="1174814000002463714">Girona</option>
                                        <option value="Granada" formula id="1174814000002463716">Granada</option>
                                        <option value="Guadalajara" formula id="1174814000002463718">Guadalajara</option>
                                        <option value="Huelva" formula id="1174814000002463720">Huelva</option>
                                        <option value="Huesca" formula id="1174814000002463722">Huesca</option>
                                        <option value="Jaén" formula id="1174814000002463724">Jaén</option>
                                        <option value="León" formula id="1174814000002463726">León</option>
                                        <option value="Lleida" formula id="1174814000002463728">Lleida</option>
                                        <option value="Lugo" formula id="1174814000002463730">Lugo</option>
                                        <option value="Madrid">Madrid</option>
                                        <option value="Melilla" formula id="1174814000002463734">Melilla</option>
                                        <option value="Murcia" formula id="1174814000002463736">Murcia</option>
                                        <option value="Málaga" formula id="1174814000002463738">Málaga</option>
                                        <option value="Navarra" formula id="1174814000002463740">Navarra</option>
                                        <option value="Ourense" formula id="1174814000002463742">Ourense</option>
                                        <option value="Palencia" formula id="1174814000002463744">Palencia</option>
                                        <option value="Palmas, Las" formula id="1174814000002463746">Palmas, Las</option>
                                        <option value="Pontevedra" formula id="1174814000002463748">Pontevedra</option>
                                        <option value="Rioja, La" formula id="1174814000002463750">Rioja, La</option>
                                        <option value="Salamanca" formula id="1174814000002463752">Salamanca</option>
                                        <option value="Santa Cruz de Tenerife" formula id="1174814000002463754">Santa Cruz de Tenerife</option>
                                        <option value="Segovia" formula id="1174814000002463756">Segovia</option>
                                        <option value="Sevilla" formula id="1174814000002463758">Sevilla</option>
                                        <option value="Soria" formula id="1174814000002463760">Soria</option>
                                        <option value="Tarragona" formula id="1174814000002463762">Tarragona</option>
                                        <option value="Teruel" formula id="1174814000002463764">Teruel</option>
                                        <option value="Toledo" formula id="1174814000002463766">Toledo</option>
                                        <option value="Valencia/València" formula id="1174814000002463768">Valencia/València</option>
                                        <option value="Valladolid" formula id="1174814000002463770">Valladolid</option>
                                        <option value="Zamora" formula id="1174814000002463772">Zamora</option>
                                        <option value="Zaragoza" formula id="1174814000002463774">Zaragoza</option>

                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="step step-4 d-none">
                            <h5 class="text-success border-bottom pb-2">Productos</h5>
                            <div class="p-4" style="max-height: 400px; overflow-y: auto;">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Producto *</label>
                                        <select name="producto_id" id="producto_id" class="form-control" required>
                                            <option value="">Seleccione...</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 form-group  campo-vodafone">
                                        <label>Línea fija *</label>
                                        <select name="linea_fija" id="linea_fija" class="form-control req-voda" required>
                                            <option value="">Selecciona la respuesta</option>
                                            <option value="Si">Si</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 form-group campo-vodafone">
                                        <label>IUA (Identificador único de acceso)</label>
                                        <input type="text" name="iua" id="iua" class="form-control">
                                    </div>
                                    <div class="col-md-6 form-group campo-vodafone">
                                        <label>Tipo Alta Fijo</label>
                                        <select name="tipo_alta_fijo" id="tipo_alta_fijo" class="form-control">
                                            <option value="">Selecciona la respuesta</option>
                                            <option value="Linea nueva">Línea nueva</option>
                                            <option value="Linea portada">Línea portada</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 form-group campo-vodafone">
                                        <label>Numeración Fijo a portar</label>
                                        <input type="text" name="numero_fijo_aportar" id="numero_fijo_aportar" class="form-control">
                                    </div>
                                    <div class="col-md-6 form-group campo-vodafone">
                                        <label>Operador donante del Fijo</label>
                                        <select name="operador_donante_Fijo" id="operador_donante_Fijo" class="form-control">
                                            <option value="">Selecciona la respuesta</option>
                                            <option value="AVATEL">AVATEL</option>
                                            <option value="DIGI">DIGI</option>
                                            <option value="EUSKALTEL">EUSKALTEL</option>
                                            <option value="FINETWORK">FINETWORK</option>
                                            <option value="GUUK">GUUK</option>
                                            <option value="JAZZTEL">JAZZTEL</option>
                                            <option value="LEBARA">LEBARA</option>
                                            <option value="LLAMAYA">LLAMAYA</option>
                                            <option value="LOWI">LOWI</option>
                                            <option value="LYCAMOBILE">LYCAMOBILE</option>
                                            <option value="MASMOVIL">MASMOVIL</option>
                                            <option value="MOVISTAR">MOVISTAR</option>
                                            <option value="O2">O2</option>
                                            <option value="ORANGE">ORANGE</option>
                                            <option value="OTROS (Indicar en Comentarios)">OTROS (Indicar en Comentarios)</option>
                                            <option value="PEPEPHONE">PEPEPHONE</option>
                                            <option value="R">R</option>
                                            <option value="SYMIO">SYMIO</option>
                                            <option value="TELECABLE">TELECABLE</option>
                                            <option value="TUENTI">TUENTI</option>
                                            <option value="VIRGIN TELCO">VIRGIN TELCO</option>
                                            <option value="VODAFONE">VODAFONE</option>
                                            <option value="YOIGO">YOIGO</option>
                                        </select>
                                        </select>
                                    </div>
                                    <div class="col-md-6 form-group campo-lowi">
                                        <label>Paquete TV</label>
                                        <select name="paquete_tv" id="paquete_tv" class="form-control">
                                            <option value="">Selecciona la respuesta</option>
                                            <option value="NETFLIX CON ANUNCIOS">NETFLIX CON ANUNCIOS</option>
                                            <option value="DISNEY +">DISNEY +</option>
                                            <option value="AMAZON PRIME">AMAZON PRIME</option>
                                            <option value="LOWI TV">LOWI TV</option>
                                            <option value="LOWI TV + PACK DEPORTES">LOWI TV + PACK DEPORTES</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 form-group campo-vodafone">
                                        <label>Televisión *</label>
                                        <select name="television" id="television" class="form-control req-voda">
                                            <option value="">Selecciona la respuesta</option>
                                            <option value="Si">Si</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 form-group campo-vodafone">
                                        <label>Tipo televisión</label>
                                        <select name="tipo_television" id="tipo_television" class="form-control">
                                            <option selected="true" value="">-Select-</option>
                                            <option value="PACK VODAFONE TV">PACK VODAFONE TV</option>
                                            <option value="PACK VODAFONE TV + HBO">PACK VODAFONE TV + HBO</option>
                                            <option value="PACK VODAFONE TV + HBO + PRIME">PACK VODAFONE TV + HBO + PRIME</option>
                                            <option value="PACK VODAFONE TV + DISNEY">PACK VODAFONE TV + DISNEY</option>
                                            <option value="PACK VODAFONE TV + DISNEY + PRIME">PACK VODAFONE TV + DISNEY + PRIME</option>
                                            <option value="PACK VODAFONE TV + HBO + DISNEY + PRIME">PACK VODAFONE TV + HBO + DISNEY + PRIME</option>
                                            <option value="PACK VODAFONE TV + FILMIN + DISNEY + PRIME">PACK VODAFONE TV + FILMIN + DISNEY + PRIME</option>
                                            <option value="PACK FILMIN">PACK FILMIN</option>
                                            <option value="PACK DEPORTES">PACK DEPORTES</option>
                                            <option value="PACK DOCUMENTALES">PACK DOCUMENTALES</option>
                                            <option value="PACK MAS SERIES">PACK MAS SERIES</option>
                                            <option value="PACK CAZA">PACK CAZA</option>
                                            <option value="PACK ADULTO">PACK ADULTO</option>
                                            <option value="NETFLIX CON ANUNCIOS">NETFLIX CON ANUNCIOS</option>
                                            <option value="NETFLIX ESTANDAR">NETFLIX ESTANDAR</option>
                                            <option value="NETFLIX PREMIUM">NETFLIX PREMIUM</option>
                                            <option value="DAZN MOTOR">DAZN MOTOR</option>
                                            <option value="DAZN FUTBOL">DAZN FUTBOL</option>
                                            <option value="DAZN PRO">DAZN PRO</option>
                                            <option value="PACK TV BARES (HORECA)">PACK TV BARES (HORECA)</option>
                                            <option value="PACK VODAFONE TV + HBO + PRIME + NETFLIX">PACK VODAFONE TV + HBO + PRIME + NETFLIX</option>
                                            <option value="PACK VODAFONE TV + DISNEY + PRIME + NETFLIX">PACK VODAFONE TV + DISNEY + PRIME + NETFLIX</option>
                                            <option value="PACK VODAFONE TV + HBO + DISNEY + PRIME + NETFLIX">PACK VODAFONE TV + HBO + DISNEY + PRIME + NETFLIX</option>
                                            <option value="PACK VODAFONE TV + HBO + NETFLIX">PACK VODAFONE TV + HBO + NETFLIX</option>
                                            <option value="PACK VODAFONE TV + DISNEY + NETFLIX">PACK VODAFONE TV + DISNEY + NETFLIX</option>
                                            <option value="PACK VODAFONE TV + HBO + DISNEY">PACK VODAFONE TV + HBO + DISNEY</option>
                                            <option value="PACK VODAFONE TV + PRIME">PACK VODAFONE TV + PRIME</option>
                                            <option value="PACK VODAFONE TV EN TU NEGOCIO">PACK VODAFONE TV EN TU NEGOCIO</option>
                                            <option value="ONE TORO">ONE TORO</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 form-group campo-vodafone">
                                        <label>Tipo Televisión (PAQUETE ADICIONAL)</label>
                                        <select name="television_adicional" id="television_adicional" class="form-control">
                                            <option selected="true" value="">-Select-</option>
                                            <option value="PACK VODAFONE TV">PACK VODAFONE TV</option>
                                            <option value="PACK VODAFONE TV + HBO">PACK VODAFONE TV + HBO</option>
                                            <option value="PACK VODAFONE TV + HBO + PRIME">PACK VODAFONE TV + HBO + PRIME</option>
                                            <option value="PACK VODAFONE TV + DISNEY">PACK VODAFONE TV + DISNEY</option>
                                            <option value="PACK VODAFONE TV + DISNEY + PRIME">PACK VODAFONE TV + DISNEY + PRIME</option>
                                            <option value="PACK VODAFONE TV + HBO + DISNEY + PRIME">PACK VODAFONE TV + HBO + DISNEY + PRIME</option>
                                            <option value="PACK VODAFONE TV + FILMIN + DISNEY + PRIME">PACK VODAFONE TV + FILMIN + DISNEY + PRIME</option>
                                            <option value="PACK FILMIN">PACK FILMIN</option>
                                            <option value="PACK DEPORTES">PACK DEPORTES</option>
                                            <option value="PACK DOCUMENTALES">PACK DOCUMENTALES</option>
                                            <option value="PACK MAS SERIES">PACK MAS SERIES</option>
                                            <option value="PACK CAZA">PACK CAZA</option>
                                            <option value="PACK ADULTO">PACK ADULTO</option>
                                            <option value="NETFLIX CON ANUNCIOS">NETFLIX CON ANUNCIOS</option>
                                            <option value="NETFLIX ESTANDAR">NETFLIX ESTANDAR</option>
                                            <option value="NETFLIX PREMIUM">NETFLIX PREMIUM</option>
                                            <option value="DAZN MOTOR">DAZN MOTOR</option>
                                            <option value="DAZN FUTBOL">DAZN FUTBOL</option>
                                            <option value="DAZN PRO">DAZN PRO</option>
                                            <option value="PACK TV BARES (HORECA)">PACK TV BARES (HORECA)</option>
                                            <option value="PACK VODAFONE TV + HBO + PRIME + NETFLIX">PACK VODAFONE TV + HBO + PRIME + NETFLIX</option>
                                            <option value="PACK VODAFONE TV + DISNEY + PRIME + NETFLIX">PACK VODAFONE TV + DISNEY + PRIME + NETFLIX</option>
                                            <option value="PACK VODAFONE TV + HBO + DISNEY + PRIME + NETFLIX">PACK VODAFONE TV + HBO + DISNEY + PRIME + NETFLIX</option>
                                            <option value="PACK VODAFONE TV + HBO + NETFLIX">PACK VODAFONE TV + HBO + NETFLIX</option>
                                            <option value="PACK VODAFONE TV + DISNEY + NETFLIX">PACK VODAFONE TV + DISNEY + NETFLIX</option>
                                            <option value="PACK VODAFONE TV + HBO + DISNEY">PACK VODAFONE TV + HBO + DISNEY</option>
                                            <option value="PACK VODAFONE TV + PRIME">PACK VODAFONE TV + PRIME</option>
                                            <option value="PACK VODAFONE TV EN TU NEGOCIO">PACK VODAFONE TV EN TU NEGOCIO</option>
                                            <option value="ONE TORO">ONE TORO</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 form-group campo-vodafone">
                                        <label>Decodificador</label>
                                        <select name="decodificador" id="decodificador" class="form-control">
                                            <option value="">Selecciona la respuesta</option>
                                            <option value="Si">Si</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Líneas móviles *</label>
                                        <select name="lineas_moviles" id="lineas_moviles" class="form-control" required>
                                            <option value="">Selecciona la respuesta</option>
                                            <option value="Si">Si</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Número Líneas móviles *</label>
                                        <select name="num_lineas_moviles" id="num_lineas_moviles" class="form-control" required>
                                            <option value="0">0</option>
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                            <option value="5">5</option>
                                            <option value="6">6</option>
                                            <option value="7">7</option>
                                            <option value="8">8</option>
                                            <option value="9">9</option>
                                            <option value="10">10</option>
                                        </select>
                                    </div>
                                </div>
                                <div id="contenedor-lineas" class="row"></div>
                            </div>
                        </div>

                        <div class="step step-5 d-none">
                            <h5 class="text-success border-bottom pb-2">Datos adicionales</h5>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label>Promoción *</label>
                                    <textarea name="promocion" id="promocion" class="form-control" rows="2" required></textarea>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label>Precio cliente (con IVA)</label>
                                    <input type="text" name="precio_final" id="precio_final" class="form-control" required>
                                </div>
                                <div class="col-md-3 form-group campo-lowi">
                                    <label>Cuota mensual cliente *</label>
                                    <input type="number" name="cuota_mensual" id="cuota_mensual" class="form-control req-lowi" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Observaciones</label>
                                    <textarea name="observaciones" id="observaciones" class="form-control" rows="3"></textarea>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Cuenta bancaria *</label>
                                    <input type="text" name="iban_voda" id="iban_voda" autocomplete="off" class="form-control" placeholder="ES00 0000..." required>
                                </div>
                                <div class="col-md-6 form-group campo-vodafone">
                                    <label>Correo electronico TT (Mail Cliente) *</label>
                                    <input type="email" name="email_tt" id="email_tt" class="form-control  req-voda" required>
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
                                                    <option selected value="">Seleccione...</option>
                                                    <option value="PENDIENTE VERF.">PENDIENTE VERF.</option>
                                                    <option value="INSTALADO COMPLETO">INSTALADO COMPLETO</option>
                                                    <option value="DESCONECTADO TRAS INSTALAR">DESCONECTADO TRAS INSTALAR</option>
                                                    <option value="CANCELADO">CANCELADO</option>
                                                    <option value="INSTALADO PENDIENTE MOVILES">INSTALADO PENDIENTE MOVILES</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3 form-group">
                                                <label>Sub estado orden</label>
                                                <select class="form-control" id="subestado_orden" name="subestado_orden">
                                                    <option selected value="">Seleccione...</option>
                                                    <option value="PENDIENTE VERF.">PENDIENTE VERF.</option>
                                                    <option value="INSTALADO COMPLETO">INSTALADO COMPLETO</option>
                                                    <option value="DESCONECTADO TRAS INSTALAR">DESCONECTADO TRAS INSTALAR</option>
                                                    <option value="CANCELADO">CANCELADO</option>
                                                    <option value="INSTALADO PENDIENTE MOVILES">INSTALADO PENDIENTE MOVILES</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3 form-group">
                                                <label>Motivo de cancelación</label>
                                                <select class="form-control" id="motivo_cancelacion" name="motivo_cancelacion">
                                                    <option selected value="">Seleccione...</option>
                                                    <option value="PENDIENTE VERF.">PENDIENTE VERF.</option>
                                                    <option value="INSTALADO COMPLETO">INSTALADO COMPLETO</option>
                                                    <option value="DESCONECTADO TRAS INSTALAR">DESCONECTADO TRAS INSTALAR</option>
                                                    <option value="CANCELADO">CANCELADO</option>
                                                    <option value="INSTALADO PENDIENTE MOVILES">INSTALADO PENDIENTE MOVILES</option>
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
                <h3 class="card-title">Ventas</h3>
                <button type="button" style="padding: 0px 12px;" id="btnNuevaVenta"
                    class="btn btn-outline-secondary ml-4 nuevo">Nueva</button>
                <input type="hidden" name="id_rol" id="id_rol" value="<?= $id_rol ?>">

                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                        <i class="bi bi-dash-lg"></i> </button>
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
                                <th>Tipo cliente </th>
                                <th>Teléfono</th>
                                <th>Producto</th>
                                <th>Promoción</th>
                                <th>Precio</th>
                                <th>Estado de venta</th>
                                <th>Empresa</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($ventas_vodafone)): ?>
                                <?php foreach ($ventas_vodafone as $row): ?>
                                    <tr>
                                        <td class="text-center">
                                            <button type="button" data-toggle="modal" class="btn btn-sm btn-info btn-edit m-2" data-target="#modalVenta"
                                                data-id="<?= $row['id_venta'] ?>"
                                                data-asesor="<?= $row['id_agente'] ?>"
                                                data-tipocliente="<?= $row['tipo_cliente'] ?>"
                                                data-razonsocial="<?= $row['razon_social'] ?>"
                                                data-tipodocumento="<?= $row['tipo_documento'] ?>"
                                                data-cliente="<?= $row['cliente_nombre'] ?>"
                                                data-nacimiento="<?= $row['fecha_nacimiento'] ?>"
                                                data-identificacion="<?= $row['documento_numero'] ?>"
                                                data-correo="<?= $row['correo'] ?>"
                                                data-telefono1="<?= $row['telefono_1'] ?>"
                                                data-telefono2="<?= $row['telefono_2'] ?>"
                                                data-calle="<?= $row['calle'] ?>"
                                                data-pisopuerta="<?= $row['piso_puerta'] ?>"
                                                data-cp="<?= $row['codigo_postal'] ?>"
                                                data-localidad="<?= $row['localidad'] ?>"
                                                data-provincia="<?= $row['provincia'] ?>"
                                                data-producto="<?= $row['id_producto'] ?>"
                                                data-lineafija="<?= $row['linea_fija'] ?>"
                                                data-iua="<?= $row['iua'] ?>"
                                                data-tipoaltafijo="<?= $row['tipo_alta_fijo'] ?>"
                                                data-numerofijoaportar="<?= $row['numero_fijo_aportar'] ?>"
                                                data-operadordonanteFijo="<?= $row['operador_donante_Fijo'] ?>"
                                                data-television="<?= $row['television'] ?>"
                                                data-tipotelevision="<?= $row['tipo_television'] ?>"
                                                data-decodificador="<?= $row['decodificador'] ?>"
                                                data-televisionadicional="<?= $row['television_adicional'] ?>"
                                                data-lineasmoviles="<?= $row['lineas_moviles'] ?>"
                                                data-numlineasmoviles="<?= $row['num_lineas_moviles'] ?>"
                                                data-tipoventa="<?= $row['tipo_venta'] ?>"
                                                data-paquete="<?= $row['paquete_tv'] ?>"
                                                data-cuota="<?= $row['cuota_mensual'] ?>"
                                                data-promocion="<?= $row['promocion'] ?>"
                                                data-precio="<?= $row['precio_final'] ?>"
                                                data-observacion="<?= $row['observacion'] ?>"
                                                data-sexo="<?= $row['sexo'] ?>"
                                                data-iban="<?= $row['iban'] ?>"
                                                data-emailtt="<?= $row['email_tt'] ?>"
                                                data-estado="<?= $row['estado_orden'] ?>"
                                                data-subestado="<?= $row['subestado_orden'] ?>"
                                                data-observacionorden="<?= $row['observacion_orden'] ?>"
                                                data-fechainstalacion="<?= $row['fecha_instalacion'] ?>"
                                                data-datos="<?= $row['datos_lineas_moviles'] ?>"
                                                data-motivocancelacion="<?= $row['motivo_cancelacion'] ?>">
                                                <i class="fas fa-edit"></i></button>
                                            <button type="button" class="btn btn-sm btn-danger btn-delete" data-toggle="modal" data-target="#exampleModal" data-id="<?= $row['id_venta'] ?>"><i class="fas fa-trash"></i></button>
                                        </td>
                                        <td><?= $row['id_venta'] ?></td>
                                        <td><?= $row['dia_venta'] ?></td>
                                        <td><?= $row['agente'] ?></td>
                                        <td><?= $row['cliente_nombre'] ?></td>
                                        <td><?= $row['documento_numero'] ?></td>
                                        <td><?= $row['tipo_cliente'] ?></td>
                                        <td><?= $row['telefono_1'] ?></td>
                                        <td><?= $row['producto'] ?></td>
                                        <td><?= $row['promocion'] ?></td>
                                        <td><?= $row['precio_final'] ?></td>
                                        <td><?= $row['estado_orden'] ?></td>
                                        <td><?= $row['tipo_venta'] ?></td>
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
        urlActualizar: '<?= base_url('ventas/vodafone/actualizar') ?>',
        urlGuardar: '<?= base_url('ventas/vodafone/guardar') ?>',
        urlEliminar: '<?= base_url('ventas/vodafone/eliminar') ?>',
        urlProducto: '<?= base_url('ventas/getProductos') ?>',
        csrfHash: '<?= csrf_hash() ?>'
    };
</script>
<script src="<?= base_url('assets/js/pages/ventas-vodafone.js') ?>"></script>

<?= $this->endSection() ?>