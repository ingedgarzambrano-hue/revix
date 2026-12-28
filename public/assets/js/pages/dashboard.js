let gfVentasDia;
let gfVentaPlan;
let gfVentaDetalle;
let gfVentaOrigen;
let gfVentaMes;
let gfVentaEntrega;
let gfVentaEstado;
let gfVentaMotivo;
let gfVentaGenero;
let gfVentaGeografia;
let gfVentaProducto;
let gfVentaPorDia;
let numeroMetaDia = 0;
let numeroMetaMes = 0;
let numeroMetaEquipo = 0;
let numeroMetaGross = 0;
let numeroMetaMonto = 0;
let numeroVentaMonto = 0;
let numeroVentaOrigen = 0;
Chart.register(ChartDataLabels);

const rolUser = document.getElementById("id_rol").value;
const campanaUser = document.getElementById("id_campana").value;

if (rolUser == 5) {
  document.getElementById('consultaFecha').style.visibility = 'hidden';
};

function cargarVentas() {
  const fechas = obtenerFechas();
  $.ajax({
    url: SiteConfig.urlActualizar,
    type: "POST",
    data: {
      fechaInicio: fechas.fechaInicio,
      fechaFin: fechas.fechaFin
    },
    dataType: "json",
    success: function (data) {
      let totalMonto = 0;
      let valorMeta = 0;

      let diasVendidos = data.diasVendidos.dias_vendidos;
      const ventas = data.ventas || [];
      const ventasMetas = data.metas || [];
      const ventasDia = data.ventasDia || [];
      const ventasMes = data.ventasMes || [];
      const ventasGross = data.ventasGross || [];
      const ventasMonto = data.ventasMonto || [];
      const ventasDevice = data.ventasDevice || [];
      const meta_dia = ventasMetas[0].meta_dia;
      const meta_equipo = ventasMetas[0].meta_equipo;
      const meta_mes = ventasMetas[0].meta_mes;
      const meta_monto = ventasMetas[0].meta_monto;
      const meta_gross = ventasMetas[0].meta_gross;
      const numeroVenta = ventasDia[0].numVentas;
      //const numeroVentaMes = ventasMes[0].numVentas;
      const numeroVentaMes = ventasMes.length > 0
        ? ventasMes[0].numVentas
        : 0;
      const numeroVentaGross = ventasGross[0].numVentas;
      const numeroVentaDevice = ventasDevice[0].numVentas;
      ventasMonto.forEach(element => {
        totalMonto += Number(element.valPlan);
      });


      let html = "";
      let total = 0;
      ventasMonto.forEach(v => {
        html += `
          <div class="info-box-monto bg-gradient-greev1" style="padding: 0px!importan">
            <span class="info-box-icon" style="margin-right: 10px;"> 
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="5" width="20" height="14" rx="2" />
                    <line x1="2" y1="10" x2="22" y2="10" />
                    <path d="M12 14h.01" />
                    <circle cx="12" cy="12" r="3" />
              </svg>
            </span>
            <div class="info-box-content">
                  <span class="info-box-text">${v.nombre}</span>
                  <span class="info-box-number">${formatCOP(v.valPlan, campanaUser)}</span>
            </div>
          </div>
        `;
      });

      /* ventasMonto.forEach(v => {
         html += `
           <div class="col">
            <div class="text-center border-end">
                <h5 class="fw-bold mb-0 mt-2"><span id="kpiConvVP">${formatCOP(v.valPlan, campanaUser)}</span></h5>
                <span class="text">${v.nombre}</span>
             </div>
           </div>
         `;
       });*/

      $("#tabMontoPlanes").html(html);

      /* Metas */
      if (meta_dia == 0 || meta_dia == null || meta_dia == undefined) {
        numeroMetaDia = 0;
      } else {
        numeroMetaDia = Number(meta_dia);
      } if (meta_mes == 0 || meta_mes == null || meta_mes == undefined) {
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
      if (meta_monto == 0 || meta_monto == null || meta_monto == undefined) {
        numeroMetaMonto = 0;
      } else {
        numeroMetaMonto = meta_monto;
      }

      /* valor */
      let venta = 0;
      if (numeroVenta == 0 || numeroVenta == null || numeroVenta == undefined) {
        venta = 0;
      } else {
        venta = Number(numeroVenta);
      }
      let ventaMes = 0;
      if (numeroVentaMes == 0 || numeroVentaMes == null || numeroVentaMes == undefined) {
        ventaMes = 0;
      } else {
        ventaMes = Number(numeroVentaMes);
      }
      let ventaGross = 0;
      if (numeroVentaGross == 0 || numeroVentaGross == null || numeroVentaGross == undefined) {
        ventaGross = 0;
      } else {
        ventaGross = Number(numeroVentaGross);
      }
      let ventaDevice = 0;
      if (numeroVentaDevice == 0 || numeroVentaDevice == null || numeroVentaDevice == undefined) {
        ventaDevice = 0;
      } else {
        ventaDevice = Number(numeroVentaDevice);
      }
      let ventaMonto = 0;
      if (numeroVentaMonto == 0 || numeroVentaMonto == null || numeroVentaMonto == undefined) {
        ventaMonto = 0;
      } else {
        ventaMonto = Number(numeroVentaMonto);
      }
      let ventaOrigen = 0;
      if (numeroVentaOrigen == 0 || numeroVentaOrigen == null || numeroVentaOrigen == undefined) {
        ventaOrigen = 0;
      } else {
        ventaOrigen = Number(numeroVentaOrigen);
      }

      const elementoObj = document.getElementById('metaObjetivoMes');
      elementoObj.innerText = numeroMetaMes;
      const elementoDevi = document.getElementById('metaObjetivoDevice');
      elementoDevi.innerText = numeroMetaEquipo;
      const elementoDia = document.getElementById('metaObjetivoDia');
      elementoDia.innerText = numeroMetaDia;
      const elementoGross = document.getElementById('metaObjetivoGross');
      elementoGross.innerText = numeroMetaGross;
      const elementoMonto = document.getElementById('metaObjetivoMonto');
      elementoMonto.innerText = formatCOP(numeroMetaMonto, campanaUser);
      const elemento = document.getElementById('numVentaDia');
      elemento.innerText = venta;
      const elementoMes = document.getElementById('numVentaMes');
      elementoMes.innerText = ventaMes;
      const elementoDev = document.getElementById('numVentaDevice');
      elementoDev.innerText = ventaDevice;
      const elementoGros = document.getElementById('numVentaGross');
      elementoGros.innerText = ventaGross;
      const elementoVMonto = document.getElementById('numVentaMonto');
      elementoVMonto.innerText = formatCOP(totalMonto, campanaUser);
      console.log("ventas: ", ventas)

      const labels = ventas.map(v => {
        return v.nombre;
      });

      if (diasVendidos == 0) diasVendidos = 1;
console.log("diasVendidos",diasVendidos);
      const metaProyeccionDia = Number(data.metaProyeccion) || 6;

      if (rolUser == 5) {
        valorMeta = metaProyeccionDia;
      } else {
        valorMeta = diasVendidos * metaProyeccionDia;
      }
      const valores = ventas.map(item => item.numVenta);

      ventas.forEach(v => {
        total += parseInt(v.numVenta) || 0;
      });
      document.getElementById('totalVentaDia').innerText = total;

      if (!gfVentasDia) {
        const ctx = document.getElementById('graf-agentes').getContext('2d');
        const minL = 35;
        const maxL = 65;
        gfVentasDia = new Chart(ctx, {
          type: 'bar',
          data: {
            labels: labels,
            datasets: [{
              label: 'Total Ventas',
              data: valores,
              backgroundColor: labels.map((_, i) => {
                const ratio = i / (labels.length - 1);
                const lightness = minL + (maxL - minL) * ratio;
                return `hsl(220, 75%, ${lightness}%)`;
              }),
              borderWidth: 1
            }],

          },
          options: {
            responsive: true,
            plugins: {
              legend: {
                display: false
              },
              datalabels: {
                font: {
                  weight: 'bold',
                  size: 16
                },
                color: '#ffffff',
              },
              title: {
                display: true,
                text: 'Total Ventas -  Proyección'
              },
              annotation: {
                annotations: {
                  lineaMeta: {
                    type: 'line',
                    yMin: valorMeta,
                    yMax: valorMeta,
                    borderColor: 'rgb(255, 0, 0)',
                    borderWidth: 2,
                    label: {
                      display: true,
                      content: 'Meta: ' + valorMeta,
                      position: 'start',
                      backgroundColor: 'rgba(255, 0, 0, 0.8)'
                    }
                  }
                }
              }
            },
            scales: {
              x: {
                //offset: false,
                grid: { display: false }
              },
              y: {
                grid: { display: true },
                border: { display: false },
                beginAtZero: true,
                ticks: {
                  stepSize: 1,
                  precision: 0
                }
              }
            }
          }
        });

      } else {
        gfVentasDia.data.labels = labels;
        gfVentasDia.data.datasets[0].data = valores;
        gfVentasDia.data.datasets[0].backgroundColor = labels.map((_, i) => {
          const minL = 35;
          const maxL = 65;

          const ratio = labels.length > 1 ? i / (labels.length - 1) : 0;
          const lightness = minL + (maxL - minL) * ratio;

          return `hsl(220, 75%, ${lightness}%)`;
        });

        if (gfVentasDia.options.plugins.annotation.annotations.lineaMeta) {
          gfVentasDia.options.plugins.annotation.annotations.lineaMeta.yMin = valorMeta;
          gfVentasDia.options.plugins.annotation.annotations.lineaMeta.yMax = valorMeta;
          gfVentasDia.options.plugins.annotation.annotations.lineaMeta.label.content = `Meta: ${valorMeta}`;
        }

        gfVentasDia.update();
      }

      let cumplimientoDia = Number(((venta / numeroMetaDia) * 100).toFixed(1));
      if (cumplimientoDia !== cumplimientoDia || cumplimientoDia == null || cumplimientoDia == undefined || cumplimientoDia == Infinity) {
        cumplimientoDia = 0;
      }
      let cumplimientoMes = Number(((ventaMes / numeroMetaMes) * 100).toFixed(1));
      if (cumplimientoMes !== cumplimientoMes || cumplimientoMes == null || cumplimientoMes == undefined || cumplimientoMes == Infinity) {
        cumplimientoMes = 0;
      }
      let cumplimientoGross = Number(((ventaGross / numeroMetaGross) * 100).toFixed(1));
      if (cumplimientoGross !== cumplimientoGross || cumplimientoGross == null || cumplimientoGross == undefined || cumplimientoGross == Infinity) {
        cumplimientoGross = 0;
      }
      let cumplimientoDevice = Number(((ventaDevice / numeroMetaEquipo) * 100).toFixed(1));
      if (cumplimientoDevice !== cumplimientoDevice || cumplimientoDevice == null || cumplimientoDevice == undefined || cumplimientoDevice == Infinity) {
        cumplimientoDevice = 0;
      }
      let cumplimientoMonto = Number(((totalMonto / numeroMetaMonto) * 100).toFixed(1));
      if (cumplimientoMonto !== cumplimientoMonto || cumplimientoMonto == null || cumplimientoMonto == undefined || cumplimientoMonto == Infinity) {
        cumplimientoMonto = 0;
      }

      const elementoCDia = document.getElementById('cumplDia');
      elementoCDia.innerText = cumplimientoDia;
      const miBarraDia = document.getElementById('miBarraProgresoDia');
      miBarraDia.style.width = cumplimientoDia + '%';
      const elementoCMes = document.getElementById('cumplMes');
      elementoCMes.innerText = cumplimientoMes;
      const miBarra = document.getElementById('miBarraProgresoMes');
      miBarra.style.width = cumplimientoMes + '%';
      const elementoCGross = document.getElementById('cumplGross');
      elementoCGross.innerText = cumplimientoGross;
      const miBarraGross = document.getElementById('miBarraProgresoGross');
      miBarraGross.style.width = cumplimientoGross + '%';
      const elementoCDevice = document.getElementById('cumplDevice');
      elementoCDevice.innerText = cumplimientoDevice;
      const miBarraDevice = document.getElementById('miBarraProgresoDevice');
      miBarraDevice.style.width = cumplimientoDevice + '%';
      const elementoCMonto = document.getElementById('cumplMonto');
      elementoCMonto.innerText = cumplimientoMonto;
      const miBarraMonto = document.getElementById('miBarraProgresoMonto');
      miBarraMonto.style.width = cumplimientoMonto + '%';
    }
  });
};

function cargarPlanes() {
  const fechas = obtenerFechas();
  const id_agente = $('#asesor').val();
  $.ajax({
    url: SiteConfig.urlRankingPlan,
    type: "POST",
    data: {
      fechaInicio: fechas.fechaInicio,
      fechaFin: fechas.fechaFin,
      id_agente: id_agente
    },
    dataType: "json",
    success: function (data) {

      const ventasPlan = data.ventasPlan || [];
      const labelsPlan = ventasPlan.map(item => item.nombre);
      const valoresPlan = ventasPlan.map(item => item.numPlan);
      const montoPlan = ventasPlan.map(item => item.valPlan);

      let html = "";
      let total = 0;
      let totalMonto = 0;
      ventasPlan.forEach(v => {
        html += `
          <tr>
            <td>${v.nombre}</td>
            <td>${v.numPlan}</td>
            <td>${formatCOP(parseInt(v.valPlan), campanaUser)}</td>
          </tr>
        `;
        total += parseInt(v.numPlan) || 0;
        totalMonto += parseInt(v.valPlan) || 0;
      });
      html += `
          <tr>
            <td><strong>Total</strong></td>
            <td><strong>${total}</strong></td>
            <td><strong>${formatCOP(parseInt(totalMonto), campanaUser)}</strong></td>
          </tr>
        `;

      $("#tabla-planes").html(html);

      if (!gfVentaPlan) {
        const detPlan = document.getElementById('graf-plan');

        gfVentaPlan = new Chart(detPlan, {
          type: 'pie',
          data: {
            labels: labelsPlan,
            datasets: [{
              label: 'Valor',
              data: valoresPlan,
              montos: montoPlan,
              borderWidth: 1
            }]
          },
          options: {
            plugins: {
              datalabels: {
                color: '#ffffff',
                font: {
                  weight: 'bold',
                  size: 14
                },
                formatter: function (value, context) {
                  let data = context.chart.data.datasets[0].data;
                  let total = data.reduce((a, b) => Number(a) + Number(b), 0);
                  let percentage = ((value / total) * 100).toFixed(1) + '%';
                  return value + '\n' + percentage;
                }
              },
              tooltip: {
                callbacks: {
                  label: function (context) {
                    let ventas = context.raw; // valor principal
                    let monto = context.dataset.montos[context.dataIndex];

                    let montoFormateado = new Intl.NumberFormat('es-CO', {
                      style: 'currency',
                      currency: 'COP',
                      minimumFractionDigits: 0
                    }).format(monto);

                    return [
                      'Ventas: ' + ventas,
                      'Monto: ' + montoFormateado
                    ];
                  }
                }
              }
            },
            scales: {
              x: {
                grid: {
                  display: false // Quita las líneas verticales
                }
              },
              y: {
                grid: {
                  display: false // Quita las líneas horizontales
                },
                border: {
                  display: false
                },
                ticks: {
                  stepSize: 1, // saltos de 1 en 1
                  precision: 0 // sin decimales
                }
              }
            }
          }
        });
      } else {
        gfVentaPlan.data.labels = labelsPlan;
        gfVentaPlan.data.datasets[0].data = valoresPlan;
        gfVentaPlan.data.datasets[0].montos = montoPlan;
        gfVentaPlan.update();
      }
    }
  });
};

function cargarDetalle() {
  const fechas = obtenerFechas();
  const id_agente = $('#asesor').val();
  $.ajax({
    url: SiteConfig.urlRankingDetalle,
    type: "POST",
    data: {
      fechaInicio: fechas.fechaInicio,
      fechaFin: fechas.fechaFin,
      id_agente: id_agente
    },
    dataType: "json",
    success: function (data) {

      const ventasTipo = data.ventasTipo || [];
      const labelsTipo = ventasTipo.map(item => item.tipo_venta);
      const valoresTipo = ventasTipo.map(item => item.numTipo);

      let html = "";
      let total = 0;
      ventasTipo.forEach(v => {
        html += `
          <tr>
            <td>${v.tipo_venta}</td>
            <td>${v.numTipo}</td>
          </tr>
        `;
        total += parseInt(v.numTipo) || 0;
      });
      html += `
          <tr>
            <td><strong>Total</strong></td>
            <td><strong>${total}</strong></td>
          </tr>
        `;

      $("#tabla-detalle").html(html);

      if (!gfVentaDetalle) {
        const detVenta = document.getElementById('graf-ventas');

        gfVentaDetalle = new Chart(detVenta, {
          type: 'pie',
          data: {
            labels: labelsTipo,
            datasets: [{
              label: '# de valor',
              data: valoresTipo,
              borderWidth: 1
            }]
          },
          options: {
            plugins: {
              datalabels: {
                color: '#ffffff',
                font: {
                  weight: 'bold',
                  size: 14
                },
                formatter: function (value, context) {
                  let data = context.chart.data.datasets[0].data;
                  let total = data.reduce((a, b) => Number(a) + Number(b), 0);
                  let percentage = ((value / total) * 100).toFixed(1) + '%';
                  return value + '\n' + percentage;
                }
              }
            },
            scales: {
              x: {
                grid: {
                  display: false // Quita las líneas verticales
                }
              },
              y: {
                grid: {
                  display: false // Quita las líneas horizontales
                },
                // Opcional: si quieres quitar también la línea del eje pero dejar los números
                border: {
                  display: false
                },
                ticks: {
                  stepSize: 1, // 🔥 saltos de 1 en 1
                  precision: 0 // 🔥 sin decimales
                }
              }
            }
          }
        });
      } else {
        gfVentaDetalle.data.labels = labelsTipo;
        gfVentaDetalle.data.datasets[0].data = valoresTipo;
        gfVentaDetalle.update();
      }
    }
  });
};

function cargarOrigen() {
  const fechas = obtenerFechas();
  const id_agente = $('#asesor').val();
  $.ajax({
    url: SiteConfig.urlRankingOrigen,
    type: "POST",
    data: {
      fechaInicio: fechas.fechaInicio,
      fechaFin: fechas.fechaFin,
      id_agente: id_agente
    },
    dataType: "json",
    success: function (data) {

      let totalMonto = 0;
      const ventasOrigen = data.ventasOrigen || [];
      const labelsVentas = ventasOrigen.map(item => item.referido);
      const valoresVentas = ventasOrigen.map(item => item.numOrigen);

      let html = "";
      let total = 0;
      ventasOrigen.forEach(v => {
        html += `
          <tr>
            <td>${v.referido}</td>
            <td>${v.numOrigen}</td>
          </tr>
        `;
        total += parseInt(v.numOrigen) || 0;
      });
      html += `
          <tr>
            <td><strong>Total</strong></td>
            <td><strong>${total}</strong></td>
          </tr>
        `;

      $("#tabla-origen").html(html);

      if (!gfVentaOrigen) {
        const detOrigen = document.getElementById('graf-origen');

        gfVentaOrigen = new Chart(detOrigen, {
          type: 'doughnut',
          data: {
            labels: labelsVentas,
            datasets: [{
              label: '# de valor',
              data: valoresVentas,
              borderWidth: 1
            }]
          },
          options: {
            plugins: {
              datalabels: {
                color: '#ffffff',
                font: {
                  weight: 'bold',
                  size: 14
                },
                formatter: function (value, context) {
                  let data = context.chart.data.datasets[0].data;
                  let total = data.reduce((a, b) => Number(a) + Number(b), 0);
                  let percentage = ((value / total) * 100).toFixed(1) + '%';
                  return value + '\n' + percentage;
                }
              }
            },
            scales: {
              x: {
                grid: {
                  display: false
                }
              },
              y: {
                grid: {
                  display: false
                },
                border: {
                  display: false
                },
                ticks: {
                  stepSize: 1, // 🔥 saltos de 1 en 1
                  precision: 0
                }
              }
            }
          }
        });
      } else {
        gfVentaOrigen.data.labels = labelsVentas;
        gfVentaOrigen.data.datasets[0].data = valoresVentas;
        gfVentaOrigen.update();
      }
    }
  });
};

function cargarMes() {
  const fechas = obtenerFechas();

  $.ajax({
    url: SiteConfig.urlRankingAgentes,
    type: "POST",
    data: {
      fechaInicio: fechas.fechaInicio,
      fechaFin: fechas.fechaFin,
    },
    dataType: "json",
    success: function (data) {

      const ventasGrafica = data.ventasGrafica || [];
      const labelsGfMes = ventasGrafica.map(item => item.nombre);
      const valoresGfMes = ventasGrafica.map(item => item.numPlan);
      const montoGfMes = ventasGrafica.map(item => item.valPlan);

      let total = 0;
      ventasGrafica.forEach(v => {
        total += parseInt(v.numPlan) || 0;
      });
      document.getElementById('totalRanking').innerText = total;

      if (!gfVentaMes) {
        const ventMesAge = document.getElementById('graf-ageMes');
        const minL = 35;
        const maxL = 65;

        gfVentaMes = new Chart(ventMesAge, {
          type: 'bar',
          data: {
            labels: labelsGfMes,
            datasets: [{
              label: 'Total Ventas',
              data: valoresGfMes,
              montos: montoGfMes,
              backgroundColor: labelsGfMes.map((_, i) => {
                const ratio = i / (labelsGfMes.length - 1);
                const lightness = minL + (maxL - minL) * ratio;
                return `hsl(220, 75%, ${lightness}%)`;
              }),
              borderWidth: 1
            }]
          },
          options: {
            indexAxis: 'y',
            responsive: true,
            plugins: {
              datalabels: {
                font: {
                  weight: 'bold',
                  size: 14
                },
                color: '#ffffff'
              },
              tooltip: {
                callbacks: {
                  label: function (context) {
                    let ventas = context.raw; // valor principal
                    let monto = context.dataset.montos[context.dataIndex];

                    let montoFormateado = new Intl.NumberFormat('es-CO', {
                      style: 'currency',
                      currency: 'COP',
                      minimumFractionDigits: 0
                    }).format(monto);

                    return [
                      'Ventas: ' + ventas,
                      'Monto: ' + montoFormateado
                    ];
                  }
                }
              }
            },
            scales: {
              x: {
                grid: {
                  display: false
                }
              },
              y: {
                grid: {
                  display: true
                },
                border: {
                  display: false
                },
                beginAtZero: true,
                ticks: {
                  stepSize: 1,
                  precision: 0
                }
              }
            }
          }
        });
      } else {
        gfVentaMes.data.labels = labelsGfMes;
        gfVentaMes.data.datasets[0].data = valoresGfMes;
        gfVentaMes.data.datasets[0].montos = montoGfMes;
        gfVentaMes.data.datasets[0].backgroundColor = labelsGfMes.map((_, i) => {
          const minL = 35;
          const maxL = 65;

          const ratio = labelsGfMes.length > 1 ? i / (labelsGfMes.length - 1) : 0;
          const lightness = minL + (maxL - minL) * ratio;

          return `hsl(220, 75%, ${lightness}%)`;
        });
        gfVentaMes.update();
      }
    }
  });
};

function cargarEntrega() {
  const fechas = obtenerFechas();
  const id_agente = $('#asesor').val();
  $.ajax({
    url: SiteConfig.urlRankingEntrega,
    type: "POST",
    data: {
      fechaInicio: fechas.fechaInicio,
      fechaFin: fechas.fechaFin,
      id_agente: id_agente
    },
    dataType: "json",
    success: function (data) {

      const ventasTipo = data.ventasEntrega || [];
      const labelsTipo = ventasTipo.map(item => item.tipo_entrega === "" ? "Digitada" : item.tipo_entrega);
      const valoresTipo = ventasTipo.map(item => item.numEntrega);

      if (!gfVentaEntrega) {
        const detEntrega = document.getElementById('graf-entrega');

        gfVentaEntrega = new Chart(detEntrega, {
          type: 'doughnut',
          data: {
            labels: labelsTipo,
            datasets: [{
              label: '# de valor',
              data: valoresTipo,
              borderWidth: 1
            }]
          },
          options: {
            plugins: {
              datalabels: {
                color: '#ffffff',
                font: {
                  weight: 'bold',
                  size: 12
                },
                formatter: function (value, context) {
                  let data = context.chart.data.datasets[0].data;
                  let total = data.reduce((a, b) => Number(a) + Number(b), 0);
                  let percentage = ((value / total) * 100).toFixed(1) + '%';
                  return value + '\n' + percentage;
                }
              }
            },
            scales: {
              x: {
                grid: {
                  display: false // Quita las líneas verticales
                }
              },
              y: {
                grid: {
                  display: false // Quita las líneas horizontales
                },
                // Opcional: si quieres quitar también la línea del eje pero dejar los números
                border: {
                  display: false
                },
                ticks: {
                  stepSize: 1, // 🔥 saltos de 1 en 1
                  precision: 0 // 🔥 sin decimales
                }
              }
            }
          }
        });
      } else {
        gfVentaEntrega.data.labels = labelsTipo;
        gfVentaEntrega.data.datasets[0].data = valoresTipo;
        gfVentaEntrega.update();
      }
    }
  });
};

function cargarEstado() {
  const fechas = obtenerFechas();
  const id_agente = $('#asesor').val();
  $.ajax({
    url: SiteConfig.urlRankingEstado,
    type: "POST",
    data: {
      fechaInicio: fechas.fechaInicio,
      fechaFin: fechas.fechaFin,
      id_agente: id_agente
    },
    dataType: "json",
    success: function (data) {

      const ventasTipo = data.ventasEstado || [];
      const labelsTipo = ventasTipo.map(item => item.estado_orden === "" ? "Digitada" : item.estado_orden);
      const valoresTipo = ventasTipo.map(item => item.numEstado);

      if (!gfVentaEstado) {
        const detEstado = document.getElementById('graf-estado');

        gfVentaEstado = new Chart(detEstado, {
          type: 'pie',
          data: {
            labels: labelsTipo,
            datasets: [{
              label: '# de valor',
              data: valoresTipo,
              borderWidth: 1
            }]
          },
          options: {
            plugins: {
              datalabels: {
                color: '#ffffff',
                font: {
                  weight: 'bold',
                  size: 12
                },
                formatter: function (value, context) {
                  let data = context.chart.data.datasets[0].data;
                  let total = data.reduce((a, b) => Number(a) + Number(b), 0);
                  let percentage = ((value / total) * 100).toFixed(1) + '%';
                  return value + '\n' + percentage;
                }
              }
            },
            scales: {
              x: {
                grid: {
                  display: false // Quita las líneas verticales
                }
              },
              y: {
                grid: {
                  display: false // Quita las líneas horizontales
                },
                // Opcional: si quieres quitar también la línea del eje pero dejar los números
                border: {
                  display: false
                },
                ticks: {
                  stepSize: 1, // 🔥 saltos de 1 en 1
                  precision: 0 // 🔥 sin decimales
                }
              }
            }
          }
        });
      } else {
        gfVentaEstado.data.labels = labelsTipo;
        gfVentaEstado.data.datasets[0].data = valoresTipo;
        gfVentaEstado.update();
      }
    }
  });
};

function cargarMotivo() {
  const fechas = obtenerFechas();
  const id_agente = $('#asesor').val();
  $.ajax({
    url: SiteConfig.urlRankingMotivo,
    type: "POST",
    data: {
      fechaInicio: fechas.fechaInicio,
      fechaFin: fechas.fechaFin,
      id_agente: id_agente
    },
    dataType: "json",
    success: function (data) {

      const ventasTipo = data.ventasMotivo || [];
      const labelsTipo = ventasTipo.map(item => item.motivo === "" ? "Sin rechazo" : item.motivo);
      const valoresTipo = ventasTipo.map(item => item.motivo === "" ? 0 : item.numMotivo);

      if (!gfVentaMotivo) {
        const detMotivo = document.getElementById('graf-motivo');

        gfVentaMotivo = new Chart(detMotivo, {
          type: 'pie',
          data: {
            labels: labelsTipo,
            datasets: [{
              label: '# de valor',
              data: valoresTipo,
              borderWidth: 1
            }]
          },
          options: {
            plugins: {
              datalabels: {
                color: '#ffffff',
                font: {
                  weight: 'bold',
                  size: 14
                },
                formatter: function (value, context) {
                  let data = context.chart.data.datasets[0].data;
                  let total = data.reduce((a, b) => Number(a) + Number(b), 0);
                  let percentage = ((value / total) * 100).toFixed(1) + '%';
                  return value + '\n' + percentage;
                }
              }
            },
            scales: {
              x: {
                grid: {
                  display: false // Quita las líneas verticales
                }
              },
              y: {
                grid: {
                  display: false // Quita las líneas horizontales
                },
                // Opcional: si quieres quitar también la línea del eje pero dejar los números
                border: {
                  display: false
                },
                ticks: {
                  stepSize: 1, // 🔥 saltos de 1 en 1
                  precision: 0 // 🔥 sin decimales
                }
              }
            }
          }
        });
      } else {
        gfVentaMotivo.data.labels = labelsTipo;
        gfVentaMotivo.data.datasets[0].data = valoresTipo;
        gfVentaMotivo.update();
      }
    }
  });
};

function cargarGenero() {
  const fechas = obtenerFechas();
  const id_agente = $('#asesor').val();
  $.ajax({
    url: SiteConfig.urlRankingGenero,
    type: "POST",
    data: {
      fechaInicio: fechas.fechaInicio,
      fechaFin: fechas.fechaFin,
      id_agente: id_agente
    },
    dataType: "json",
    success: function (data) {

      const ventasTipo = data.ventasGenero || [];
      const labelsTipo = ventasTipo.map(item => item.sexo === "" ? "Sin dato" : item.sexo);
      const valoresTipo = ventasTipo.map(item => item.numSexo);

      if (!gfVentaGenero) {
        const detGenero = document.getElementById('graf-genero');

        gfVentaGenero = new Chart(detGenero, {
          type: 'pie',
          data: {
            labels: labelsTipo,
            datasets: [{
              label: '# de valor',
              data: valoresTipo,
              borderWidth: 1
            }]
          },
          options: {
            plugins: {
              datalabels: {
                color: '#ffffff',
                font: {
                  weight: 'bold',
                  size: 12
                },
                formatter: function (value, context) {
                  let data = context.chart.data.datasets[0].data;
                  let total = data.reduce((a, b) => Number(a) + Number(b), 0);
                  let percentage = ((value / total) * 100).toFixed(1) + '%';
                  return value + '\n' + percentage;
                }
              }
            },
            scales: {
              x: {
                grid: {
                  display: false // Quita las líneas verticales
                }
              },
              y: {
                grid: {
                  display: false // Quita las líneas horizontales
                },
                border: {
                  display: false
                },
                ticks: {
                  stepSize: 1, // 🔥 saltos de 1 en 1
                  precision: 0 // 🔥 sin decimales
                }
              }
            }
          }
        });
      } else {
        gfVentaGenero.data.labels = labelsTipo;
        gfVentaGenero.data.datasets[0].data = valoresTipo;
        gfVentaGenero.update();
      }
    }
  });
};

function cargarProducto() {
  const fechas = obtenerFechas();
  const id_agente = $('#asesor').val();
  const categoria = $('#productos').val() || '';
  $.ajax({
    url: SiteConfig.urlRankingProducto,
    type: "POST",
    data: {
      fechaInicio: fechas.fechaInicio,
      fechaFin: fechas.fechaFin,
      id_agente: id_agente,
      categoria: categoria
    },
    dataType: "json",
    success: function (data) {

      const ventasProducto = data.ventasProducto || [];
      const labelsProducto = ventasProducto.map(item => item.etiqueta === "" ? "Sin dato" : item.etiqueta);
      const valoresProducto = ventasProducto.map(item => item.total);
      const maxProducto = Math.max(1, ...valoresProducto.map(Number));

      if (!gfVentaProducto) {
        const detProducto = document.getElementById('graf-producto');

        gfVentaProducto = new Chart(detProducto, {
          type: 'bar',
          data: {
            labels: labelsProducto,
            datasets: [{
              label: '# de ventas',
              data: valoresProducto,
              borderWidth: 1
            }]
          },
          options: {
            indexAxis: 'y',
            plugins: {
              legend: {
                display: false
              },
              datalabels: {
                color: '#000000',
                anchor: 'end',
                align: 'right',
                font: {
                  weight: 'bold',
                  size: 11
                },
                formatter: function (value, context) {
                  let data = context.chart.data.datasets[0].data;
                  let total = data.reduce((a, b) => Number(a) + Number(b), 0);
                  let percentage = total ? ((value / total) * 100).toFixed(1) : 0;
                  return value + ' (' + percentage + '%)';
                }
              }
            },
            scales: {
              x: {
                suggestedMax: maxProducto * 1.35,
                grid: {
                  display: false
                },
                ticks: {
                  stepSize: 1,
                  precision: 0
                }
              },
              y: {
                grid: {
                  display: false
                }
              }
            }
          }
        });
      } else {
        gfVentaProducto.data.labels = labelsProducto;
        gfVentaProducto.data.datasets[0].data = valoresProducto;
        gfVentaProducto.options.scales.x.suggestedMax = maxProducto * 1.35;
        gfVentaProducto.update();
      }
    }
  });
};

$('#productos').on('change', function () {
  cargarProducto();
});

function cargarGeografia() {
  const fechas = obtenerFechas();
  const id_agente = $('#asesor').val();
  const tipo = $('#geografia').val();
  $.ajax({
    url: SiteConfig.urlRankingGeografia,
    type: "POST",
    data: {
      fechaInicio: fechas.fechaInicio,
      fechaFin: fechas.fechaFin,
      id_agente: id_agente,
      tipo: tipo
    },
    dataType: "json",
    success: function (data) {

      const ventasGeografia = data.ventasGeografia || [];
      const labelsGeografia = ventasGeografia.map(item => item.etiqueta === "" ? "Sin dato" : item.etiqueta);
      const valoresGeografia = ventasGeografia.map(item => item.total);
      const maxGeografia = Math.max(1, ...valoresGeografia.map(Number));

      if (!gfVentaGeografia) {
        const detGeografia = document.getElementById('graf-geografia');

        gfVentaGeografia = new Chart(detGeografia, {
          type: 'bar',
          data: {
            labels: labelsGeografia,
            datasets: [{
              label: '# de ventas',
              data: valoresGeografia,
              borderWidth: 1
            }]
          },
          options: {
            indexAxis: 'y',
            plugins: {
              legend: {
                display: false
              },
              datalabels: {
                color: '#000000',
                anchor: 'end',
                align: 'right',
                font: {
                  weight: 'bold',
                  size: 11
                }
              }
            },
            scales: {
              x: {
                suggestedMax: maxGeografia * 1.15,
                grid: {
                  display: false
                },
                ticks: {
                  stepSize: 1,
                  precision: 0
                }
              },
              y: {
                grid: {
                  display: false
                }
              }
            }
          }
        });
      } else {
        gfVentaGeografia.data.labels = labelsGeografia;
        gfVentaGeografia.data.datasets[0].data = valoresGeografia;
        gfVentaGeografia.options.scales.x.suggestedMax = maxGeografia * 1.15;
        gfVentaGeografia.update();
      }
    }
  });
};

$('#geografia').on('change', function () {
  cargarGeografia();
});

function cargarKpiLeads() {
  if ([5, 6, 7].includes(Number(rolUser))) return;

  const fechas = obtenerFechas();

  $.ajax({
    url: SiteConfig.urlKpiLeads,
    type: "POST",
    data: {
      fechaInicio: fechas.fechaInicio,
      fechaFin: fechas.fechaFin
    },
    dataType: "json",
    success: function (data) {
      const leads = data.leads || [];
      const ventasLeads = data.ventasLeads || [];

      let totalLeads = 0;
      leads.forEach(v => {
        totalLeads += parseInt(v.leads) || 0;
      });

      let totalVentaLeads = 0;
      ventasLeads.forEach(l => {
        totalVentaLeads += parseFloat(l.numleads || 0);
      });

      const efectividadLeads = totalLeads > 0 ? (totalVentaLeads / totalLeads) * 100 : 0;

      document.getElementById('totalLeads').innerText = totalLeads;
      document.getElementById('ventasPorLeads').innerText = totalVentaLeads;
      document.getElementById('efectividadLeads').innerText = efectividadLeads.toFixed(2);
    }
  });
};

function porcentajeMeta() {
  const fechas = obtenerFechas();

  $.ajax({
    url: SiteConfig.urlPorcentajeVenta,
    type: "POST",
    data: {
      fechaFin: fechas.fechaFin
    },
    dataType: "json",
    success: function (data) {

      const ventas = data.porcentaje || [];
      let html = "";

      ventas.forEach(v => {

        const faltante = Math.max(0, v.meta_mensual - v.numVentas);

        html += `
          <div class="progress-group mb-3">

            <div class="d-flex justify-content-between">
              <span>${v.usuario}</span>
              <span>${Math.round(v.porcentaje)}%</span>
            </div>

            <div class="progress progress-sm mt-1">
              <div class="progress-bar"
                  style="width:${Math.min(v.porcentaje, 100)}%">
              </div>
            </div>

            <small class="text-muted">
              ${v.numVentas} de ${Math.round(v.meta_mensual)} ventas
              ${faltante > 0 ? `• faltan ${faltante}` : '• meta cumplida'}
            </small>

          </div>
        `;
      });

      $("#tabAgentePorcen").html(html);

    }
  });
};

function graficoVentaDia() {
  const fechas = obtenerFechas();
  const id_agente = $('#asesor').val();

  $.ajax({
    url: SiteConfig.urlVentasPorDia,
    type: "POST",
    data: {
      fechaInicio: fechas.fechaInicio,
      fechaFin: fechas.fechaFin,
      id_agente: id_agente
    },
    dataType: "json",
    success: function (data) {
      const ventas = data.ventasPorDia || [];
      const labels = ventas.map(item => item.fecha);
      const valores = ventas.map(item => item.numVentas);

      const ctxCP = document.getElementById('graf-ventasDia').getContext('2d');

      const dato = {
        labels: labels,
        datasets: [{
          label: 'Ventas',
          data: valores
        }]
      };


      if (gfVentaPorDia) {
        gfVentaPorDia.destroy();
      }

      gfVentaPorDia = new Chart(ctxCP, {
        type: 'line',
        data: dato,
        options: {
          responsive: true,
          plugins: {
            title: {
              display: true,
              text: 'Métricas '
            },
            datalabels: {
              anchor: 'end',
              align: 'top'
            }
          },
          scales: {
            y: {
              display: true,
              title: {
                display: true,
                text: 'Value'
              },
              suggestedMin: -1,
              suggestedMax: 10
            }
          }
        },
        // plugins: [ChartDataLabels]
      });
    }
  });
};

// cada 10 segundos
setInterval(cargarVentas, 10000);
setInterval(cargarPlanes, 10000);
setInterval(cargarDetalle, 10000);
setInterval(cargarOrigen, 10000);
setInterval(cargarMes, 10000);
setInterval(cargarEntrega, 10000);
setInterval(cargarEstado, 10000);
setInterval(cargarMotivo, 10000);
setInterval(porcentajeMeta, 10000);
setInterval(graficoVentaDia, 10000);
setInterval(cargarKpiLeads, 10000);

// primera carga
cargarVentas();
cargarPlanes();
cargarDetalle();
cargarOrigen();
cargarMes();
cargarEntrega();
cargarEstado();
cargarMotivo();
cargarGenero();
cargarGeografia();
cargarProducto();
porcentajeMeta();
graficoVentaDia();
cargarKpiLeads();

function obtenerFechas() {
  let fechaInicio, fechaFin;

  const hoy = new Date();
  const primerDia = new Date(hoy.getFullYear(), hoy.getMonth(), 1);
  fechaInicio = primerDia.toISOString().split('T')[0];
  fechaFin = hoy.toISOString().split('T')[0];

  if (rolUser == 1 || rolUser == 2 || rolUser == 6 || rolUser == 7 || rolUser == 8) {
    const ini = $('#fecha_inicio').val();
    const fin = $('#fecha_fin').val();

    if (ini && fin) {
      fechaInicio = ini;
      fechaFin = fin;
    }
    $('#fecha_inicio').val(fechaInicio);
    $('#fecha_fin').val(fechaFin);
  }
  return { fechaInicio, fechaFin };
}

$('#btnFiltrar').on('click', function () {
  const ini = $('#fecha_inicio').val();
  const fin = $('#fecha_fin').val();

  if (ini && fin) {
    cargarVentas();
    cargarPlanes();
    cargarDetalle();
    cargarOrigen();
    cargarEstado();
    cargarMotivo();
    cargarGenero();
    cargarGeografia();
    cargarProducto();
    cargarMes();
    cargarKpiLeads();
  } else {
    alert("Por favor selecciona ambas fechas.");
  }
});

// 1. Inicializamos Fireworks en el contenedor
const container = document.getElementById('fireworks-container');
const fireworks = new Fireworks.default(container, {
  autoresize: true,
  opacity: 0.5,
  acceleration: 1.05,
  friction: 0.97,
  gravity: 1.5,
  particles: 50,
  traceLength: 3,
  traceSpeed: 10,
  explosion: 5,
  intensity: 80, // Controla cuántos cohetes salen
  flickering: 50,
  lineSpeed: 1,
  hue: { min: 0, max: 360 },
  delay: { min: 30, max: 60 },
  rocketsPoint: { min: 50, max: 50 }
});

// 2. Función para lanzar la celebración
function celebrarVenta() {
  fireworks.start();

  setTimeout(() => {
    fireworks.stop();
  }, 10000);
}