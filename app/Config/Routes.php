<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
/*$routes->get('/', 'Home::index');*/
$routes->get('/', 'Login::index');
$routes->get('login', 'Login::index');
$routes->post('login/auth', 'Login::auth');
$routes->get('logout', 'Login::logout');
$routes->get('register', 'Register::index');
$routes->get('login/forgotpassword', 'Login::forgotPassword');
$routes->post('login/forgotpassword/send', 'Login::sendNewPassword');

$routes->get('auditorias', 'Auditorias::index');
$routes->get('auditorias/nueva', 'Auditorias::nueva');
$routes->post('auditorias/guardar', 'Auditorias::guardar');
$routes->get('auditorias/detalle/(:num)', 'Auditorias::detalle/$1');
$routes->post('auditorias/seguimiento/(:num)', 'Auditorias::seguimiento/$1');
$routes->get('auditorias/exportarCsv', 'Auditorias::exportarCsv');

// Parametrización de Matriz de Calidad por Campaña
$routes->get('matriz-calidad', 'MatrizCalidad::index');
$routes->post('matriz-calidad/crear-version', 'MatrizCalidad::crearVersion');
$routes->post('matriz-calidad/clonar-base', 'MatrizCalidad::clonarBase');
$routes->post('matriz-calidad/activar/(:num)', 'MatrizCalidad::activar/$1');
$routes->get('matriz-calidad/editar/(:num)', 'MatrizCalidad::editar/$1');
$routes->post('matriz-calidad/guardar-etapa/(:num)', 'MatrizCalidad::guardarEtapa/$1');
$routes->post('matriz-calidad/eliminar-etapa/(:num)/(:num)', 'MatrizCalidad::eliminarEtapa/$1/$2');

//$routes->group('', ['filter' => 'auth'], function($routes) {
$routes->get('dashboard', 'Dashboard::index');
$routes->post('dashboard/filtrarGrafica', 'Dashboard::filtrarGrafica');
$routes->post('dashboard/kpiVentasHoy', 'Dashboard::kpiVentasHoy');
$routes->post('dashboard/RankingAgentes', 'Dashboard::RankingAgentes');
$routes->post('dashboard/RankingOrigen', 'Dashboard::RankingOrigen');
$routes->post('dashboard/RankingPlan', 'Dashboard::RankingPlan');
$routes->post('dashboard/RankingDetalle', 'Dashboard::RankingDetalle');
$routes->post('dashboard/RankingEntrega', 'Dashboard::RankingEntrega');
$routes->post('dashboard/porcentajeVenta', 'Dashboard::porcentajeVenta');
$routes->post('dashboard/ventasPorDia', 'Dashboard::ventasPorDia');
$routes->post('dashboard/RankingEstado', 'Dashboard::RankingEstado');
$routes->post('dashboard/RankingMotivo', 'Dashboard::RankingMotivo');
$routes->post('dashboard/RankingGenero', 'Dashboard::RankingGenero');
$routes->post('dashboard/RankingGeografia', 'Dashboard::RankingGeografia');
$routes->post('dashboard/RankingProducto', 'Dashboard::RankingProducto');
$routes->post('dashboard/kpiLeads', 'Dashboard::kpiLeads');

$routes->get('seguimiento', 'Seguimiento::index');
$routes->get('ventas/ventas', 'Ventas::index');
$routes->post('ventas/guardar', 'Ventas::guardar');
$routes->post('ventas/actualizar', 'Ventas::actualizar');
$routes->post('ventas/eliminar', 'Ventas::eliminar');
$routes->post('ventas/getProductos', 'Ventas::getProductos');
$routes->post('ventas/buscarVenta', 'Ventas::buscarVenta');
$routes->get('importar/ventas', 'VentasImportar::index');
$routes->post('importar/subir_archivo', 'VentasImportar::subir_archivo');
$routes->post('importar/actualizarVentas', 'VentasImportar::actualizarVentas');

$routes->get('ventas/vodafone', 'VentaVodafone::index');
$routes->post('ventas/vodafone/guardar', 'VentaVodafone::guardar');
$routes->post('ventas/vodafone/actualizar', 'VentaVodafone::actualizar');
$routes->post('ventas/vodafone/eliminar', 'VentaVodafone::eliminar');
$routes->get('ventas/lowi', 'Ventas::lowi');

$routes->get('claro/ventasClaro', 'Claro::index');
$routes->post('claro/guardar', 'Claro::guardar');
$routes->post('claro/actualizar', 'Claro::actualizar');
$routes->post('claro/eliminar', 'Claro::eliminar');
$routes->post('claro/getProductosVenta', 'Claro::getProductosVenta');
$routes->get('claro/archivo/(:num)', 'Claro::descargarArchivo/$1');
$routes->get('claro/archivoValidacion/(:num)', 'Claro::descargarArchivoValidacion/$1');
$routes->get('claro/archivoVentaDigital/(:num)', 'Claro::descargarArchivoVentaDigital/$1');

$routes->get('ventas/equipo', 'Ventas::equipo');
$routes->post('ventas/guardar_equipo', 'Ventas::guardar_equipo');
$routes->post('ventas/actualizar_equipo', 'Ventas::actualizar_equipo');

$routes->get('producto', 'Producto::index');
$routes->post('producto/guardar', 'Producto::guardar');
$routes->post('producto/actualizar', 'Producto::actualizar');
$routes->post('producto/eliminar', 'Producto::eliminar');
$routes->get('producto/categoria', 'Producto::categoria');
$routes->post('producto/getProductosCategoria', 'Producto::producto_categoria');
$routes->get('producto/tipo', 'Producto::tipo');

$routes->get('configuracion/usuario', 'Configuracion\Usuario::index');
$routes->post('configuracion/usuario/actualizar', 'Configuracion\Usuario::actualizar');
$routes->post('configuracion/usuario/guardar', 'Configuracion\Usuario::guardar');
$routes->post('configuracion/usuario/eliminar', 'Configuracion\Usuario::eliminar');
$routes->post('configuracion/usuario/cambiarCampana', 'Configuracion\Usuario::cambiarCampana');

$routes->get('configuracion/rol', 'Configuracion\Rol::index');
$routes->post('configuracion/rol/actualizar', 'Configuracion\Rol::actualizar');
$routes->post('configuracion/rol/guardar', 'Configuracion\Rol::guardar');
$routes->post('configuracion/rol/eliminar', 'Configuracion\Rol::eliminar');

$routes->get('configuracion/campana', 'Configuracion\Campana::index');
$routes->post('configuracion/campana/actualizar', 'Configuracion\Campana::actualizar');
$routes->post('configuracion/campana/guardar', 'Configuracion\Campana::guardar');
$routes->post('configuracion/campana/eliminar', 'Configuracion\Campana::eliminar');

$routes->get('configuracion/meta', 'Configuracion\Meta::index');
$routes->post('configuracion/meta/actualizar', 'Configuracion\Meta::actualizar');
$routes->post('configuracion/meta/guardar', 'Configuracion\Meta::guardar');
$routes->post('configuracion/meta/eliminar', 'Configuracion\Meta::eliminar');
$routes->post('configuracion/meta/proyeccion/guardar', 'Configuracion\Meta::guardarProyeccion');

$routes->get('configuracion/proyecto', 'Configuracion\Proyecto::index');
$routes->post('configuracion/proyecto/actualizar', 'Configuracion\Proyecto::actualizar');
$routes->post('configuracion/proyecto/guardar', 'Configuracion\Proyecto::guardar');
$routes->post('configuracion/proyecto/eliminar', 'Configuracion\Proyecto::eliminar');

$routes->get('reportes/ventas', 'Reportes::index');
$routes->get('reportes/exportarVentas', 'Reportes::exportarVentas');
$routes->get('reportes/exportarEquipos', 'Reportes::exportarEquipos');
$routes->get('reportes/pbi', 'Reportes::pbi');
$routes->get('reportes/mensual', 'Reportes::mensual');
$routes->post('reportes/getMensual', 'Reportes::getMensual');
$routes->get('reportes/diario', 'Reportes::diario');
$routes->post('reportes/getDiario', 'Reportes::getDiario');
$routes->get('reportes/semanal', 'Reportes::semanal');
$routes->post('reportes/getSemana', 'Reportes::getSemana');
$routes->get('reportes/exportarDiario', 'Reportes::exportarDiario');
$routes->get('reportes/exportarSemanal', 'Reportes::exportarSemanal');
$routes->get('reportes/exportarMensual', 'Reportes::exportarMensual');
$routes->get('reportes/exportarVentasClaro', 'Reportes::exportarVentasClaro');
$routes->get('reportes/exportarHoraHoraClaro', 'Reportes::exportarHoraHoraClaro');
$routes->get('reportes/exportarMapaCalor', 'Reportes::exportarMapaCalor');
$routes->get('reportes/exportarVentasClaroProducto', 'Reportes::exportarVentasClaroProducto');

$routes->get('marketing', 'Marketing::index');
$routes->get('marketing/googleAuth', 'Marketing::googleAuth');
$routes->get('marketing/googleCallback', 'Marketing::googleCallback');
$routes->post('marketing/sincronizarAds', 'Marketing::sincronizarAds');
$routes->post('marketing/kpispend', 'Marketing::kpispend');
$routes->post('marketing/kpiLinea', 'Marketing::kpiLinea');
$routes->post('marketing/conversion', 'Marketing::conversion');
$routes->post('marketing/kpiGenero', 'Marketing::kpiGenero');
$routes->post('marketing/RankingEdad', 'Marketing::RankingEdad');
$routes->post('marketing/kpiPlataforma', 'Marketing::kpiPlataforma');

$routes->get('leads', 'Leads::index');
$routes->get('leads/metaAdsCuentas', 'Leads::metaAdsCuentas');
$routes->post('leads/getLeads', 'Leads::getLeads');
$routes->post('leads/metaAdsCuentas/guardar', 'Leads::guardarCuenta');
$routes->post('leads/metaAdsCuentas/actualizar', 'Leads::actualizarCuenta');

$routes->get('cron/meta-ads-sync', 'Cron\MetaAds::sync');
$routes->match(['get', 'cli'], 'cron/google-ads-sync', 'Cron\GoogleAds::sync');
//});

$routes->group('setting', static function ($routes) {

  $routes->group('user', static function ($routes) {
    $routes->post('save', 'Setting\User::save');
    $routes->post('datatable', 'Setting\User::datatable');
    $routes->delete('(:num)', 'Setting\User::delete/$1');
    $routes->patch('status', 'Setting\User::status');
  });
});
