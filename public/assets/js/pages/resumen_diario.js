getData();

const fechas = obtenerFechas();
$('#fecha_inicio').val(fechas.fechaInicio);
$('#fecha_fin').val(fechas.fechaFin);

$('#btnFiltrar').on('click', function () {
    getData();
});

function getData() {
    const fechas = obtenerFechas();
    $.ajax({
        url: SiteConfig.urlLeadsFiltro,
        type: 'POST',
        data: {
            fechaInicio: fechas.fechaInicio,
            fechaFin: fechas.fechaFin
        },
        dataType: 'json',
        success: function (res) {
            console.log(res);
            cargarTabla(res);
        }
    });
}


const formatter = new Intl.NumberFormat('es-CO', {
    //style: 'currency',
    currency: 'COP',
    minimumFractionDigits: 0
});

function cargarTabla(data) {
    let enero = 0;
    let febrero = 0;
    let marzo = 0;
    let abril = 0;
    let mayo = 0;
    let junio = 0;
    let julio = 0;
    let agosto = 0;
    let septiembre = 0;
    let octubre = 0;
    let noviembre = 0;
    let diciembre = 0;

    let totalenero = 0; let totalfebrero = 0; let totalmarzo = 0; let totalabril = 0; let totalmayo = 0;
    let totaljunio = 0; let totaljulio = 0; let totalagosto = 0; let totalseptiembre = 0;
    let totaloctubre = 0; let totalnoviembre = 0; let totaldiciembre = 0;

    let spendenero = 0; let spendfebrero = 0; let spendmarzo = 0; let spendabril = 0; let spendmayo = 0;
    let spendjunio = 0; let spendjulio = 0; let spendagosto = 0; let spendseptiembre = 0; let spendoctubre = 0;
    let spendnoviembre = 0; let spenddiciembre = 0;

    let convLeadsenero = 0; let convLeadsfebrero = 0; let convLeadsmarzo = 0; let convLeadsabril = 0;
    let convLeadsmayo = 0; let convLeadsjunio = 0; let convLeadsjulio = 0; let convLeadsagosto = 0;
    let convLeadsseptiembre = 0; let convLeadsoctubre = 0; let convLeadsnoviembre = 0; let convLeadsdiciembre = 0;

    let html = '';

    console.log("data, ", data)
    data.forEach(row => {

        let porcConverLeads = 0;
        let porcConverAjustado = 0;
        let cpaLeads = 0;
        let cpaAjustado = 0;

        porcConverLeads = (row.leads/ row.conversion_leads)*100;
        porcConverAjustado = (row.total/ row.conversion_leads)*100;        
        cpaLeads =  (row.spend/ row.leads).toFixed(0);
        cpaAjustado = (row.spend/ row.total).toFixed(0);

        if (cpaAjustado == Infinity) {
            cpaAjustado = NaN;
        }
        if (cpaLeads == Infinity) {
            cpaLeads = NaN;
        }

        html += `
            <tr>
                <td>${row.fecha}</td>
                <td>${formatter.format(row.spend)}</td>
                <td>${formatter.format(row.impressions)}</td>
                <td>${formatter.format(row.frequency)}</td>
                <td>${formatter.format(row.reach)}</td>
                <td>${formatter.format(row.cpr)}</td>
                <td>${formatter.format(row.conversion_clicks) + "%"}</td>
                <td>${formatter.format(row.clics_enlace)}</td>
                <td>${formatter.format(row.cpc)}</td>
                <td>${formatter.format(row.conversion_leads_clic) + "%"}</td>
                <td>${formatter.format(row.conversion_leads)}</td>
                <td>${formatter.format(row.cpl)}</td>
                <td>${formatter.format(row.leads)}</td>
                <td>${porcConverLeads.toFixed(2) + "%"}</td>
                <td>${formatter.format(cpaLeads)}</td>
                <td>${formatter.format(row.total)}</td>
                <td>${porcConverAjustado.toFixed(2) + "%"}</td>
                <td>${formatter.format(cpaAjustado)}</td>
            </tr>
        `;

        if (row.item === 'Leads digital' || row.item === 'Referidos leads') {
            enero += Number(row.Enero);
            febrero += Number(row.Febrero);
            marzo += Number(row.Marzo);
            abril += Number(row.Abril);
            mayo += Number(row.Mayo);
            junio += Number(row.Junio);
            julio += Number(row.Julio);
            agosto += Number(row.Agosto);
            septiembre += Number(row.Septiembre);
            octubre += Number(row.Octubre);
            noviembre += Number(row.Noviembre);
            diciembre += Number(row.Diciembre);
        }

        if (row.item === 'Total') {
            totalenero += Number(row.Enero);
            totalfebrero += Number(row.Febrero);
            totalmarzo += Number(row.Marzo);
            totalabril += Number(row.Abril);
            totalmayo += Number(row.Mayo);
            totaljunio += Number(row.Junio);
            totaljulio += Number(row.Julio);
            totalagosto += Number(row.Agosto);
            totalseptiembre += Number(row.Septiembre);
            totaloctubre += Number(row.Octubre);
            totalnoviembre += Number(row.Noviembre);
            totaldiciembre += Number(row.Diciembre);
        }

    });

   /* html += `
            <tr>
                <td>Ventas Leads</td>
                <td>${formatter.format(enero)}</td>
                <td>${formatter.format(febrero)}</td>
                <td>${formatter.format(marzo)}</td>
                <td>${formatter.format(abril)}</td>
                <td>${formatter.format(mayo)}</td>
                <td>${formatter.format(junio)}</td>
                <td>${formatter.format(julio)}</td>
                <td>${formatter.format(agosto)}</td>
                <td>${formatter.format(septiembre)}</td>
                <td>${formatter.format(octubre)}</td>
                <td>${formatter.format(noviembre)}</td>
                <td>${formatter.format(diciembre)}</td>
            </tr>
        `;
*/


    $('#tbodyReporte').html(html);

    function obtenerFechas() {
        let fechaInicio, fechaFin;

        const hoy = new Date();
        const primerDia = new Date(hoy.getFullYear(), hoy.getMonth(), 1);
        fechaInicio = primerDia.toISOString().split('T')[0];

        const fechactual = new Date().toLocaleDateString('en-CA');
        fechaFin = fechactual;

        //if (rolUser == 1 || rolUser == 8) {
        const ini = $('#fecha_inicio').val();
        const fin = $('#fecha_fin').val();

        if (ini && fin) {
            fechaInicio = ini;
            fechaFin = fin;
        }
        //}
        return { fechaInicio, fechaFin };
    }
}

function obtenerFechas() {
    let fechaInicio, fechaFin;

    const hoy = new Date();
    const primerDia = new Date(hoy.getFullYear(), hoy.getMonth(), 1);
    fechaInicio = primerDia.toISOString().split('T')[0];

    const fechactual = new Date().toLocaleDateString('en-CA');
    fechaFin = fechactual;

    //if (rolUser == 1 || rolUser == 8) {
    const ini = $('#fecha_inicio').val();
    const fin = $('#fecha_fin').val();

    if (ini && fin) {
        fechaInicio = ini;
        fechaFin = fin;
    }
    //}
    return { fechaInicio, fechaFin };
}

$('#btnExcel').click(function() {

    const fechaInicio = $('#fecha_inicio').val();
    const fechaFin = $('#fecha_fin').val();

    window.location =
        SiteConfig.urlExportar +
        '?fechaInicio=' + fechaInicio +
        '&fechaFin=' + fechaFin;

});