let gfVentasDia;
let gfVentaPlan;
let gfCP;
let gfLineVentas;
let gfConversion;
let gfVentaGenero;
let gfVentaGeneroDeta;
let gfVentaEdad;
let gfVentaEdadDeta;
let gfVentaPlataforma;
let gfVentaPlataformaDeta;

Chart.register(ChartDataLabels);

const fechas = obtenerFechas();
$('#fecha_inicio').val(fechas.fechaInicio);
$('#fecha_fin').val(fechas.fechaFin);

const formatter = new Intl.NumberFormat('es-CO', {
    style: 'currency',
    currency: 'COP',
    minimumFractionDigits: 0
});

const opciones = new Intl.NumberFormat('es-CO', {
    style: 'decimal',
    minimumFractionDigits: 0,
    maximumFractionDigits: 2,
});

function formatCompacto(valor) {
    valor = Number(valor) || 0;
    if (valor >= 1000000) return (valor / 1000000).toFixed(1) + 'M';
    if (valor >= 1000) return (valor / 1000).toFixed(0) + 'K';
    return opciones.format(valor);
}

function pct(parte, total) {
    const t = Number(total) || 0;
    const p = Number(parte) || 0;
    return t > 0 ? ((p / t) * 100).toFixed(0) + '%' : '0%';
}

function badgeIntegrador(origen) {
    if (origen === 'Meta') return '<span class="badge bg-primary">Meta</span>';
    if (origen === 'Google') return '<span class="badge bg-success">Google</span>';
    return '<span class="badge bg-dark">Meta + Google</span>';
}

function getIntegrador() {
    const integrador = $('#inputAds').val() || 'Todos';
    const badge = $('#badgeOrigenActivo');

    if (integrador === 'Google') {
        $('#cardReach, #cardFrec').hide();
        $('.kpi-split, .col-split-origen').hide();
        badge.removeClass('bg-dark bg-primary').addClass('bg-success').text('Google Ads');
        $('.lbl-fuente-graf').removeClass('bg-secondary bg-primary').addClass('bg-success').text('Google Ads');
    } else if (integrador === 'Meta') {
        $('#cardReach, #cardFrec').show();
        $('.kpi-split, .col-split-origen').hide();
        badge.removeClass('bg-dark bg-success').addClass('bg-primary').text('Meta Ads');
        $('.lbl-fuente-graf').removeClass('bg-secondary bg-success').addClass('bg-primary').text('Meta Ads');
    } else {
        $('#cardReach, #cardFrec').show();
        $('.kpi-split, .col-split-origen').show();
        badge.removeClass('bg-primary bg-success').addClass('bg-dark').text('Todos (Meta y Google)');
        $('.lbl-fuente-graf').removeClass('bg-primary bg-success').addClass('bg-secondary').text('Meta + Google');
    }

    return integrador;
}

function cargarVentas() {
    const fechas = obtenerFechas();
    const id_punto = $('#puntoFiltro').val();
    const integrador = getIntegrador();

    $.ajax({
        url: SiteConfig.urlkpispend,
        type: "POST",
        data: {
            fechaInicio: fechas.fechaInicio,
            fechaFin: fechas.fechaFin,
            id_reporte: id_punto,
            integrador: integrador
        },
        dataType: "json",
        success: function (data) {
            const ventas = Array.isArray(data) ? data : [];

            let total = 0;
            let totalMetaSpend = 0;
            let totalGoogleSpend = 0;

            let totalleads = 0;
            let totalMetaLeads = 0;
            let totalGoogleLeads = 0;

            const labels = ventas.map(item => item.fecha);
            const valores = ventas.map(item => parseFloat(item.spend) || 0);
            const metaValores = ventas.map(item => parseFloat(item.meta_spend) || 0);
            const googleValores = ventas.map(item => parseFloat(item.google_spend) || 0);
            const leads = ventas.map(item => parseFloat(item.leads) || 0);
            const metaLeadsArr = ventas.map(item => parseFloat(item.meta_leads) || 0);
            const googleLeadsArr = ventas.map(item => parseFloat(item.google_leads) || 0);

            ventas.forEach(v => {
                total += parseFloat(v.spend) || 0;
                totalMetaSpend += parseFloat(v.meta_spend) || 0;
                totalGoogleSpend += parseFloat(v.google_spend) || 0;

                totalleads += parseFloat(v.leads) || 0;
                totalMetaLeads += parseFloat(v.meta_leads) || 0;
                totalGoogleLeads += parseFloat(v.google_leads) || 0;
            });

            const kpiCPL = totalleads > 0 ? (total / totalleads) : 0;
            const metaCPL = totalMetaLeads > 0 ? (totalMetaSpend / totalMetaLeads) : 0;
            const googleCPL = totalGoogleLeads > 0 ? (totalGoogleSpend / totalGoogleLeads) : 0;

            document.getElementById('kpiCPL').innerText = formatCOP(kpiCPL);
            document.getElementById('kpiEfectivo').innerText = formatCOP(total);
            document.getElementById('kpiLeads').innerText = opciones.format(totalleads);
            document.getElementById('totalVenta').innerText = formatearFechas(fechas.fechaInicio) + ' hasta ' + formatearFechas(fechas.fechaFin);

            if (integrador === 'Todos') {
                $('#splitEfectivo').html(`<span class="text-primary fw-semibold">M:</span> ${formatCompacto(totalMetaSpend)} (${pct(totalMetaSpend, total)}) | <span class="text-success fw-semibold">G:</span> ${formatCompacto(totalGoogleSpend)} (${pct(totalGoogleSpend, total)})`);
                $('#splitLeads').html(`<span class="text-primary fw-semibold">M:</span> ${opciones.format(totalMetaLeads)} (${pct(totalMetaLeads, totalleads)}) | <span class="text-success fw-semibold">G:</span> ${opciones.format(totalGoogleLeads)} (${pct(totalGoogleLeads, totalleads)})`);
                $('#splitCPL').html(`<span class="text-primary fw-semibold">M:</span> ${formatCompacto(metaCPL)} | <span class="text-success fw-semibold">G:</span> ${formatCompacto(googleCPL)}`);
            }

            const ctx = document.getElementById('graf-ventas').getContext('2d');
            if (gfVentasDia) {
                gfVentasDia.destroy();
            }

            let datasetsGasto = [];
            if (integrador === 'Todos') {
                datasetsGasto = [
                    {
                        label: 'Meta Ads',
                        leads: metaLeadsArr,
                        data: metaValores,
                        backgroundColor: '#1877F2',
                        borderWidth: 1,
                        datalabels: {
                            display: function (context) {
                                return context.dataset.data[context.dataIndex] > 0;
                            },
                            color: '#ffffff',
                            anchor: 'center',
                            align: 'center',
                            font: { size: 10, weight: 'bold' },
                            formatter: function (value) {
                                return formatearNumero(value);
                            }
                        }
                    },
                    {
                        label: 'Google Ads',
                        leads: googleLeadsArr,
                        data: googleValores,
                        backgroundColor: '#34A853',
                        borderWidth: 1,
                        datalabels: {
                            display: true,
                            color: '#222222',
                            anchor: 'end',
                            align: 'top',
                            font: { size: 11, weight: 'bold' },
                            formatter: function (value, context) {
                                const m = metaValores[context.dataIndex] || 0;
                                const g = value || 0;
                                return formatearNumero(m + g);
                            }
                        }
                    }
                ];
            } else {
                const colorBar = integrador === 'Google' ? '#34A853' : '#1877F2';
                datasetsGasto = [
                    {
                        label: integrador === 'Google' ? 'Google Ads' : 'Meta Ads',
                        leads: leads,
                        data: valores,
                        backgroundColor: colorBar,
                        borderWidth: 1,
                        datalabels: {
                            anchor: 'end',
                            align: 'top',
                            formatter: function (value) {
                                return formatearNumero(value);
                            }
                        }
                    }
                ];
            }

            gfVentasDia = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: datasetsGasto
                },
                options: {
                    responsive: true,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    let lead = context.dataset.leads[context.dataIndex] || 0;
                                    let montoFormateado = formatter.format(context.raw || 0);
                                    return `${context.dataset.label}: ${montoFormateado} (${opciones.format(lead)} leads)`;
                                },
                                footer: function (items) {
                                    if (items.length > 1) {
                                        const suma = items.reduce((acc, i) => acc + (Number(i.raw) || 0), 0);
                                        return 'Total combinado: ' + formatter.format(suma);
                                    }
                                    return '';
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            stacked: integrador === 'Todos',
                            grid: { display: false }
                        },
                        y: {
                            stacked: integrador === 'Todos',
                            grid: { display: true },
                            border: { display: false },
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                callback: function (value) {
                                    return formatter.format(value);
                                }
                            }
                        }
                    }
                }
            });
        }
    });
}

function cargarMetodos() {
    const fechas = obtenerFechas();
    const id_punto = $('#puntoFiltro').val();
    const integrador = getIntegrador();

    $.ajax({
        url: SiteConfig.urlLinea,
        type: "POST",
        data: {
            fechaInicio: fechas.fechaInicio,
            fechaFin: fechas.fechaFin,
            id_reporte: id_punto,
            integrador: integrador
        },
        dataType: "json",
        success: function (data) {
            let totalImpresion = 0;
            let totalMetaImpr = 0;
            let totalGoogleImpr = 0;

            let totalReach = 0;
            let totalClicsEnlace = 0;
            let totalMetaClicks = 0;
            let totalGoogleClicks = 0;

            const ventasMedio = Array.isArray(data) ? data : [];
            const labels = ventasMedio.map(item => item.fecha);
            const impressions = ventasMedio.map(item => parseFloat(item.impressions) || 0);
            const frequency = ventasMedio.map(item => parseFloat(item.frequency) || 0);
            const leads = ventasMedio.map(item => parseFloat(item.leads) || 0);
            const metaLeads = ventasMedio.map(item => parseFloat(item.meta_leads) || 0);
            const googleLeads = ventasMedio.map(item => parseFloat(item.google_leads) || 0);
            const reach = ventasMedio.map(item => parseFloat(item.reach) || 0);

            ventasMedio.forEach(l => {
                totalImpresion += parseFloat(l.impressions || 0);
                totalMetaImpr += parseFloat(l.meta_impr || 0);
                totalGoogleImpr += parseFloat(l.google_impr || 0);

                totalReach += parseFloat(l.reach || 0);
                totalClicsEnlace += parseFloat(l.clics_enlace || 0);
                totalMetaClicks += parseFloat(l.meta_clicks || 0);
                totalGoogleClicks += parseFloat(l.google_clicks || 0);
            });

            const totalFrecuencia = totalReach > 0 ? (totalImpresion / totalReach) : 0;

            document.getElementById('kpiImpr').innerText = opciones.format(totalImpresion);
            if (document.getElementById('kpiFrec')) {
                document.getElementById('kpiFrec').innerText = totalFrecuencia.toFixed(2);
            }
            if (document.getElementById('kpiReach')) {
                document.getElementById('kpiReach').innerText = opciones.format(totalReach);
            }
            document.getElementById('kpiClics').innerText = opciones.format(totalClicsEnlace);

            if (integrador === 'Todos') {
                $('#splitClics').html(`<span class="text-primary fw-semibold">M:</span> ${formatCompacto(totalMetaClicks)} (${pct(totalMetaClicks, totalClicsEnlace)}) | <span class="text-success fw-semibold">G:</span> ${formatCompacto(totalGoogleClicks)} (${pct(totalGoogleClicks, totalClicsEnlace)})`);
                $('#splitImpr').html(`<span class="text-primary fw-semibold">M:</span> ${formatCompacto(totalMetaImpr)} (${pct(totalMetaImpr, totalImpresion)}) | <span class="text-success fw-semibold">G:</span> ${formatCompacto(totalGoogleImpr)} (${pct(totalGoogleImpr, totalImpresion)})`);
            }

            const detPlan = document.getElementById('graf-metodos');
            if (gfVentaPlan) {
                gfVentaPlan.destroy();
            }

            if (!impressions || impressions.length === 0) {
                return;
            }

            const datasetsLinea = [
                {
                    label: 'Impressions',
                    data: impressions,
                    yAxisID: 'y',
                    hidden: true,
                    backgroundColor: '#8ec6eb',
                    borderColor: '#8ec6eb',
                    datalabels: { color: '#36a2eb', offset: 5 }
                },
                {
                    label: 'Frequency (Meta)',
                    data: frequency,
                    yAxisID: 'y1',
                    hidden: true,
                    backgroundColor: '#f5a6b8',
                    borderColor: '#f5a6b8',
                    datalabels: { color: '#ff6384', offset: 10 }
                },
                {
                    label: 'Reach (Meta)',
                    data: reach,
                    yAxisID: 'y',
                    hidden: true,
                    backgroundColor: '#f4c48d',
                    borderColor: '#f4c48d',
                    datalabels: { color: '#ff9f40', offset: 5 }
                }
            ];

            if (integrador === 'Todos') {
                datasetsLinea.push(
                    {
                        label: 'Leads Meta',
                        data: metaLeads,
                        yAxisID: 'y1',
                        backgroundColor: '#1877F2',
                        borderColor: '#1877F2',
                        datalabels: { color: '#1877F2', offset: 12 }
                    },
                    {
                        label: 'Leads Google',
                        data: googleLeads,
                        yAxisID: 'y1',
                        backgroundColor: '#34A853',
                        borderColor: '#34A853',
                        datalabels: { color: '#1e7e34', offset: 18 }
                    }
                );
            } else {
                const colorLead = integrador === 'Google' ? '#34A853' : '#1877F2';
                datasetsLinea.push({
                    label: `Leads (${integrador})`,
                    data: leads,
                    yAxisID: 'y1',
                    backgroundColor: colorLead,
                    borderColor: colorLead,
                    datalabels: { color: colorLead, offset: 15 }
                });
            }

            gfVentaPlan = new Chart(detPlan, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: datasetsLinea
                },
                options: {
                    layout: { padding: 14 },
                    responsive: true,
                    interaction: { mode: 'index', intersect: false },
                    stacked: false,
                    plugins: {
                        title: { display: false },
                        datalabels: {
                            anchor: 'end',
                            align: 'top',
                            color: '#555',
                            formatter: function (value) {
                                return formatearNumeroACLF(value);
                            }
                        }
                    },
                    scales: {
                        y: { type: 'linear', display: true, position: 'left' },
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            grid: { drawOnChartArea: true }
                        }
                    }
                }
            });
        }
    });
}

function cargarConversion() {
    const fechas = obtenerFechas();
    const id_punto = $('#puntoFiltro').val();
    const integrador = getIntegrador();

    $.ajax({
        url: SiteConfig.urlConversion,
        type: "POST",
        data: {
            fechaInicio: fechas.fechaInicio,
            fechaFin: fechas.fechaFin,
            id_reporte: id_punto,
            integrador: integrador
        },
        dataType: "json",
        success: function (data) {
            if (!data || !data.data) return;

            const total = data.data.total || [];
            const ventas = data.data.ventas || [];
            const ventasMedio = data.data.leads || [];

            // Eje X unificado con las fechas/periodos reales del backend (corrige filtro Mensual)
            const labelsUnificados = [...new Set([
                ...ventasMedio.map(i => i.fecha),
                ...ventas.map(i => i.fecha),
                ...total.map(i => i.fecha)
            ])].sort();

            const labels = ventasMedio.map(item => item.fecha);
            const cpl = ventasMedio.map(item => item.CPL);

            let totalSpend = 0;
            let totalConverIni = 0;
            let totalMetaLeads = 0;
            let totalGoogleLeads = 0;
            let totalVenta = 0;
            let totalVentaLeads = 0;
            let totalVMeta = 0;
            let totalVGoogle = 0;
            let totalVBase = 0;
            let totalVOtros = 0;

            ventasMedio.forEach(l => {
                totalSpend += parseFloat(l.spend || 0);
                totalConverIni += parseFloat(l.conversacion_mensajes_iniciados || 0);
                totalMetaLeads += parseFloat(l.meta_leads || 0);
                totalGoogleLeads += parseFloat(l.google_leads || 0);
            });

            ventas.forEach(l => {
                totalVentaLeads += parseFloat(l.numleads || 0);
            });

            total.forEach(l => {
                totalVenta += parseFloat(l.total || 0);
                totalVMeta += parseFloat(l.ventas_meta || 0);
                totalVGoogle += parseFloat(l.ventas_google || 0);
                totalVBase += parseFloat(l.ventas_base || 0);
                totalVOtros += parseFloat(l.ventas_otros || 0);
            });

            // Series de ventas por fuente (barras apiladas)
            const vMeta = labelsUnificados.map(f => Number(total.find(i => i.fecha === f)?.ventas_meta || 0));
            const vGoogle = labelsUnificados.map(f => Number(total.find(i => i.fecha === f)?.ventas_google || 0));
            const vBase = labelsUnificados.map(f => Number(total.find(i => i.fecha === f)?.ventas_base || 0));
            const vOtros = labelsUnificados.map(f => Number(total.find(i => i.fecha === f)?.ventas_otros || 0));
            const vTotal = labelsUnificados.map(f => Number(total.find(i => i.fecha === f)?.total || 0));
            const vLeads = labelsUnificados.map(f => Number(ventas.find(i => i.fecha === f)?.numleads || 0));

            // 4 líneas de % de conversión (cierre)
            const convGoogle = labels.map(f => {
                const l = ventasMedio.find(x => x.fecha === f);
                const t = total.find(x => x.fecha === f);
                const gLeads = parseFloat(l?.google_leads || 0);
                const gVentas = parseFloat(t?.ventas_google || 0);
                return gLeads > 0 ? ((gVentas / gLeads) * 100).toFixed(2) : 0;
            });

            const convMeta = labels.map(f => {
                const l = ventasMedio.find(x => x.fecha === f);
                const t = total.find(x => x.fecha === f);
                const mLeads = parseFloat(l?.meta_leads || 0);
                const mVentas = parseFloat(t?.ventas_meta || 0);
                return mLeads > 0 ? ((mVentas / mLeads) * 100).toFixed(2) : 0;
            });

            const convDigital = labels.map(f => {
                const l = ventasMedio.find(x => x.fecha === f);
                const v = ventas.find(x => x.fecha === f);
                const mensajes = parseFloat(l?.conversacion_mensajes_iniciados || 0);
                const numleads = parseFloat(v?.numleads || 0);
                return mensajes > 0 ? ((numleads / mensajes) * 100).toFixed(2) : 0;
            });

            const convAjustada = labels.map(f => {
                const l = ventasMedio.find(x => x.fecha === f);
                const t = total.find(x => x.fecha === f);
                const mensajes = parseFloat(l?.conversacion_mensajes_iniciados || 0);
                const totV = parseFloat(t?.total || 0);
                return mensajes > 0 ? ((totV / mensajes) * 100).toFixed(2) : 0;
            });

            const totalCPA = ventasMedio.map(l => {
                const numtotal = ventas.find(v => v.fecha === l.fecha);
                const num = parseInt(numtotal?.numleads || 0);
                const costo = parseFloat(l.spend || 0);
                return num > 0 ? (costo / num).toFixed(0) : 0;
            });

            const totalcpaAjust = ventasMedio.map(l => {
                const numtotal = total.find(v => v.fecha === l.fecha);
                const num = parseInt(numtotal?.total || 0);
                const costo = parseFloat(l.spend || 0);
                return num > 0 ? (costo / num).toFixed(0) : 0;
            });

            const cpaProm = totalVentaLeads > 0 ? (totalSpend / totalVentaLeads).toFixed(0) : 0;
            const cpaAjus = totalVenta > 0 ? (totalSpend / totalVenta).toFixed(0) : 0;
            const converVP = totalConverIni > 0 ? ((totalVentaLeads / totalConverIni) * 100).toFixed(2) : '0.00';
            const converAjust = totalConverIni > 0 ? ((totalVenta / totalConverIni) * 100).toFixed(2) : '0.00';
            const convGGlobal = totalGoogleLeads > 0 ? ((totalVGoogle / totalGoogleLeads) * 100).toFixed(2) : '0.00';
            const convMGlobal = totalMetaLeads > 0 ? ((totalVMeta / totalMetaLeads) * 100).toFixed(2) : '0.00';

            document.getElementById('kpiCPA').innerText = formatCOP(cpaProm);
            document.getElementById('kpiCPAJUST').innerText = formatCOP(cpaAjus);
            document.getElementById('kpiConvVP').innerText = converVP + '%';
            if (document.getElementById('kpiConvAjust')) {
                document.getElementById('kpiConvAjust').innerText = converAjust + '%';
            }
            if (document.getElementById('splitConvVP') && integrador === 'Todos') {
                $('#splitConvVP').html(`<span class="text-primary fw-semibold">M:</span> ${convMGlobal}% | <span class="text-success fw-semibold">G:</span> ${convGGlobal}%`);
            }
            if (document.getElementById('kpiTotalLeads')) {
                document.getElementById('kpiTotalLeads').innerText = totalVentaLeads;
            }
            document.getElementById('kpiTotalVenta').innerText = totalVenta;
            if (document.getElementById('splitVentasFuentes')) {
                const tieneDesglose = (totalVMeta + totalVGoogle + totalVBase + totalVOtros) > 0;
                if (tieneDesglose) {
                    $('#splitVentasFuentes').html(
                        `<span class="text-primary fw-semibold">M:</span> ${totalVMeta} (${pct(totalVMeta, totalVenta)}) | ` +
                        `<span class="text-success fw-semibold">G:</span> ${totalVGoogle} (${pct(totalVGoogle, totalVenta)}) | ` +
                        `<span class="text-warning fw-semibold">Base:</span> ${totalVBase} (${pct(totalVBase, totalVenta)}) | ` +
                        `<span class="text-secondary fw-semibold">Otros:</span> ${totalVOtros} (${pct(totalVOtros, totalVenta)})`
                    );
                } else {
                    $('#splitVentasFuentes').html(`Leads: ${totalVentaLeads} (${pct(totalVentaLeads, totalVenta)})`);
                }
            }

            // Gráfico 1: % de Conversión (4 líneas)
            const detPlan = document.getElementById('graf-conversion');
            if (gfConversion) {
                gfConversion.destroy();
            }

            if (labels && labels.length > 0) {
                gfConversion = new Chart(detPlan, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: '% Cierre Google',
                                data: convGoogle,
                                borderColor: '#34A853',
                                backgroundColor: '#34A853',
                                tension: 0.2,
                                datalabels: { color: '#1e7e34', offset: 6 }
                            },
                            {
                                label: '% Cierre Meta',
                                data: convMeta,
                                borderColor: '#1877F2',
                                backgroundColor: '#1877F2',
                                tension: 0.2,
                                datalabels: { color: '#1877F2', offset: 14 }
                            },
                            {
                                label: '% Cierre Digital (G+M)',
                                data: convDigital,
                                borderColor: '#f4c48d',
                                backgroundColor: '#f4c48d',
                                tension: 0.2,
                                datalabels: { color: '#ff9f40', offset: 22 }
                            },
                            {
                                label: '% Cierre Ajustado',
                                data: convAjustada,
                                borderColor: '#6f42c1',
                                backgroundColor: '#6f42c1',
                                tension: 0.2,
                                datalabels: { color: '#6f42c1', offset: 30 }
                            }
                        ]
                    },
                    options: {
                        layout: { padding: 14 },
                        responsive: true,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            title: { display: false },
                            datalabels: {
                                anchor: 'end',
                                align: 'top',
                                formatter: v => `${v}%`
                            }
                        }
                    }
                });
            }

            // Gráfico 2: CPL, CPA y CPA Ajustado
            const ctxCP = document.getElementById('graf-cp').getContext('2d');
            if (gfCP) {
                gfCP.destroy();
            }

            gfCP = new Chart(ctxCP, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'CPL',
                            data: cpl,
                            backgroundColor: '#8ec6eb',
                            borderColor: '#8ec6eb',
                            datalabels: { color: '#36a2eb', offset: 5 }
                        },
                        {
                            label: 'CPA',
                            data: totalCPA,
                            backgroundColor: '#f5a6b8',
                            borderColor: '#f5a6b8',
                            datalabels: { color: '#ff6384', offset: 8 }
                        },
                        {
                            label: 'CPA Ajustado',
                            data: totalcpaAjust,
                            backgroundColor: '#f4c48d',
                            borderColor: '#f4c48d',
                            datalabels: { color: '#ff9f40', offset: 25 }
                        }
                    ]
                },
                options: {
                    layout: { padding: 14 },
                    responsive: true,
                    plugins: {
                        datalabels: {
                            anchor: 'end',
                            align: 'top',
                            font: { weight: 'bold', size: 12 },
                            formatter: function (value) {
                                return formatearNumeroCP(value);
                            }
                        }
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: {
                            grid: { display: true },
                            border: { display: false },
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                callback: function (value) {
                                    return formatter.format(value);
                                }
                            }
                        }
                    }
                }
            });

            // Gráfico 3: Ventas por fuente (barras apiladas)
            const detVentas = document.getElementById('graf-ventasLinea');
            if (gfLineVentas) {
                gfLineVentas.destroy();
            }

            const tieneFuentes = (totalVMeta + totalVGoogle + totalVBase + totalVOtros) > 0;
            const datasetsVentas = tieneFuentes
                ? [
                    { label: 'Meta', data: vMeta, backgroundColor: '#1877F2' },
                    { label: 'Google', data: vGoogle, backgroundColor: '#34A853' },
                    { label: 'Base', data: vBase, backgroundColor: '#FFC107' },
                    {
                        label: 'Otros',
                        data: vOtros,
                        backgroundColor: '#6C757D',
                        datalabels: {
                            display: true,
                            anchor: 'end',
                            align: 'top',
                            color: '#222',
                            font: { weight: 'bold' },
                            formatter: function (val, ctx) {
                                return vMeta[ctx.dataIndex] + vGoogle[ctx.dataIndex] + vBase[ctx.dataIndex] + val;
                            }
                        }
                    }
                ]
                : [
                    { label: 'Ventas Leads', data: vLeads, backgroundColor: '#1877F2' },
                    {
                        label: 'Otras Ventas',
                        data: vTotal.map((t, i) => Math.max(0, t - (vLeads[i] || 0))),
                        backgroundColor: '#6C757D',
                        datalabels: {
                            display: true,
                            anchor: 'end',
                            align: 'top',
                            color: '#222',
                            font: { weight: 'bold' },
                            formatter: (val, ctx) => vTotal[ctx.dataIndex]
                        }
                    }
                ];

            gfLineVentas = new Chart(detVentas, {
                type: 'bar',
                data: {
                    labels: labelsUnificados,
                    datasets: datasetsVentas
                },
                options: {
                    layout: { padding: 14 },
                    responsive: true,
                    interaction: { mode: 'index', intersect: false },
                    scales: {
                        x: { stacked: true, grid: { display: false } },
                        y: { stacked: true, beginAtZero: true }
                    },
                    plugins: {
                        datalabels: {
                            color: '#fff',
                            font: { weight: 'bold', size: 11 },
                            display: function (context) {
                                return context.dataset.data[context.dataIndex] > 0;
                            }
                        }
                    }
                }
            });
        }
    });
}

function cargarGenero() {
    const fechas = obtenerFechas();
    const integrador = getIntegrador();

    $.ajax({
        url: SiteConfig.urlSexo,
        type: "POST",
        data: {
            fechaInicio: fechas.fechaInicio,
            fechaFin: fechas.fechaFin,
            integrador: integrador
        },
        dataType: "json",
        success: function (data) {
            const ventasGene = Array.isArray(data) ? data : [];
            const labelsVentas = ventasGene.map(item => item.sexo);
            const valoresVentas = ventasGene.map(item => parseFloat(item.leads) || 0);
            const valoresSpent = ventasGene.map(item => parseFloat(item.spend) || 0);
            const valoresCPL = ventasGene.map(item => parseFloat(item.cpl) || 0);

            let html = "";
            ventasGene.forEach(v => {
                const splitCol = integrador === 'Todos'
                    ? `<td class="col-split-origen"><small><span class="text-primary fw-bold">M:</span> ${opciones.format(v.meta_leads || 0)} | <span class="text-success fw-bold">G:</span> ${opciones.format(v.google_leads || 0)}</small></td>`
                    : '';

                html += `
                  <tr>
                    <td>${v.sexo}</td>
                    <td>${badgeIntegrador(v.origen)}</td>
                    <td>${opciones.format(v.leads)}</td>
                    ${splitCol}
                    <td>${formatCOP(v.spend)}</td>
                    <td>${formatCOP(v.cpl)}</td>
                  </tr>
                `;
            });
            $("#tabla-genero").html(html);

            if (!gfVentaGenero) {
                const detGenero = document.getElementById('graf-genero');
                gfVentaGenero = new Chart(detGenero, {
                    type: 'pie',
                    data: {
                        labels: labelsVentas,
                        datasets: [{ label: 'Leads', data: valoresVentas, borderWidth: 1 }]
                    },
                    options: {
                        plugins: {
                            datalabels: {
                                color: '#ffffff',
                                font: { weight: 'bold', size: 14 },
                                formatter: function (value, context) {
                                    let d = context.chart.data.datasets[0].data;
                                    let total = d.reduce((a, b) => Number(a) + Number(b), 0);
                                    let percentage = total > 0 ? ((value / total) * 100).toFixed(1) + '%' : '0%';
                                    return opciones.format(value) + '\n' + percentage;
                                }
                            }
                        }
                    }
                });
            } else {
                gfVentaGenero.data.labels = labelsVentas;
                gfVentaGenero.data.datasets[0].data = valoresVentas;
                gfVentaGenero.update();
            }

            if (!gfVentaGeneroDeta) {
                const detGeneroDetalle = document.getElementById('graf-generoDetalle');
                gfVentaGeneroDeta = new Chart(detGeneroDetalle, {
                    type: 'bar',
                    data: {
                        labels: labelsVentas,
                        datasets: [
                            {
                                type: 'line',
                                label: 'CPL',
                                data: valoresCPL,
                                yAxisID: 'y1',
                                backgroundColor: '#f5a6b8',
                                borderColor: '#f5a6b8',
                                borderWidth: 2,
                                tension: 0.3,
                                fill: false,
                                datalabels: { color: '#ff6384', anchor: 'end', align: 'top' }
                            },
                            {
                                label: 'Spent',
                                data: valoresSpent,
                                yAxisID: 'y',
                                backgroundColor: '#8ec6eb',
                                borderColor: '#8ec6eb',
                                borderWidth: 1,
                                datalabels: { color: '#0035A0', anchor: 'end', align: 'bottom' }
                            }
                        ]
                    },
                    options: {
                        plugins: {
                            datalabels: {
                                font: { weight: 'bold', size: 12 },
                                formatter: function (value) { return opciones.format(value); }
                            }
                        },
                        scales: {
                            x: { grid: { display: false } },
                            y: { type: 'linear', position: 'left', beginAtZero: true, ticks: { callback: v => opciones.format(v) } },
                            y1: { type: 'linear', position: 'right', grid: { drawOnChartArea: false }, beginAtZero: true, ticks: { callback: v => opciones.format(v) } }
                        }
                    }
                });
            } else {
                gfVentaGeneroDeta.data.labels = labelsVentas;
                gfVentaGeneroDeta.data.datasets[0].data = valoresCPL;
                gfVentaGeneroDeta.data.datasets[1].data = valoresSpent;
                gfVentaGeneroDeta.update();
            }
        }
    });
}

function cargarEdad() {
    const fechas = obtenerFechas();
    const integrador = getIntegrador();

    $.ajax({
        url: SiteConfig.urlEdad,
        type: "POST",
        data: {
            fechaInicio: fechas.fechaInicio,
            fechaFin: fechas.fechaFin,
            integrador: integrador
        },
        dataType: "json",
        success: function (data) {
            const ventasEdad = Array.isArray(data) ? data : [];
            const labelsVentas = ventasEdad.map(item => item.edad);
            const valoresVentas = ventasEdad.map(item => parseFloat(item.leads) || 0);
            const valoresSpent = ventasEdad.map(item => parseFloat(item.spend) || 0);
            const valoresCPL = ventasEdad.map(item => parseFloat(item.cpl) || 0);

            let html = "";
            ventasEdad.forEach(v => {
                const splitCol = integrador === 'Todos'
                    ? `<td class="col-split-origen"><small><span class="text-primary fw-bold">M:</span> ${opciones.format(v.meta_leads || 0)} | <span class="text-success fw-bold">G:</span> ${opciones.format(v.google_leads || 0)}</small></td>`
                    : '';

                html += `
                  <tr>
                    <td>${v.edad}</td>
                    <td>${badgeIntegrador(v.origen)}</td>
                    <td>${opciones.format(v.leads)}</td>
                    ${splitCol}
                    <td>${formatCOP(v.spend)}</td>
                    <td>${formatCOP(v.cpl)}</td>
                  </tr>
                `;
            });
            $("#tabla-edad").html(html);

            if (!gfVentaEdad) {
                const detEdad = document.getElementById('graf-edad');
                gfVentaEdad = new Chart(detEdad, {
                    type: 'pie',
                    data: {
                        labels: labelsVentas,
                        datasets: [{ label: 'Leads', data: valoresVentas, borderWidth: 1 }]
                    },
                    options: {
                        plugins: {
                            datalabels: {
                                color: '#ffffff',
                                font: { weight: 'bold', size: 14 },
                                formatter: function (value, context) {
                                    let d = context.chart.data.datasets[0].data;
                                    let total = d.reduce((a, b) => Number(a) + Number(b), 0);
                                    let percentage = total > 0 ? ((value / total) * 100).toFixed(1) + '%' : '0%';
                                    return opciones.format(value) + '\n' + percentage;
                                }
                            }
                        }
                    }
                });
            } else {
                gfVentaEdad.data.labels = labelsVentas;
                gfVentaEdad.data.datasets[0].data = valoresVentas;
                gfVentaEdad.update();
            }

            if (!gfVentaEdadDeta) {
                const detEdadDetalle = document.getElementById('graf-edadDetalle');
                gfVentaEdadDeta = new Chart(detEdadDetalle, {
                    type: 'bar',
                    data: {
                        labels: labelsVentas,
                        datasets: [
                            {
                                type: 'line',
                                label: 'CPL',
                                data: valoresCPL,
                                yAxisID: 'y1',
                                backgroundColor: '#f5a6b8',
                                borderColor: '#f5a6b8',
                                borderWidth: 2,
                                tension: 0.3,
                                fill: false,
                                datalabels: { color: '#ff6384', anchor: 'end', align: 'top' }
                            },
                            {
                                label: 'Spent',
                                data: valoresSpent,
                                yAxisID: 'y',
                                backgroundColor: '#8ec6eb',
                                borderColor: '#8ec6eb',
                                borderWidth: 1,
                                datalabels: { color: '#0035A0', anchor: 'end', align: 'bottom' }
                            }
                        ]
                    },
                    options: {
                        plugins: {
                            datalabels: {
                                font: { weight: 'bold', size: 12 },
                                formatter: function (value) { return opciones.format(value); }
                            }
                        },
                        scales: {
                            x: { grid: { display: false } },
                            y: { type: 'linear', position: 'left', beginAtZero: true, ticks: { callback: v => opciones.format(v) } },
                            y1: { type: 'linear', position: 'right', grid: { drawOnChartArea: false }, beginAtZero: true, ticks: { callback: v => opciones.format(v) } }
                        }
                    }
                });
            } else {
                gfVentaEdadDeta.data.labels = labelsVentas;
                gfVentaEdadDeta.data.datasets[0].data = valoresCPL;
                gfVentaEdadDeta.data.datasets[1].data = valoresSpent;
                gfVentaEdadDeta.update();
            }
        }
    });
}

function cargarPlataforma() {
    const fechas = obtenerFechas();
    const integrador = getIntegrador();

    $.ajax({
        url: SiteConfig.urlPlataforma,
        type: "POST",
        data: {
            fechaInicio: fechas.fechaInicio,
            fechaFin: fechas.fechaFin,
            integrador: integrador
        },
        dataType: "json",
        success: function (data) {
            const ventasPlataforma = Array.isArray(data) ? data : [];
            const labelsVentas = ventasPlataforma.map(item => item.plataforma);
            const valoresVentas = ventasPlataforma.map(item => parseFloat(item.leads) || 0);
            const valoresSpent = ventasPlataforma.map(item => parseFloat(item.spend) || 0);
            const valoresCPL = ventasPlataforma.map(item => parseFloat(item.cpl) || 0);

            let html = "";
            ventasPlataforma.forEach(v => {
                html += `
                  <tr>
                    <td>${v.plataforma}</td>
                    <td>${badgeIntegrador(v.origen)}</td>
                    <td>${opciones.format(v.leads)}</td>
                    <td>${formatCOP(v.spend)}</td>
                    <td>${formatCOP(v.cpl)}</td>
                  </tr>
                `;
            });
            $("#tabla-plataforma").html(html);

            if (!gfVentaPlataforma) {
                const detPlataforma = document.getElementById('graf-plataforma');
                gfVentaPlataforma = new Chart(detPlataforma, {
                    type: 'pie',
                    data: {
                        labels: labelsVentas,
                        datasets: [{ label: 'Leads', data: valoresVentas, borderWidth: 1 }]
                    },
                    options: {
                        plugins: {
                            datalabels: {
                                color: '#ffffff',
                                font: { weight: 'bold', size: 14 },
                                formatter: function (value, context) {
                                    let d = context.chart.data.datasets[0].data;
                                    let total = d.reduce((a, b) => Number(a) + Number(b), 0);
                                    let percentage = total > 0 ? ((value / total) * 100).toFixed(1) + '%' : '0%';
                                    return opciones.format(value) + '\n' + percentage;
                                }
                            }
                        }
                    }
                });
            } else {
                gfVentaPlataforma.data.labels = labelsVentas;
                gfVentaPlataforma.data.datasets[0].data = valoresVentas;
                gfVentaPlataforma.update();
            }

            if (!gfVentaPlataformaDeta) {
                const detPlataformaDetalle = document.getElementById('graf-plataformaDetalle');
                gfVentaPlataformaDeta = new Chart(detPlataformaDetalle, {
                    type: 'bar',
                    data: {
                        labels: labelsVentas,
                        datasets: [
                            {
                                type: 'line',
                                label: 'CPL',
                                data: valoresCPL,
                                yAxisID: 'y1',
                                backgroundColor: '#f5a6b8',
                                borderColor: '#f5a6b8',
                                borderWidth: 2,
                                tension: 0.3,
                                fill: false,
                                datalabels: { color: '#ff6384', anchor: 'end', align: 'top' }
                            },
                            {
                                label: 'Spent',
                                data: valoresSpent,
                                yAxisID: 'y',
                                backgroundColor: '#8ec6eb',
                                borderColor: '#8ec6eb',
                                borderWidth: 1,
                                datalabels: { color: '#0035A0', anchor: 'end', align: 'bottom' }
                            }
                        ]
                    },
                    options: {
                        plugins: {
                            datalabels: {
                                font: { weight: 'bold', size: 12 },
                                formatter: function (value) { return opciones.format(value); }
                            }
                        },
                        scales: {
                            x: { grid: { display: false } },
                            y: { type: 'linear', position: 'left', beginAtZero: true, ticks: { callback: v => opciones.format(v) } },
                            y1: { type: 'linear', position: 'right', grid: { drawOnChartArea: false }, beginAtZero: true, ticks: { callback: v => opciones.format(v) } }
                        }
                    }
                });
            } else {
                gfVentaPlataformaDeta.data.labels = labelsVentas;
                gfVentaPlataformaDeta.data.datasets[0].data = valoresCPL;
                gfVentaPlataformaDeta.data.datasets[1].data = valoresSpent;
                gfVentaPlataformaDeta.update();
            }
        }
    });
}

function recargarDashboard() {
    cargarVentas();
    cargarMetodos();
    cargarConversion();
    cargarGenero();
    cargarEdad();
    cargarPlataforma();
}

// Carga inicial
recargarDashboard();

function obtenerFechas() {
    const hoy = new Date();
    const primerDia = new Date(hoy.getFullYear(), hoy.getMonth(), 1);
    let fechaInicio = primerDia.toISOString().split('T')[0];
    let fechaFin = new Date().toLocaleDateString('en-CA');

    const ini = $('#fecha_inicio').val();
    const fin = $('#fecha_fin').val();

    if (ini && fin) {
        fechaInicio = ini;
        fechaFin = fin;
    }
    return { fechaInicio, fechaFin };
}

function formatearFechas(fecha) {
    const [año, mes, dia] = fecha.split('-');
    return `${dia}-${mes}-${año}`;
}

function formatearNumero(valor) {
    const formato = $('#formatoNumerosImport').val();
    valor = Number(valor);
    switch (formato) {
        case 'mil': return valor.toLocaleString('es-CO');
        case 'k': return (valor / 1000).toLocaleString('es-CO', { maximumFractionDigits: 0 }) + 'K';
        case 'm': return valor >= 1000000 ? (valor / 1000000).toFixed(1) + 'M' : valor.toLocaleString('es-CO');
        default: return valor;
    }
}

function formatearNumeroCP(valor) {
    const formato = $('#formatoNumerosCp').val();
    valor = Number(valor);
    switch (formato) {
        case 'mil': return valor.toLocaleString('es-CO');
        case 'k': return valor >= 1000 ? (valor / 1000).toFixed(1) + 'K' : valor;
        case 'm': return valor >= 1000000 ? (valor / 1000000).toFixed(1) + 'M' : valor.toLocaleString('es-CO');
        default: return valor;
    }
}

function formatearNumeroACLF(valor) {
    const formato = $('#formatoNumerosACLF').val();
    valor = Number(valor);
    switch (formato) {
        case 'mil': return valor.toLocaleString('es-CO');
        case 'k': return (valor / 1000).toLocaleString('es-CO', { maximumFractionDigits: 0 }) + 'K';
        case 'm': return valor >= 1000000 ? (valor / 1000000).toFixed(1) + 'M' : valor.toLocaleString('es-CO');
        default: return valor;
    }
}

$('#btnFiltrar').on('click', function () {
    const ini = $('#fecha_inicio').val();
    const fin = $('#fecha_fin').val();

    if (ini && fin) {
        recargarDashboard();
    } else {
        Swal.fire('Atención', 'Por favor selecciona ambas fechas.', 'warning');
    }
});

$('#inputAds, #puntoFiltro').on('change', function () {
    recargarDashboard();
});

$('#btnActualizarMetaMark').on('click', function () {
    const btn = $(this);
    const integrador = $('#inputAds').val() || 'Todos';

    btn.prop('disabled', true).html('Actualizando...');

    $.ajax({
        url: SiteConfig.urlSincronizarAds,
        type: "POST",
        dataType: "json",
        data: { integrador: integrador },
        success: function (response) {
            recargarDashboard();
            Swal.fire({
                icon: response.status ? 'success' : 'warning',
                title: response.status ? 'Guardado' : 'Observación',
                text: response.message || `Datos de ${integrador} actualizados`,
                timer: 1800,
                showConfirmButton: false
            });
        },
        error: function () {
            Swal.fire('Error', 'Error al actualizar los datos', 'error');
        },
        complete: function () {
            btn.prop('disabled', false).html('Actualizar');
        }
    });
});

$('#formatoNumerosImport').on('change', function () {
    if (gfVentasDia) gfVentasDia.update();
});
$('#formatoNumerosCp').on('change', function () {
    if (gfCP) gfCP.update();
});
$('#formatoNumerosACLF').on('change', function () {
    if (gfVentaPlan) gfVentaPlan.update();
});