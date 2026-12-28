<!doctype html>
<html lang="es">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>REVIX IA | Recuperar Contraseña</title>
  <link rel="shortcut icon" type="image/x-icon" href="<?= base_url('favicon.ico') ?>?v=2">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
  <meta name="color-scheme" content="light dark" />
  <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
  <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
  <meta name="supported-color-schemes" content="light dark" />
  <link rel="preload" href="<?= base_url('assets/css/adminlte.css') ?>" as="style" />
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
    crossorigin="anonymous"
    media="print"
    onload="this.media='all'" />
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
    crossorigin="anonymous" />
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    crossorigin="anonymous" />
  <link rel="stylesheet" href="<?= base_url('assets/css/adminlte.css') ?>" />
</head>

<body>
  <header class="p-3 border-bottom">
    <div class="container">
      <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
        <a href="<?= base_url() ?>" class="d-flex align-items-center mb-2 mb-lg-0 text-dark text-decoration-none">
          <img src="<?= base_url('assets/img/logo-kinessik.png') ?>" alt="Logo Kinessik">
        </a>
      </div>
    </div>
  </header>

  <div class="bg-body-secondary login-page" style="background-image: url('<?= base_url('assets/img/plataformas-de-servicio-bpo-interna-marcas-kinessik.webp') ?>');background-size: cover;height: calc(100vh - 68px);">
    <div class="card card-outline card-primary">
      <div class="card-header text-center">
        <a href="<?= base_url() ?>">
          <img src="<?= base_url('assets/img/Group-cgss.png') ?>" alt="Logo" class="brand-image" style="opacity: .9">
        </a>
      </div>
      <div class="card-body">
        <p class="login-box-msg">¿Olvidaste tu contraseña? Ingresa tu correo para enviarte una nueva.</p>

        <?php if (session()->getFlashdata('error')): ?>
          <div class="alert alert-danger py-2" role="alert">
            <?= session()->getFlashdata('error') ?>
          </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
          <div class="alert alert-success py-2" role="alert">
            <?= session()->getFlashdata('success') ?>
          </div>
        <?php endif; ?>

        <form action="<?= site_url('forgot-password/send') ?>" method="post">
          <?= csrf_field() ?>
          <div class="input-group mb-3">
            <input type="email" class="form-control" name="email" placeholder="Correo electrónico" required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="bi bi-envelope"></span>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-12">
              <button type="submit" class="btn btn-primary w-100">Enviar nueva contraseña</button>
            </div>
          </div>
        </form>

        <p class="mt-3 mb-1">
          <a href="<?= site_url('login') ?>">Volver al inicio de sesión</a>
        </p>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
  <script src="<?= base_url('assets/js/adminlte.js') ?>"></script>
</body>

</html>