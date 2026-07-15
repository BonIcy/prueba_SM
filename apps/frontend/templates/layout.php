<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
  <head> // datatabless
    <link rel="stylesheet"
    href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <?php include_http_metas() ?>
    <?php include_metas() ?>
    <?php include_title() ?>
    <link rel="shortcut icon" href="/favicon.ico" />
    <?php include_stylesheets() ?>
    <?php include_javascripts() ?>
  </head>
  <body>

  <nav class="navbar navbar-expand-lg navbar-dark custom-navbar shadow">

      <div class="container">

          <a class="navbar-brand fw-bold"
            href="<?php echo url_for('panel/index') ?>">

              🏥 Aplicativo Médico

          </a>

          <button
              class="navbar-toggler"
              type="button"
              data-bs-toggle="collapse"
              data-bs-target="#menu">

              <span class="navbar-toggler-icon"></span>

          </button>

          <div class="collapse navbar-collapse" id="menu">

              <?php if($sf_user->isAuthenticated()): ?>

                  <ul class="navbar-nav me-auto">

                      <li class="nav-item">

                          <a class="nav-link"
                            href="<?php echo url_for('panel/index') ?>">

                              Panel

                          </a>

                      </li>

                      <li class="nav-item">

                          <a class="nav-link"
                            href="<?php echo url_for('panel/api') ?>">

                              API Rick & Morty

                          </a>

                      </li>

                  </ul>

                  <div class="d-flex align-items-center">

                      <span class="text-white me-3">

                          👤 <?php echo $sf_user->getGuardUser()->getUsername() ?>

                      </span>

                      <a
                          class="btn btn-outline-light btn-sm"
                          href="<?php echo url_for('@sf_guard_signout') ?>">

                          Cerrar sesión

                      </a>

                  </div>

              <?php else: ?>

                  <a
                      class="btn btn-success"
                      href="<?php echo url_for('@sf_guard_signin') ?>">

                      Iniciar sesión

                  </a>

              <?php endif; ?>

          </div>

      </div>

  </nav>

  <div class="container mt-4">

      <?php echo $sf_content ?>

  </div>

  </body>
</html>
