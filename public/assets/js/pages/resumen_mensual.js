getData();

$('#btnFiltrar').on('click', function () {
    getData();
});

function getData() {
    $.ajax({
        url: SiteConfig.urlLeadsFiltro,
        type: 'POST',
        data: {
            ano: $('#ano').val()
        },
        dataType: 'json',
        success: function (res) {
            console.log(res);
            cargarTabla(res.data);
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
    data.ventas.forEach(row => {
        html += `
            <tr>
                <td>${row.item}</td>
                <td>${formatter.format(row.Enero)}</td>
                <td>${formatter.format(row.Febrero)}</td>
                <td>${formatter.format(row.Marzo)}</td>
                <td>${formatter.format(row.Abril)}</td>
                <td>${formatter.format(row.Mayo)}</td>
                <td>${formatter.format(row.Junio)}</td>
                <td>${formatter.format(row.Julio)}</td>
                <td>${formatter.format(row.Agosto)}</td>
                <td>${formatter.format(row.Septiembre)}</td>
                <td>${formatter.format(row.Octubre)}</td>
                <td>${formatter.format(row.Noviembre)}</td>
                <td>${formatter.format(row.Diciembre)}</td>
            </tr>
        `;
        if (row.item == 'Total') {
            $(row).addClass('fila-total');
        }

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

    html += `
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

    //leads
    data.leads.forEach(row => {
        html += `
            <tr>
                <td>${row.item}</td>
                <td>${formatter.format(row.Enero)}</td>
                <td>${formatter.format(row.Febrero)}</td>
                <td>${formatter.format(row.Marzo)}</td>
                <td>${formatter.format(row.Abril)}</td>
                <td>${formatter.format(row.Mayo)}</td>
                <td>${formatter.format(row.Junio)}</td>
                <td>${formatter.format(row.Julio)}</td>
                <td>${formatter.format(row.Agosto)}</td>
                <td>${formatter.format(row.Septiembre)}</td>
                <td>${formatter.format(row.Octubre)}</td>
                <td>${formatter.format(row.Noviembre)}</td>
                <td>${formatter.format(row.Diciembre)}</td>
            </tr>
        `;

        if (row.item === 'Leads') {
            convLeadsenero += Number(row.Enero);
            convLeadsfebrero += Number(row.Febrero);
            convLeadsmarzo += Number(row.Marzo);
            convLeadsabril += Number(row.Abril);
            convLeadsmayo += Number(row.Mayo);
            convLeadsjunio += Number(row.Junio);
            convLeadsjulio += Number(row.Julio);
            convLeadsagosto += Number(row.Agosto);
            convLeadsseptiembre += Number(row.Septiembre);
            convLeadsoctubre += Number(row.Octubre);
            convLeadsnoviembre += Number(row.Noviembre);
            convLeadsdiciembre += Number(row.Diciembre);
        }

        if (row.item === 'Amount Spend') {
            spendenero += Number(row.Enero);
            spendfebrero += Number(row.Febrero);
            spendmarzo += Number(row.Marzo);
            spendabril += Number(row.Abril);
            spendmayo += Number(row.Mayo);
            spendjunio += Number(row.Junio);
            spendjulio += Number(row.Julio);
            spendagosto += Number(row.Agosto);
            spendseptiembre += Number(row.Septiembre);
            spendoctubre += Number(row.Octubre);
            spendnoviembre += Number(row.Noviembre);
            spenddiciembre += Number(row.Diciembre);
        }
    });

    let cLenero = ((enero / convLeadsenero) * 100 || 0);
    let cLfebrero = ((febrero / convLeadsfebrero) * 100 || 0);
    let cLmarzo = ((marzo / convLeadsmarzo) * 100 || 0);
    let cLabril = ((abril / convLeadsabril) * 100 || 0);
    let cLmayo = ((mayo / convLeadsmayo) * 100 || 0);
    let cLjunio = ((junio / convLeadsjunio) * 100 || 0);
    let cLjulio = ((julio / convLeadsjulio) * 100 || 0);
    let cLagosto = ((agosto / convLeadsagosto) * 100 || 0);
    let cLseptiembre = ((septiembre / convLeadsseptiembre) * 100 || 0);
    let cLoctubre = ((octubre / convLeadsoctubre) * 100 || 0);
    let cLnoviembre = ((noviembre / convLeadsnoviembre) * 100 || 0);
    let cLdiciembre = ((diciembre / convLeadsdiciembre) * 100 || 0);

    html += `
            <tr>
                <td>% Conversion Lead</td>
                <td>${(cLenero).toFixed(2) + "%"}</td>
                <td>${(cLfebrero).toFixed(2) + "%"}</td>
                <td>${(cLmarzo).toFixed(2) + "%"}</td>
                <td>${(cLabril).toFixed(2) + "%"}</td>
                <td>${(cLmayo).toFixed(2) + "%"}</td>
                <td>${(cLjunio).toFixed(2) + "%"}</td>
                <td>${(cLjulio).toFixed(2) + "%"}</td>
                <td>${(cLagosto).toFixed(2) + "%"}</td>
                <td>${(cLseptiembre).toFixed(2) + "%"}</td>
                <td>${(cLoctubre).toFixed(2) + "%"}</td>
                <td>${(cLnoviembre).toFixed(2) + "%"}</td>
                <td>${(cLdiciembre).toFixed(2) + "%"}</td>
            </tr>
        `;

    let cpaenero = (enero !== 0) ? (spendenero / enero) : 0;
    let cpafebrero = (febrero !== 0) ? (spendfebrero / febrero) : 0;
    let cpamarzo = (marzo !== 0) ? (spendmarzo / marzo) : 0;
    let cpaabril = (abril !== 0) ? (spendabril / abril) : 0;
    let cpamayo = (mayo !== 0) ? (spendmayo / mayo) : 0;
    let cpajunio = (junio !== 0) ? (spendjunio / junio) : 0;
    let cpajulio = (julio !== 0) ? (spendjulio / julio) : 0;
    let cpaagosto = (agosto !== 0) ? (spendagosto / agosto) : 0;
    let cpaseptiembre = (septiembre !== 0) ? (spendseptiembre / septiembre) : 0;
    let cpaoctubre = (octubre !== 0) ? (spendoctubre / octubre) : 0;
    let cpanoviembre = (noviembre !== 0) ? (spendnoviembre / noviembre) : 0;
    let cpadiciembre = (diciembre !== 0) ? (spenddiciembre / diciembre) : 0;

    html += `
            <tr>
                <td>CPA Leads</td>
                <td>${formatter.format((cpaenero).toFixed(0))}</td>
                <td>${formatter.format((cpafebrero).toFixed(0))}</td>
                <td>${formatter.format((cpamarzo).toFixed(0))}</td>
                <td>${formatter.format((cpaabril).toFixed(0))}</td>
                <td>${formatter.format((cpamayo).toFixed(0))}</td>
                <td>${formatter.format((cpajunio).toFixed(0))}</td>
                <td>${formatter.format((cpajulio).toFixed(0))}</td>
                <td>${formatter.format((cpaagosto).toFixed(0))}</td>
                <td>${formatter.format((cpaseptiembre).toFixed(0))}</td>
                <td>${formatter.format((cpaoctubre).toFixed(0))}</td>
                <td>${formatter.format((cpanoviembre).toFixed(0))}</td>
                <td>${formatter.format((cpadiciembre).toFixed(0))}</td>
            </tr>
        `;
console.log("ajustado: ", totalenero , convLeadsenero);
console.log("ajustado: ", totalfebrero , convLeadsfebrero);

    let cAenero = ((totalenero / convLeadsenero) * 100 || 0);
    let cAfebrero = ((totalfebrero / convLeadsfebrero) * 100 || 0);
    let cAmarzo = ((totalmarzo / convLeadsmarzo) * 100 || 0);
    let cAabril = ((totalabril / convLeadsabril) * 100 || 0);
    let cAmayo = ((totalmayo / convLeadsmayo) * 100 || 0);
    let cAjunio = ((totaljunio / convLeadsjunio) * 100 || 0);
    let cAjulio = ((totaljulio / convLeadsjulio) * 100 || 0);
    let cAagosto = ((totalagosto / convLeadsagosto) * 100 || 0);
    let cAseptiembre = ((totalseptiembre / convLeadsseptiembre) * 100 || 0);
    let cAoctubre = ((totaloctubre / convLeadsoctubre) * 100 || 0);
    let cAnoviembre = ((totalnoviembre / convLeadsnoviembre) * 100 || 0);
    let cAdiciembre = ((totaldiciembre / convLeadsdiciembre) * 100 || 0);

    html += `
            <tr>
                <td>% Conversion Ajustado</td>
                <td>${(cAenero).toFixed(2) + "%"}</td>
                <td>${(cAfebrero).toFixed(2) + "%"}</td>
                <td>${(cAmarzo).toFixed(2) + "%"}</td>
                <td>${(cAabril).toFixed(2) + "%"}</td>
                <td>${(cAmayo).toFixed(2) + "%"}</td>
                <td>${(cAjunio).toFixed(2) + "%"}</td>
                <td>${(cAjulio).toFixed(2) + "%"}</td>
                <td>${(cAagosto).toFixed(2) + "%"}</td>
                <td>${(cAseptiembre).toFixed(2) + "%"}</td>
                <td>${(cAoctubre).toFixed(2) + "%"}</td>
                <td>${(cAnoviembre).toFixed(2) + "%"}</td>
                <td>${(cAdiciembre).toFixed(2) + "%"}</td>
            </tr>
        `;

    let cpaAjusenero = (totalenero !== 0) ? (spendenero / totalenero) : 0;
    let cpaAjusfebrero = (totalfebrero !== 0) ? (spendfebrero / totalfebrero) : 0;
    let cpaAjusmarzo = (totalmarzo !== 0) ? (spendmarzo / totalmarzo) : 0;
    let cpaAjusabril = (totalabril !== 0) ? (spendabril / totalabril) : 0;
    let cpaAjusmayo = (totalmayo !== 0) ? (spendmayo / totalmayo) : 0;
    let cpaAjusjunio = (totaljunio !== 0) ? (spendjunio / totaljunio) : 0;
    let cpaAjusjulio = (totaljulio !== 0) ? (spendjulio / totaljulio) : 0;
    let cpaAjusagosto = (totalagosto !== 0) ? (spendagosto / totalagosto) : 0;
    let cpaAjusseptiembre = (totalseptiembre !== 0) ? (spendseptiembre / totalseptiembre) : 0;
    let cpaAjusoctubre = (totaloctubre !== 0) ? (spendoctubre / totaloctubre) : 0;
    let cpaAjusnoviembre = (totalnoviembre !== 0) ? (spendnoviembre / totalnoviembre) : 0;
    let cpaAjusdiciembre = (totaldiciembre !== 0) ? (spenddiciembre / totaldiciembre) : 0;

    html += `
            <tr>
                <td>CPA Ajustado</td>
                <td>${formatter.format((cpaAjusenero).toFixed(0))}</td>
                <td>${formatter.format((cpaAjusfebrero).toFixed(0))}</td>
                <td>${formatter.format((cpaAjusmarzo).toFixed(0))}</td>
                <td>${formatter.format((cpaAjusabril).toFixed(0))}</td>
                <td>${formatter.format((cpaAjusmayo).toFixed(0))}</td>
                <td>${formatter.format((cpaAjusjunio).toFixed(0))}</td>
                <td>${formatter.format((cpaAjusjulio).toFixed(0))}</td>
                <td>${formatter.format((cpaAjusagosto).toFixed(0))}</td>
                <td>${formatter.format((cpaAjusseptiembre).toFixed(0))}</td>
                <td>${formatter.format((cpaAjusoctubre).toFixed(0))}</td>
                <td>${formatter.format((cpaAjusnoviembre).toFixed(0))}</td>
                <td>${formatter.format((cpaAjusdiciembre).toFixed(0))}</td>
            </tr>
        `;



    $('#tbodyReporte').html(html);
}

$('#btnExcel').click(function() {

    const ano = $('#ano').val();

    window.location =
        SiteConfig.urlExportar +
        '?ano=' + ano;

});