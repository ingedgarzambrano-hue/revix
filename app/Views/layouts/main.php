<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?? 'REVIX IA' ?></title>
    <link rel="shortcut icon" type="image/x-icon" href="<?= base_url('favicon.ico') ?>?v=3">
    <link rel="icon" type="image/png" href="<?= base_url('assets/img/favicon-compgenioss-150x150.png') ?>">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/adminlte.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/plugins/tempusdominus-bootstrap-4.min.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <?= $this->renderSection('styles') ?>
</head>

<body class="hold-transition sidebar-mini sidebar-collapse">
    <div class="wrapper">

        <?= $this->include('template/blank/header') ?>

        <?= $this->include('layouts/sidebar') ?>

        <div class="content-wrapper">
            <section class="content">
                <div class="container-fluid">
                    <?= $this->renderSection('content') ?>
                </div>
            </section>
        </div>

        <?= $this->include('template/blank/footer') ?>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?= base_url('assets/js/adminlte.min.js') ?>"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta2/dist/js/adminlte.min.js"></script>
    <script src="<?= base_url('assets/plugins/moment/moment.min.js') ?>"></script>
    <script src="<?= base_url('assets/plugins/tempusdominus-bootstrap-4/tempusdominus-bootstrap-4.min.js') ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/fireworks-js@2.10.7/dist/index.umd.js"></script>

    <?= $this->renderSection('scripts') ?>

    <script>
        $(document).ready(function() {
            $('[data-widget="pushmenu"]').PushMenu();
        });
        $(document).on('click', '[data-widget="fullscreen"]', function(e) {
            e.preventDefault();
        });
        $(document).ajaxError(function(event, jqxhr) {
            if (jqxhr.status === 401 || jqxhr.status === 403) {
                mostrarSesionExpirada();
            }
        });

        function mostrarSesionExpirada() {
            if (window.sesionExpiradaMostrada) return;
            window.sesionExpiradaMostrada = true;

            Swal.fire({
                icon: 'warning',
                title: 'Sesión expirada',
                text: 'Tu sesión ha caducado',
                allowOutsideClick: false
            }).then(() => {
                window.location.href = "'/'";
            });
        }
        
    </script>

</body>

</html>