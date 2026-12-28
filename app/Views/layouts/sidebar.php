<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?= base_url('dashboard') ?>" class="brand-link">
        <img src="<?= base_url('assets/img/logo_cgss_k.png') ?>" alt="Logo" class="brand-image" style="opacity: .9">
        <span class="brand-text font-weight-light">&ensp;</span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <li class="nav-header">MÓDULOS PRINCIPALES</li>

                <li class="nav-item">
                    <a href="<?= base_url('dashboard') ?>" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <?php if (session()->get('user_idrol') == "1"): ?>
                    <li class="nav-item">
                        <a href="<?= base_url('marketing') ?>" class="nav-link">
                            <i class="nav-icon fas bi-grid-1x2-fill"></i>
                            <p>Marketing</p>
                        </a>
                    </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-shopping-cart"></i>
                        <p>Ventas<i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <?php if (session()->get('user_idproyecto') == "1"): ?>
                            <li class="nav-item">
                                <a href="<?= base_url('ventas/ventas') ?>" class="nav-link">
                                    <i class="nav-icon fas fa-tag"></i>
                                    <p>Ventas producto</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('ventas/equipo') ?>" class="nav-link">
                                    <i class="nav-icon fas fa-mobile-alt"></i>
                                    <p>Ventas Equipo</p>
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if (session()->get('user_idproyecto') == "3"): ?>
                            <li class="nav-item">
                                <a href="<?= base_url('claro/ventasClaro') ?>" class="nav-link">
                                    <i class="nav-icon fas fa-tag"></i>
                                    <p>Ventas claro</p>
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if (session()->get('user_idrol') != "5"): ?>
                            <li class="nav-item">
                                <a href="<?= base_url('importar/ventas') ?>" class="nav-link">
                                    <i class="nav-icon fas fa-file-upload"></i>
                                    <p>Importar actualización</p>
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php if (session()->get('user_idproyecto') == "2"): ?>
                            <li class="nav-item">
                                <a href="<?= base_url('ventas/vodafone') ?>" class="nav-link">
                                    <i class="nav-icon fas fa-tag"></i>
                                    <p>Ventas Vodafone</p>
                                </a>
                            </li>
                        <?php endif; ?>

                    </ul>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('producto') ?>" class="nav-link">
                        <i class="nav-icon fas fa-box"></i>
                        <p>Productos</p>
                    </a>
                </li>
                <li class="nav-item">
                    <?php if (session()->get('user_idrol') == "1" || session()->get('user_idrol') == "2" || session()->get('user_idrol') == "7"): ?>
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-file-medical-alt"></i>
                            <p>Reportes<i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <?php if (session()->get('user_idrol') == "1" || session()->get('user_idrol') == "2" || session()->get('user_idrol') == "7"): ?>
                                <li class="nav-item">
                                    <a href="<?= base_url('reportes/ventas') ?>" class="nav-link">
                                        <i class="nav-icon fas fa-file-alt"></i>
                                        <p>Generar reportes</p>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if (session()->get('user_idrol') == "1" || session()->get('user_idrol') == "2"): ?>
                                <li class="nav-item">
                                    <a href="<?= base_url('reportes/pbi') ?>" class="nav-link">
                                        <i class="nav-icon fas fa-chart-bar"></i>
                                        <p>Reporte power BI</p>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if (session()->get('user_idrol') == "1"): ?>
                                <li class="nav-item">
                                    <a href="<?= base_url('leads') ?>" class="nav-link">
                                        <i class="nav-icon fas bi-graph-up-arrow"></i>
                                        <p>Meta Ads</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('reportes/diario') ?>" class="nav-link">
                                        <i class="nav-icon fas bi-calendar-day"></i>
                                        <p>Resumen diario</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('reportes/semanal') ?>" class="nav-link">
                                        <i class="nav-icon fas bi-calendar-week"></i>
                                        <p>Resumen semanal</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('reportes/mensual') ?>" class="nav-link">
                                        <i class="nav-icon fas bi-calendar-month"></i>
                                        <p>Resumen mensual</p>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                </li>
            <?php endif; ?>
            <?php if (session()->get('user_idrol') == "1"): ?>
                <li class="nav-header">SISTEMA</li>
                <li class="nav-item">
                    <a href="<?= base_url('configuracion/usuario') ?>" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Usuarios</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-cog"></i>
                        <p>
                            Configuración
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('configuracion/proyecto') ?>" class="nav-link">
                                <i class="nav-icon fas fas fa-project-diagram"></i>
                                <p>Proyecto</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('configuracion/campana') ?>" class="nav-link">
                                <i class="nav-icon fas fa-bullhorn"></i>
                                <p>Campaña</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('configuracion/rol') ?>" class="nav-link">
                                <i class="nav-icon fas fa-user-shield"></i>
                                <p>
                                    <table>Rol</table>
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('configuracion/meta') ?>" class="nav-link">
                                <i class="nav-icon fas fa-bullseye"></i>
                                <p>Metas</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('leads/metaAdsCuentas') ?>" class="nav-link">
                                <i class="nav-icon bi bi-megaphone-fill"></i>
                                <p>Cuentas meta</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('producto/categoria') ?>" class="nav-link">
                                <i class="nav-icon fas bi-collection-fill"></i>
                                <p>Categoría producto</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('producto/tipo') ?>" class="nav-link">
                                <i class="nav-icon fas bi-collection-fill"></i>
                                <p>Tipo producto</p>
                            </a>
                        </li>
                    </ul>
                </li>
            <?php endif; ?>
            <?php if (in_array((string)session()->get('user_idrol'), ['1', '2', '7'], true)): ?>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-clipboard-check"></i>
                        <p>
                            Auditoría Calidad
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('matriz-calidad') ?>" class="nav-link">
                                <i class="nav-icon fas fa-sliders-h"></i>
                                <p>Parametrizar matriz</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('auditorias') ?>" class="nav-link">
                                <i class="nav-icon fas fa-chart-pie"></i>
                                <p>Panel de calidad</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('auditorias/nueva') ?>" class="nav-link">
                                <i class="nav-icon fas fa-plus-circle"></i>
                                <p>Nueva auditoría</p>
                            </a>
                        </li>
                    </ul>
                </li>
            <?php endif; ?>
            <li class="nav-item">
                <a href="<?= base_url('logout') ?>" class=" nav-link text-danger">
                    <i class="nav-icon fas fa-sign-out-alt"></i>
                    <p>Cerrar Sesión</p>
                </a>
            </li>
            </ul>
        </nav>
    </div>
</aside>