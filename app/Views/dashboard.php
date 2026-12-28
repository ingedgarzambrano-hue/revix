<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="app-main">
  <div id="fireworks-container" style="position: fixed; left: 0; top: 0; width: 100vw; height: 100vh; pointer-events: none; z-index: 9999;"></div>
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row mb-2">
        <div class="col-md-5">
          <h4 class="mt-2"><?= $page_title ?></h4>
        </div>
        <div class="col-md-7 d-flex justify-content-end align-items-center" id="consultaFecha">
          <div class="row">
            <div class="col-md-3">
              <div class="col-sm-12">
                <select name="asesor" id="asesor" class="form-control form-control-sm slAgente" required>
                  <option value="0">Todos</option>
                  <?php foreach ($agentes as $c): ?>
                    <option value="<?= $c['id_usuario'] ?>">
                      <?= esc($c['nombre']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="col-md-3">
              <div class="col-sm-12">
                <input type="date" class="form-control form-control-sm" id="fecha_inicio" name="fecha_inicio" required />
              </div>
            </div>
            <div class="col-md-3">
              <div class="col-sm-12">
                <input type="date" class="form-control form-control-sm" id="fecha_fin" name="fecha_fin" required />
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
      </div>
      <!--end::Row-->
    </div>
    <!--end::Container-->
  </div>
  <div class="app-content">
    <!--begin::Container-->
    <div class="container-fluid">
      <!-- Info boxes -->
      <div class="row">
        <div class="col-md-3 col-sm-6 col-12">
          <div class="info-box bg-gradient-sales">
            <span class="info-box-icon"> <i class="fas fa-bullseye"></i> </span>
            <div class="info-box-content">
              <span class="info-box-text">Objetivo mes <strong id="metaObjetivoMes">0</strong></span>
              <input type="hidden" name="id_rol" id="id_rol" value="<?= $id_rol ?>">
              <input type="hidden" name="id_campana" id="id_campana" value="<?= $id_campana ?>">
              <span class="info-box-number" id="numVentaMes">0</span>
              <div class="progress">
                <div class="progress-bar bg-warning" id="miBarraProgresoMes" style="width: 0%"></div>
              </div>
              <span class="progress-description">Cumplimiento <span id="cumplMes">0</span>%</span>
            </div>
          </div>
        </div>
        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-12">
          <div class="info-box bg-gradient-monto">
            <span class="info-box-icon">
              <svg
                height="32"
                fill="none"
                stroke="currentColor"
                stroke-width="1.5"
                viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg"
                aria-hidden="true">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"></path>
              </svg>
            </span>
            <div class="info-box-content">
              <span class="info-box-text">Objetivo día <strong id="metaObjetivoDia">0</strong></span>
              <span class="info-box-number" id="numVentaDia">0</span>
              <div class="progress">
                <div class="progress-bar bg-warning" id="miBarraProgresoDia" style="width: 0%"></div>
              </div>
              <span class="progress-description">Cumplimiento <span id="cumplDia">-</span>%</span>
            </div>
          </div>
        </div>
        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-12">
          <div class="info-box bg-gradient-gross">
            <span class="info-box-icon"> <i class="fas fa-trophy"></i> </span>
            <div class="info-box-content">
              <span class="info-box-text">Objetivo <?= ($id_campana == 3) ? 'instalada' : 'GROSS' ?> <strong id="metaObjetivoGross">-</strong></span>
              <span class="info-box-number" id="numVentaGross">-</span>
              <div class="progress">
                <div class="progress-bar bg-primary" id="miBarraProgresoGross" style="width: 0%"></div>
              </div>
              <span class="progress-description">Cumplimiento <span id="cumplGross">0</span>%</span>
              <!--<span class="progress-description">Mi promedio 1.6 </span>-->
            </div>
          </div>
        </div>
        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-12">
          <div class="info-box bg-gradient-grospro">
            <span class="info-box-icon"> <i class="fas fa-chart-line"></i> </span>
            <div class="info-box-content">
              <span class="info-box-text">Objetivo <?= ($id_campana == 3) ? '' : 'device' ?> <strong id="metaObjetivoDevice">-</strong></span>
              <span class="info-box-number" id="numVentaDevice">-</span>
              <div class="progress">
                <div class="progress-bar bg-primary" id="miBarraProgresoDevice" style="width: 0%"></div>
              </div>
              <span class="progress-description">Cumplimiento <span id="cumplDevice">0</span>%</span>
            </div>
          </div>
        </div>
      </div>
      <!-- /.row -->
      <!-- grafica -->
      <div class="row">
        <div class="col-md-9">
          <div class="card">
            <div class="card-header border-0">
              <h3 class="card-title">Total ventas: <span class="info-box-number" id="totalVentaDia">0</span></h3>
              <?php if (!in_array($id_rol, [5, 6, 7])): ?>
                <h3 class="card-title">&nbsp;- Total leads: <span class="info-box-number" id="totalLeads">0</span> - Ventas por leads <span class="info-box-number" id="ventasPorLeads">0</span> - % Efectividad <span class="info-box-number" id="efectividadLeads">0</span>%</h3>
              <?php endif; ?>
            </div>
            <div class="card-body">
              <div class="d-flex">
                <canvas id="graf-agentes"></canvas>

              </div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="info-box bg-gradient-mobile">
            <span class="info-box-icon"> <i class="fas fa-money-bill-wave"></i> </span>
            <div class="info-box-content">
              <?php $totalMonto = 0; ?>
              <span class="info-box-text">Meta monto <strong id="metaObjetivoMonto"> - </strong></span>
              <span class="info-box-number" id="numVentaMonto"></span>
              <div class="progress">
                <div class="progress-bar bg-warning" id="miBarraProgresoMonto" style="width: 0%"></div>
              </div>
              <span class="progress-description">Cumplimiento <span id="cumplMonto">0</span>%</span>
            </div>
          </div>
          <div id="tabMontoPlanes">
          </div>
        </div>
      </div>
      <!-- Grafica donag-->
      <div class="row">
        <div class="col-md-12">
          <div class="card mb-4">
            <div class="card-header">
              <h5 class="card-title">Informe</h5>
              <div class="card-tools">
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <!--begin::Row-->
              <div class="row">

                <div class="col-md-4">
                  <p class="text-center">
                    <strong>Origen de ventas - mes</strong>
                  </p>
                  <div class="card mb-4">
                    <div class="card-body p-0">
                      <?php $totalVentasOrigen = 0; ?>
                      <table class="table table-striped">
                        <thead>
                          <tr>
                            <th>Ítem</th>
                            <th style="width: 40px">Valor</th>
                          </tr>
                        </thead>
                        <tbody id="tabla-origen">
                          <?php if (!empty($ventasOrigen)): ?>
                            <?php foreach ($ventasOrigen as $key => $v): ?>
                              <?php $totalVentasOrigen += (int)$v->numOrigen; ?>
                              <tr class="align-middle">
                                <td><?= $v->referido ?></td>
                                <td><?= $v->numOrigen ?>
                                </td>
                              </tr>
                            <?php endforeach; ?>
                          <?php endif; ?>
                          <tr class="align-middle">
                            <td><strong>Total</strong></td>
                            <td><strong><?= $totalVentasOrigen ?></strong></td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <!-- /.card-body -->
                </div>
                <div class="col-md-4">
                  <p class="text-center">
                    <strong>Detalle de ventas - mes</strong>
                  </p>
                  <div class="card mb-4">
                    <div class="card-body p-0">
                      <?php $totalVentas = 0; ?>
                      <table class="table table-striped">
                        <thead>
                          <tr>
                            <th>Ítem</th>
                            <th style="width: 40px">Valor</th>
                          </tr>
                        </thead>
                        <tbody id="tabla-detalle">
                          <?php if (!empty($ventasTipo)): ?>
                            <?php foreach ($ventasTipo as $key => $v): ?>
                              <?php $totalVentas += (int)$v->numTipo; ?>
                              <tr class="align-middle">
                                <td><?= $v->tipo_venta ?></td>
                                <td><?= $v->numTipo ?></td>
                              </tr>
                            <?php endforeach; ?>
                          <?php endif; ?>
                          <tr class="align-middle">
                            <td><strong>Total</strong></td>
                            <td><strong><?= $totalVentas ?></strong></td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <p class="text-center">
                    <strong>Detalle de planes - mes</strong>
                  </p>
                  <div class="card mb-4">
                    <div class="card-body p-0">
                      <?php $totalVentasPlan = 0; ?>
                      <table class="table table-striped">
                        <thead>
                          <tr>
                            <th>Ítem</th>
                            <th style="width: 40px">Valor</th>
                            <th style="width: 40px">Monto</th>
                          </tr>
                        </thead>
                        <tbody id="tabla-planes">
                          <?php if (!empty($ventasPlan)): ?>
                            <?php foreach ($ventasPlan as $key => $v): ?>
                              <?php $totalVentasPlan += (int)$v->numPlan; ?>
                              <tr class="align-middle">
                                <td><?= $v->nombre ?></td>
                                <td><?= $v->numPlan ?></td>
                              </tr>
                            <?php endforeach; ?>
                          <?php endif; ?>
                          <tr class="align-middle">
                            <td><strong>Total</strong></td>
                            <td><strong><?= $totalVentasPlan ?></strong></td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                    <!-- /.card-body -->
                  </div>
                </div>
              </div>
              <!--end::Row-->
            </div>
          </div>
          <!-- /.card -->
        </div>
        <!-- /.col -->
      </div>
      <!-- row-->
      <div class="row">
        <div class="col-md-12">
          <div class="card mb-4">
            <div class="card-header">
              <h5 class="card-title">Informe</h5>
              <div class="card-tools">
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-4">
                  <p class="text-center">
                    <strong>Origen de ventas - mes</strong>
                  </p>
                  <div class="card mb-4">
                    <canvas id="graf-origen"></canvas>
                  </div>
                </div>
                <div class="col-md-4">
                  <p class="text-center">
                    <strong>Detalle de ventas - mes</strong>
                  </p>
                  <div class="card mb-4">
                    <canvas id="graf-ventas"></canvas>
                  </div>
                </div>
                <div class="col-md-4">
                  <p class="text-center">
                    <strong>Detalle de planes - mes</strong>
                  </p>
                  <div class="card mb-4">
                    <canvas id="graf-plan"></canvas>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- /.card -->
        </div>
      </div> <!-- / row -->
      <div class="row">
        <div class="col-lg-4">
          <div class="card">
            <div class="card-header border-0">
              <strong><?= ($id_campana == 3) ? 'Franja' : 'Tipo de entrega' ?></strong>
            </div>
            <div class="card-body">
              <div class="d-flex">
                <canvas id="graf-entrega"></canvas>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="card">
            <div class="card-header border-0">
              <strong>Estado de orden</strong>
            </div>
            <div class="card-body">
              <div class="d-flex">
                <canvas id="graf-estado"></canvas>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="card">
            <div class="card-header border-0">
              <strong>Motivos de rechazos</strong>
            </div>
            <div class="card-body">
              <div class="d-flex">
                <canvas id="graf-motivo"></canvas>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="card">
            <div class="card-header border-0">
              <div class="row">
                <div class="col-lg-6"><strong>Productos</strong></div>
                <?php if ((string) $id_campana === '3'): ?>
                <div class="col-lg-6"><select name="productos" id="productos" class="form-control form-control-sm slAgente" required>
                    <option value="Internet Hogar">Internet Hogar</option>
                    <option value="Televisión Hogar">Televisión Hogar</option>
                    <option value="Telefonía Hogar">Telefonía Hogar</option>
                    <option value="Adicionales / Equipos">Adicionales / Equipos</option>
                  </select>
                </div>
                <?php endif; ?>
              </div>
            </div>
            <div class="card-body">
              <div class="d-flex">
                <canvas id="graf-producto"></canvas>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-7">
          <div class="card">
            <div class="card-header border-0">
              <div class="row">
                <div class="col-lg-6"><strong>Geografica</strong></div>
                <div class="col-lg-6"><select name="geografia" id="geografia" class="form-control form-control-sm slAgente" required>
                    <option value="Departamento">Departamento</option>
                    <option value="Municipios">Municipios</option>
                    <option value="Regional">Regional</option>
                    <?php if ((string) $id_campana === '3'): ?>
                      <option value="Estrato">Estrato</option>
                    <?php endif; ?>
                  </select>
                </div>
              </div>
            </div>
            <div class="card-body">
              <div class="d-flex">
                <canvas id="graf-geografia"></canvas>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-9" id="consultaAgente">
          <div class="card">
            <div class="card-header">
              <p class="text-center"><strong>Gráfico de ventas día</strong></p>
            </div>
            <div class="card-body">
              <canvas id="graf-ventasDia"></canvas>
            </div>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="card">
            <div class="card-header border-0">
              <strong>Género</strong>
            </div>
            <div class="card-body">
              <div class="d-flex">
                <canvas id="graf-genero"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>
        <!-- / row -->
        <div class="row">
          <div class="col-lg-6">
            <div class="card">
              <div class="card-header border-0">
                <h3 class="card-title">Ventas del mes - Total: <span class="info-box-number" id="totalRanking">0</span></h3>
              </div>
              <div class="card-body">
                <div class="d-flex">
                  <canvas id="graf-ageMes"></canvas>

                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6" id="consultaAgente">
            <div class="card">
              <div class="card-header">
                <p class="text-center"><strong>Competición de agentes</strong></p>
              </div>
              <div class="card-body">
                <div id="tabAgentePorcen">
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- / row -->
      </div>
      <!--end::Container-->
    </div>
    <!--end::App Content-->
</main>

<!-- /.row -->
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  function formatCOP(valor, campana) {
    const isCamp = campana != '2';

    return new Intl.NumberFormat(isCamp ? 'es-CO' : 'es-ES', {
      style: 'currency',
      currency: isCamp ? 'COP' : 'EUR',
      minimumFractionDigits: isCamp ? 0 : 2
    }).format(valor);

  }
</script>
<script>
  // Definimos las rutas aquí porque este archivo SÍ procesa PHP
  const SiteConfig = {
    baseUrl: '<?= base_url() ?>',
    urlActualizar: '<?= base_url('dashboard/kpiVentasHoy') ?>',
    urlRankingAgentes: '<?= base_url('dashboard/RankingAgentes') ?>',
    urlRankingOrigen: '<?= base_url('dashboard/RankingOrigen') ?>',
    urlRankingPlan: '<?= base_url('dashboard/RankingPlan') ?>',
    urlRankingDetalle: '<?= base_url('dashboard/RankingDetalle') ?>',
    urlRankingEntrega: '<?= base_url('dashboard/RankingEntrega') ?>',
    urlRankingEstado: '<?= base_url('dashboard/RankingEstado') ?>',
    urlRankingMotivo: '<?= base_url('dashboard/RankingMotivo') ?>',
    urlRankingGenero: '<?= base_url('dashboard/RankingGenero') ?>',
    urlRankingGeografia: '<?= base_url('dashboard/RankingGeografia') ?>',
    urlRankingProducto: '<?= base_url('dashboard/RankingProducto') ?>',
    urlPorcentajeVenta: '<?= base_url('dashboard/porcentajeVenta') ?>',
    urlVentasPorDia: '<?= base_url('dashboard/ventasPorDia') ?>',
    urlKpiLeads: '<?= base_url('dashboard/kpiLeads') ?>',
    csrfHash: '<?= csrf_hash() ?>'
  };
</script>
<script src="<?= base_url('assets/js/pages/dashboard.js') ?>"></script>
<?= $this->endSection() ?>