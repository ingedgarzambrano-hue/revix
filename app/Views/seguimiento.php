<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-4">
            </div>
        </div>
    </div>
    <div class="app-content">
        <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
                <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
            </ol>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header border-0">
                                <h3 class="card-title">Ventas del día</h3>
                            </div>
                            <div class="card-body">
                                <div class="d-flex">
                                    <canvas id="graf-agentes"></canvas>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="col-lg-12">
                        <div class="card">
                            <!-- /.col -->
                            <div class="col-md-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h3 class="card-title">Simple Full Width Table</h3>
                                    </div>
                                    <!-- /.card-header -->
                                    <div class="card-body p-0">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th style="width: 10px">#</th>
                                                    <th>Task</th>
                                                    <th>Progress</th>
                                                    <th style="width: 40px">Label</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="align-middle">
                                                    <td>1.</td>
                                                    <td>Update software</td>
                                                    <td>
                                                        <div class="progress progress-xs">
                                                            <div
                                                                class="progress-bar progress-bar-danger"
                                                                style="width: 55%"></div>
                                                        </div>
                                                    </td>
                                                    <td><span class="badge text-bg-danger">55%</span></td>
                                                </tr>
                                                <tr class="align-middle">
                                                    <td>2.</td>
                                                    <td>Clean database</td>
                                                    <td>
                                                        <div class="progress progress-xs">
                                                            <div class="progress-bar text-bg-warning" style="width: 70%"></div>
                                                        </div>
                                                    </td>
                                                    <td><span class="badge text-bg-warning">70%</span></td>
                                                </tr>
                                                <tr class="align-middle">
                                                    <td>3.</td>
                                                    <td>Cron job running</td>
                                                    <td>
                                                        <div class="progress progress-xs progress-striped active">
                                                            <div class="progress-bar text-bg-primary" style="width: 30%"></div>
                                                        </div>
                                                    </td>
                                                    <td><span class="badge text-bg-primary">30%</span></td>
                                                </tr>
                                                <tr class="align-middle">
                                                    <td>4.</td>
                                                    <td>Fix and squish bugs</td>
                                                    <td>
                                                        <div class="progress progress-xs progress-striped active">
                                                            <div class="progress-bar text-bg-success" style="width: 90%"></div>
                                                        </div>
                                                    </td>
                                                    <td><span class="badge text-bg-success">90%</span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <!-- /.card-body -->
                                </div>
                                <!-- /.card -->
                            </div>
                            <!-- /.col -->
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="d-block w-100" src="..." alt="Third slide">
                </div>
            </div>
            <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>

    </div>

</main>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const ventAge = document.getElementById('graf-agentes');
    const detPlan = document.getElementById('graf-plan');
    const detVenta = document.getElementById('graf-ventas');

    const ventasData = <?= json_encode($ventas) ?>;
    const ventasTipo = <?= json_encode($ventasTipo) ?>;
    const ventasPlan = <?= json_encode($ventasPlan) ?>;
    const ventasDia = <?= json_encode($ventasDia) ?>;
    const ventasMes = <?= json_encode($ventasMes) ?>;
    const ventasDevice = <?= json_encode($ventasDevice) ?>;
    const ventasGross = <?= json_encode($ventasGross) ?>;
    const ventasMetas = <?= json_encode($metas) ?>;

    console.log("venta: ", ventasData);

    let venta = 0;
    let ventaMes = 0;
    let ventaDevice = 0;
    let ventaGross = 0;
    let numeroMetaDia = 0;
    let numeroMetaMes = 0;
    let numeroMetaEquipo = 0;
    let numeroMetaMonto = 0;
    let numeroMetaGross = 0;
    let cumplimientoMes = 0;
    let cumplimientoDia = 0;
    let cumplimientoGross = 0;
    let cumplimientoDevice = 0;

    const numeroVenta = ventasDia[0].numVentas;
    const numeroVentaMes = ventasMes[0].numVentas;
    const numeroVentaGross = ventasGross[0].numVentas;
    const meta_dia = ventasMetas[0].meta_dia;
    const meta_equipo = ventasMetas[0].meta_equipo;
    const meta_mes = ventasMetas[0].meta_mes;
    const meta_monto = ventasMetas[0].meta_monto;
    const meta_gross = ventasMetas[0].meta_gross;
    const numeroVentaDevice = ventasDevice[0].numVentas;


    if (numeroVenta == 0 || numeroVenta == null || numeroVenta == undefined) {
        venta = 0;
    } else {
        venta = Number(numeroVenta);
    }
    /*if (numeroVentaMes == 0 || numeroVentaMes == null || numeroVentaMes == undefined) {
        ventaMes = 0;
    } else {
        ventaMes = Number(numeroVentaMes);
    }
    if (numeroVentaGross == 0 || numeroVentaGross == null || numeroVentaGross == undefined) {
        ventaGross = 0;
    } else {
        ventaGross = Number(numeroVentaGross);
    }
    if (numeroVentaDevice == 0 || numeroVentaDevice == null || numeroVentaDevice == undefined) {
        ventaDevice = 0;
    } else {
        ventaDevice = Number(numeroVentaDevice);
    }
    if (meta_dia == 0 || meta_dia == null || meta_dia == undefined) {
        numeroMetaDia = 0;
    } else {
        numeroMetaDia = Number(meta_dia);
    }
    if (meta_mes == 0 || meta_mes == null || meta_mes == undefined) {
        numeroMetaMes = 0;
    } else {
        numeroMetaMes = Number(meta_mes);
    }
    if (meta_equipo == 0 || meta_equipo == null || meta_equipo == undefined) {
        numeroMetaEquipo = 0;
    } else {
        numeroMetaEquipo = Number(meta_equipo);
    }
    if (meta_gross == 0 || meta_gross == null || meta_gross == undefined) {
        numeroMetaGross = 0;
    } else {
        numeroMetaGross = Number(meta_gross);
    }

    cumplimientoMes = Number(((ventaMes / numeroMetaMes) * 100).toFixed(1));
    if (cumplimientoMes !== cumplimientoMes || cumplimientoMes == null || cumplimientoMes == undefined) {
        cumplimientoMes = 0;
    }
    cumplimientoDia = Number(((venta / numeroMetaDia) * 100).toFixed(1));
    if (cumplimientoDia !== cumplimientoDia || cumplimientoDia == null || cumplimientoDia == undefined) {
        cumplimientoDia = 0;
    }
    cumplimientoGross = Number(((ventaGross / numeroMetaGross) * 100).toFixed(1));
    if (cumplimientoGross !== cumplimientoGross || cumplimientoGross == null || cumplimientoGross == undefined) {
        cumplimientoGross = 0;
    }
    cumplimientoDevice = Number(((ventaDevice / numeroMetaEquipo) * 100).toFixed(1));
    if (cumplimientoDevice !== cumplimientoDevice || cumplimientoDevice == null || cumplimientoDevice == undefined) {
        cumplimientoDevice = 0;
    }*/


    console.log("numeroMetaDia: ", venta, numeroMetaDia);

    /*const elemento = document.getElementById('numVentaDia');
    elemento.innerText = venta;
    const elementoMes = document.getElementById('numVentaMes');
    elementoMes.innerText = ventaMes;
    const elementoDev = document.getElementById('numVentaDevice');
    elementoDev.innerText = ventaDevice;
    const elementoGros = document.getElementById('numVentaGross');
    elementoGros.innerText = ventaGross;
    const elementoCMes = document.getElementById('cumplMes');
    elementoCMes.innerText = cumplimientoMes;
    const miBarra = document.getElementById('miBarraProgresoMes');
    miBarra.style.width = cumplimientoMes + '%';
    const elementoCDia = document.getElementById('cumplDia');
    elementoCDia.innerText = cumplimientoDia;
    const miBarraDia = document.getElementById('miBarraProgresoDia');
    miBarraDia.style.width = cumplimientoDia + '%';
    const elementoCDevice = document.getElementById('cumplDevice');
    elementoCDevice.innerText = cumplimientoDevice;
    const miBarraDevice = document.getElementById('miBarraProgresoDevice');
    miBarraDevice.style.width = cumplimientoDevice + '%';
    const elementoCGross = document.getElementById('cumplGross');
    elementoCGross.innerText = cumplimientoGross;
    const miBarraGross = document.getElementById('miBarraProgresoGross');
    miBarraGross.style.width = cumplimientoGross + '%';

    const elementoObj = document.getElementById('metaObjetivoMes');
    elementoObj.innerText = numeroMetaMes;
    const elementoDevi = document.getElementById('metaObjetivoDevice');
    elementoDevi.innerText = numeroMetaEquipo;
    const elementoDia = document.getElementById('metaObjetivoDia');
    elementoDia.innerText = numeroMetaDia;
    const elementoGross = document.getElementById('metaObjetivoGross');
    elementoGross.innerText = numeroMetaGross;*/


    const labels = ventasData.map(v => {
        return v.nombre.split(" ")[0];
    });

    const valores = ventasData.map(item => item.numVenta);
    const labelsTipo = ventasTipo.map(item => item.tipo_venta);
    const valoresTipo = ventasTipo.map(item => item.numTipo);
    const labelsPlan = ventasPlan.map(item => item.nombre);
    const valoresPlan = ventasPlan.map(item => item.numPlan);

console.log("valores: " ,valores,labels )
    new Chart(ventAge, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Total Ventas',
                data: valores,
                backgroundColor: labels.map((_, i) =>
                    `hsl(220, 75%, ${35 + i * 6}%)`
                ),
                borderWidth: 1
            }]
        },
        options: {
            indexAxis: 'x',
            responsive: true,
            scales: {
                x: {
                    grid: {
                        display: false // Quita las líneas verticales
                    }
                },
                y: {
                    grid: {
                        display: true // Quita las líneas horizontales
                    },
                    // Opcional: si quieres quitar también la línea del eje pero dejar los números
                    border: {
                        display: false
                    },
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1, // 🔥 saltos de 1 en 1
                        precision: 0 // 🔥 sin decimales
                    }
                }
            }
        }
    });
</script>
<?= $this->endSection() ?>