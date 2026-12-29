<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center mb-2 g-2">
        <div class="col-12 col-xl-4 d-flex align-items-center gap-2">
          <h4 class="mb-0"><?= $page_title ?></h4>
          <span class="badge bg-dark" id="badgeOrigenActivo">Todos (Meta y Google)</span>
        </div>
        <div class="col-12 col-xl-8" id="consultaFecha">
          <div class="d-flex flex-wrap flex-lg-nowrap justify-content-xl-end align-items-center gap-2">
            <select class="form-control form-select-sm w-auto" id="inputAds" name="inputAds" required>
              <option selected value="Todos">Todos (Meta y Google)</option>
              <option value="Meta">Meta</option>
              <option value="Google">Google</option>
            </select>

            <a href="<?= base_url('marketing/googleAuth') ?>" class="btn btn-outline-success btn-sm text-nowrap">Reconectar Google</a>

            <button type="button" class="btn btn-primary btn-sm text-nowrap" id="btnActualizarMetaMark">
              Actualizar
            </button>

            <select class="form-control form-select-sm w-auto" id="puntoFiltro" name="puntoFiltro" required>
              <option selected value="1">Diario</option>
              <option value="2">Mes</option>
              <option value="3">Semanal</option>
              <option value="4">Por hora</option>
            </select>

            <input type="date" class="form-control form-control-sm w-auto" id="fecha_inicio" name="fecha_inicio" required />

            <input type="date" class="form-control form-control-sm w-auto" id="fecha_fin" name="fecha_fin" required />

            <button type="button" id="btnFiltrar" class="btn btn-success btn-sm text-nowrap">
              Consultar
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--end::App Content Header-->

  <div class="app-content">
    <div class="container-fluid">
      <div class="row justify-content-between">

        <div class="col-6 col-md-2 col-xxl-2 text-center border-start-xxl border-end-xxl-0">
          <div class="info-box">
            <span class="info-box-icon text-bg-danger shadow-sm bg-gradient-mobile">
              <i class="bi bi-cash"></i>
            </span>
            <div class="info-box-content" style="color: #000 !important;">
              <span class="info-box-text">Total Gastado</span>
              <span class="info-box-number" id="kpiEfectivo">0</span>
              <small class="text-muted d-block kpi-split" id="splitEfectivo" style="font-size: 0.70rem;"></small>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-2 col-xxl-2 text-center border-start-xxl border-end-xxl-0">
          <div class="info-box">
            <span class="info-box-icon text-bg-success shadow-sm bg-gradient-monto">
              <i class="bi bi-cash-stack"></i>
            </span>
            <div class="info-box-content" style="color: #000 !important;">
              <span class="info-box-text">CPL</span>
              <span class="info-box-number" id="kpiCPL">0</span>
              <small class="text-muted d-block kpi-split" id="splitCPL" style="font-size: 0.70rem;"></small>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-2 col-xxl-2 text-center border-start-xxl border-end-xxl-0">
          <div class="info-box">
            <span class="info-box-icon text-bg-warning shadow-sm bg-gradient-grospro">
              <i class="bi bi-cash-stack"></i>
            </span>
            <div class="info-box-content" style="color: #000 !important;">
              <span class="info-box-text">CPA</span>
              <span class="info-box-number" id="kpiCPA">0</span>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-2 col-xxl-2 text-center border-start-xxl border-end-xxl-0">
          <div class="info-box">
            <span class="info-box-icon text-bg-warning shadow-sm" style="background: linear-gradient(135deg, #78c9ff 0%, #007bff 100%);">
              <i class="bi bi-cash"></i>
            </span>
            <div class="info-box-content" style="color: #000 !important;">
              <span class="info-box-text">CPA Ajustado</span>
              <span class="info-box-number" id="kpiCPAJUST">0</span>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-2 col-xxl-2 text-center border-start-xxl border-end-xxl-0">
          <div class="info-box">
            <span class="info-box-icon text-bg-primary shadow-sm bg-gradient-sales">
              <i class="bi bi-people-fill"></i>
            </span>
            <div class="info-box-content" style="color: #000 !important;">
              <span class="info-box-text">Total Leads</span>
              <span class="info-box-number" id="kpiLeads">0</span>
              <small class="text-muted d-block kpi-split" id="splitLeads" style="font-size: 0.70rem;"></small>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-2 col-xxl-2 text-center border-start-xxl border-end-xxl-0">
          <div class="info-box">
            <span class="info-box-icon text-bg-warning shadow-sm bg-gradient-gross">
              <i class="bi bi-credit-card-2-front"></i>
            </span>
            <div class="info-box-content" style="color: #000 !important;">
              <span class="info-box-text">% Conversion Ventas</span>
              <span class="info-box-number" id="kpiConvVP">0</span>
              <small class="text-muted d-block kpi-split" id="splitConvVP" style="font-size: 0.70rem;"></small>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-2 col-xxl-2 text-center border-start-xxl border-end-xxl-0">
          <div class="info-box">
            <span class="info-box-icon text-bg-success shadow-sm bg-gradient-monto">
              <i class="bi bi-cursor-fill"></i>
            </span>
            <div class="info-box-content" style="color: #000 !important;">
              <span class="info-box-text">Clics</span>
              <span class="info-box-number" id="kpiClics">0</span>
              <small class="text-muted d-block kpi-split" id="splitClics" style="font-size: 0.70rem;"></small>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-2 col-xxl-2 text-center border-start-xxl border-end-xxl-0">
          <div class="info-box">
            <span class="info-box-icon text-bg-warning shadow-sm" style="background: linear-gradient(135deg, #78c9ff 0%, #007bff 100%);">
              <i class="bi bi-eye-fill"></i>
            </span>
            <div class="info-box-content" style="color: #000 !important;">
              <span class="info-box-text">Impresiones</span>
              <span class="info-box-number" id="kpiImpr">0</span>
              <small class="text-muted d-block kpi-split" id="splitImpr" style="font-size: 0.70rem;"></small>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-2 col-xxl-2 text-center border-start-xxl border-end-xxl-0">
          <div class="info-box">
            <span class="info-box-icon text-bg-primary shadow-sm bg-gradient-sales">
              <i class="bi bi-percent"></i>
            </span>
            <div class="info-box-content" style="color: #000 !important;">
              <span class="info-box-text">% Conv. Ajustado</span>
              <span class="info-box-number" id="kpiConvAjust">0%</span>
            </div>
          </div>
        </div>

        <!-- <div id="cardReach" class="col-6 col-md-2 col-xxl-2 text-center border-start-xxl border-end-xxl-0">
          <div class="info-box">
            <span class="info-box-icon text-bg-primary shadow-sm bg-gradient-sales">
              <i class="bi bi-broadcast"></i>
            </span>
            <div class="info-box-content" style="color: #000 !important;">
              <span class="info-box-text">Alcance <small class="text-muted">(Meta)</small></span>
              <span class="info-box-number" id="kpiReach">0</span>
            </div>
          </div>
        </div> -->

        <div id="cardFrec" class="col-6 col-md-2 col-xxl-2 text-center border-start-xxl border-end-xxl-0">
          <div class="info-box">
            <span class="info-box-icon text-bg-warning shadow-sm bg-gradient-gross">
              <i class="bi bi-arrow-repeat"></i>
            </span>
            <div class="info-box-content" style="color: #000 !important;">
              <span class="info-box-text">Frecuencia <small class="text-muted">(Meta)</small></span>
              <span class="info-box-number" id="kpiFrec">0</span>
            </div>
          </div>
        </div>

        <div class="col-12 col-md-4 col-xxl-4 text-center border-start-xxl border-end-xxl-0">
          <div class="info-box">
            <span class="info-box-icon text-bg-danger shadow-sm bg-gradient-mobile">
              <i class="bi bi-cash-stack"></i>
            </span>
            <div class="info-box-content" style="color: #000 !important;">
              <span class="info-box-text">Total Ventas</span>
              <span class="info-box-number" id="kpiTotalVenta">0</span>
              <small class="text-muted d-block" id="splitVentasFuentes" style="font-size: 0.72rem;"></small>
            </div>
          </div>
        </div>

        <!-- <div class="col-6 col-md-2 col-xxl-2 text-center border-start-xxl border-end-xxl-0">
          <div class="info-box">
            <span class="info-box-icon text-bg-warning shadow-sm bg-gradient-grospro">
              <i class="bi bi-person-plus-fill"></i>
            </span>
            <div class="info-box-content" style="color: #000 !important;">
              <span class="info-box-text">Ventas Leads</span>
              <span class="info-box-number" id="kpiTotalLeads">0</span>
            </div>
          </div>
        </div> -->

        <!-- <div class="col-6 col-md-2 col-xxl-2 text-center border-start-xxl border-end-xxl-0">
          <div class="info-box">
            <span class="info-box-icon text-bg-danger shadow-sm bg-gradient-mobile">
              <i class="bi bi-cash-stack"></i>
            </span>
            <div class="info-box-content" style="color: #000 !important;">
              <span class="info-box-text">Total Ventas</span>
              <span class="info-box-number" id="kpiTotalVenta">0</span>
            </div>
          </div>
        </div> -->

      </div>

      <!-- Gráfico Importe Gastado -->
      <div class="row">
        <div class="col-md-12">
          <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h5 class="card-title mb-0">Reporte importe gastado <span class="badge bg-secondary ms-1 lbl-fuente-graf">Todos</span></h5>
              <select id="formatoNumerosImport" class="form-select form-select-sm w-auto">
                <option value="mil">Ninguno</option>
                <option value="k">K</option>
                <option value="m" selected>Millones</option>
              </select>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-12">
                  <p class="text-center">
                    <strong>Gastado desde <span id="totalVenta">0</span></strong>
                  </p>
                  <canvas id="graf-ventas"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Gráfico Impresiones, Alcance, Click, Leads y Frecuencia -->
      <div class="row">
        <div class="col-md-12">
          <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h5 class="card-title mb-0">Gráfico de Impresiones, Alcance, Click, Leads y Frecuencia <span class="badge bg-secondary ms-1 lbl-fuente-graf">Todos</span></h5>
              <select id="formatoNumerosACLF" class="form-select form-select-sm w-auto">
                <option value="mil">Ninguno</option>
                <option value="k">K</option>
              </select>
            </div>
            <div class="card-body">
              <canvas id="graf-metodos"></canvas>
            </div>
          </div>
        </div>
      </div>

      <!-- Conversión, Ventas y CP -->
      <div class="row">
        <div class="col-xl-12 mb-4">
          <div class="card shadow-none border border-300">
            <div class="card-header">
              <h5 class="card-title mb-0">Gráfico de % de conversión <span class="badge bg-secondary ms-1 lbl-fuente-graf">Todos</span></h5>
            </div>
            <div class="card-body p-0">
              <canvas id="graf-conversion"></canvas>
            </div>
          </div>
        </div>

        <div class="col-xl-12 mb-4">
          <div class="card shadow-none border border-300">
            <div class="card-header">
              <h5 class="card-title mb-0">Gráfico de ventas <span class="badge bg-secondary ms-1 lbl-fuente-graf">Todos</span></h5>
            </div>
            <div class="card-body p-0">
              <canvas id="graf-ventasLinea"></canvas>
            </div>
          </div>
        </div>

        <div class="col-xl-12 mb-4">
          <div class="card shadow-none border border-300">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h5 class="card-title mb-0">Gráfico CPL, CPA y CPA Ajustado <span class="badge bg-secondary ms-1 lbl-fuente-graf">Todos</span></h5>
              <select id="formatoNumerosCp" class="form-select form-select-sm w-auto">
                <option value="mil">Ninguno</option>
                <option value="k" selected>K</option>
              </select>
            </div>
            <div class="card-body p-0">
              <canvas id="graf-cp"></canvas>
            </div>
          </div>
        </div>

        <!-- Género -->
        <div class="col-xl-12 mb-4">
          <div class="card shadow-none border border-300">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h5 class="card-title mb-0">Género <span class="badge bg-secondary ms-1 lbl-fuente-graf">Todos</span></h5>
              <select id="formatoNumerosGenero" class="form-select form-select-sm w-auto">
                <option value="mil">Ninguno</option>
                <option value="k" selected>K</option>
              </select>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-12">
                  <div class="card mb-4">
                    <div class="card-body p-0">
                      <table class="table table-striped mb-0">
                        <thead>
                          <tr>
                            <th>Ítem</th>
                            <th>Origen</th>
                            <th>Leads</th>
                            <th class="col-split-origen">Desglose Leads (M / G)</th>
                            <th>Amount spent (COP)</th>
                            <th>CPL</th>
                          </tr>
                        </thead>
                        <tbody id="tabla-genero"></tbody>
                      </table>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="card mb-4">
                    <canvas id="graf-genero"></canvas>
                  </div>
                </div>
                <div class="col-md-8">
                  <div class="card mb-4">
                    <canvas id="graf-generoDetalle"></canvas>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Edad -->
        <div class="col-xl-12 mb-4">
          <div class="card shadow-none border border-300">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h5 class="card-title mb-0">Edad <span class="badge bg-secondary ms-1 lbl-fuente-graf">Todos</span></h5>
              <select id="formatoNumerosEdad" class="form-select form-select-sm w-auto">
                <option value="mil">Ninguno</option>
                <option value="k" selected>K</option>
              </select>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-12">
                  <div class="card mb-4">
                    <div class="card-body p-0">
                      <table class="table table-striped mb-0">
                        <thead>
                          <tr>
                            <th>Ítem</th>
                            <th>Origen</th>
                            <th>Leads</th>
                            <th class="col-split-origen">Desglose Leads (M / G)</th>
                            <th>Amount spent (COP)</th>
                            <th>CPL</th>
                          </tr>
                        </thead>
                        <tbody id="tabla-edad"></tbody>
                      </table>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="card mb-4">
                    <canvas id="graf-edad"></canvas>
                  </div>
                </div>
                <div class="col-md-8">
                  <div class="card mb-4">
                    <canvas id="graf-edadDetalle"></canvas>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Plataformas -->
        <div class="col-xl-12 mb-4">
          <div class="card shadow-none border border-300">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h5 class="card-title mb-0">Plataformas <span class="badge bg-secondary ms-1 lbl-fuente-graf">Todos</span></h5>
              <select id="formatoNumerosPlataforma" class="form-select form-select-sm w-auto">
                <option value="mil">Ninguno</option>
                <option value="k" selected>K</option>
              </select>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-12">
                  <div class="card mb-4">
                    <div class="card-body p-0">
                      <table class="table table-striped mb-0">
                        <thead>
                          <tr>
                            <th>Ítem</th>
                            <th>Integrador</th>
                            <th>Leads</th>
                            <th>Amount spent (COP)</th>
                            <th>CPL</th>
                          </tr>
                        </thead>
                        <tbody id="tabla-plataforma"></tbody>
                      </table>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="card mb-4">
                    <canvas id="graf-plataforma"></canvas>
                  </div>
                </div>
                <div class="col-md-8">
                  <div class="card mb-4">
                    <canvas id="graf-plataformaDetalle"></canvas>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</main>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if (session()->getFlashdata('success')): ?>
  Swal.fire('Listo', '<?= esc(session()->getFlashdata('success'), 'js') ?>', 'success');
<?php elseif (session()->getFlashdata('error')): ?>
  Swal.fire('Error', '<?= esc(session()->getFlashdata('error'), 'js') ?>', 'error');
<?php endif; ?>
<script>
  const SiteConfig = {
    baseUrl: '<?= base_url() ?>',
    urlkpispend: '<?= base_url('marketing/kpispend') ?>',
    urlLinea: '<?= base_url('marketing/kpiLinea') ?>',
    urlConversion: '<?= base_url('marketing/conversion') ?>',
    urlSincronizarAds: '<?= base_url('marketing/sincronizarAds') ?>',
    urlMetaads: '<?= base_url('cron/meta-ads-sync') ?>',
    urlGoogleads: '<?= base_url('cron/google-ads-sync') ?>',
    urlSocialNetworks: '<?= base_url('dashboard/RankingOrigen') ?>',
    urlSexo: '<?= base_url('marketing/kpiGenero') ?>',
    urlEdad: '<?= base_url('marketing/RankingEdad') ?>',
    urlPlataforma: '<?= base_url('marketing/kpiPlataforma') ?>',
    csrfHash: '<?= csrf_hash() ?>'
  };

  function formatCOP(valor) {
    return new Intl.NumberFormat('es-CO', {
      style: 'currency',
      currency: 'COP',
      minimumFractionDigits: 0
    }).format(valor || 0);
  }
</script>
<script src="<?= base_url('assets/js/pages/marketing.js') ?>"></script>
<?= $this->endSection() ?>