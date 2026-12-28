<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <base href="<?php echo base_url(); ?>" />
  <title>REVIX IA</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
  <!-- Vendors style -->
  <!-- Sweet Alert 2 -->
  <link rel="stylesheet" href="assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">

  <!-- Theme style -->
  <link rel="stylesheet" href="assets/css/adminlte.min.css">
  <!-- Custom style -->
  <link rel="stylesheet" href="assets/css/custom.css">
  <!-- Current Custom Page CSS -->

</head>

<body class="hold-transition sidebar-mini">
  <div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
      <!-- Left navbar links -->
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>

        <!-- Populate top menus -->

        <li class="nav-item d-none d-sm-inline-block">

        </li>

      </ul>

      <!-- Right navbar links -->
      <ul class="navbar-nav ml-auto">
        <!-- Navbar Search -->
        <!--<li class="nav-item">
          <a class="nav-link" data-widget="navbar-search" href="#" role="button">
            <i class="fas fa-search"></i>
          </a>
          <div class="navbar-search-block">
            <form class="form-inline">
              <div class="input-group input-group-sm">
                <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
                <div class="input-group-append">
                  <button class="btn btn-navbar" type="submit">
                    <i class="fas fa-search"></i>
                  </button>
                  <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
              </div>
            </form>
          </div>
        </li>-->

        <!-- Notifications Dropdown Menu -->
        <li class="nav-item dropdown">
          <a class="nav-link" data-toggle="dropdown" href="#">
            <i class="far fa-bell"></i>
            <span class="badge badge-warning navbar-badge"></span>
          </a>
          <!--<div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
            <span class="dropdown-header">15 Notifications</span>
            <div class="dropdown-divider"></div>
            <a href="#" class="dropdown-item">
              <i class="fas fa-envelope mr-2"></i> 4 new messages
              <span class="float-right text-muted text-sm">3 mins</span>
            </a>
            <div class="dropdown-divider"></div>
            <a href="#" class="dropdown-item">
              <i class="fas fa-file mr-2"></i> 3 new reports
              <span class="float-right text-muted text-sm">2 days</span>
            </a>
            <div class="dropdown-divider"></div>
            <a href="#" class="dropdown-item dropdown-footer">See All Notifications</a>
          </div>-->
        </li>
        <li class="nav-item">
          <a class="nav-link" data-widget="fullscreen" href="<?= current_url() ?>/#" role="button">
            <i class="fas fa-expand-arrows-alt"></i>
          </a>
        </li>
        <!--begin::User Menu Dropdown-->
        <li class="nav-item dropdown user-menu">
          <a href="#" class="nav-link" data-toggle="dropdown">

            <?php

            $proyecto = session()->get('user_idproyecto');

            $logo = match ($proyecto) {
              "1" => 'assets/img/campaigns/WOM_logo.png',
              "2" => 'assets/img/campaigns/Vodafone_logo.png',
              "3" => 'assets/img/campaigns/Claro_logo.png',
              default => 'assets/img/user-default.png'
            };

            ?>
            <img src="<?= base_url($logo) ?>"
              class="user-image rounded-circle shadow"
              alt="User Image" />
            <span class="d-none d-md-inline"><?= session()->get('user_nombre') ?? 'n/a' ?></span>
          </a>
          <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
            <!--begin::User Image-->
            <li class="user-header text-bg-primary" style="height: 192px !important;">
              <img
                src="<?= (session()->get('user_nombre') != "") ? 'assets/img/user-default.png' : 'assets/img/user-default.png' ?>"
                class="rounded-circle shadow"
                alt="User Image" />
              <p>
                <?= session()->get('user_nombre') ?? 'n/a' ?>
                </br>
                <?php if (session()->get('user_idrol') == "1"): ?>
                  <span class="badge badge-success">Panel Administrativo</span>
                <?php else: ?>
                  <?php if (session()->get('user_idproyecto') == "1"): ?>
                    <span class="badge badge-info" style="background-color: #5A2583;">Panel de <?= session()->get('user_rol') ?? 'n/a' ?> - <?= session()->get('user_proyecto') ?? 'n/a' ?></span>
                  <?php endif; ?>
                  <?php if (session()->get('user_idproyecto') == "2"): ?>
                    <span class="badge badge-info" style="background-color: #E60000;">Panel de <?= session()->get('user_rol') ?? 'n/a' ?> - <?= session()->get('user_proyecto') ?? 'n/a' ?></span>
                  <?php endif; ?>
                  <?php if (session()->get('user_idproyecto') == "3"): ?>
                    <span class="badge badge-info" style="background-color: #9D141F;">Panel de <?= session()->get('user_rol') ?? 'n/a' ?> - <?= session()->get('user_proyecto') ?? 'n/a' ?></span>
                  <?php endif; ?>
                <?php endif; ?>
              </p>
            </li>
            <!--end::User Image-->
            <?php if (session()->get('user_idrol') == "1"): ?>
              <li class="user-body">
                <div class="row">
                  <div class="col-12 text-center" onclick="event.stopPropagation()">
                    <label class="small fw-bold">Campaña: </label>
                    <select class="form-control form-select-sm" onchange="cambiarLaCampana(this.value)">
                      <option value="1" <?= (session()->get('user_idproyecto') == '1') ? 'selected' : '' ?>>WOM</option>
                      <option value="3" <?= (session()->get('user_idproyecto') == '3') ? 'selected' : '' ?>>Claro</option>
                    </select>
                  </div>
                </div>
              </li>
            <?php endif; ?>
            <!--begin::Menu Footer-->
            <li class="user-footer">
              <a href="<?= base_url('logout') ?>" class="btn btn-default btn-flat float-end">Cerrar sesión </a>
            </li>
            <!--end::Menu Footer-->
          </ul>
        </li>
      </ul>
    </nav>

    <?= $this->section('scripts') ?>
    <script>
      function cambiarLaCampana(valor) {
        if (!valor) return;
        $.post('<?= base_url("configuracion/usuario/cambiarCampana") ?>', {
          campana: valor
        }, function() {
          location.reload();
        });
      };
    </script>

    <!-- /.navbar -->