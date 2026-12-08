<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambio de Contraseña</title>

    <link href="<?php echo base_url("assets/css/login.css?v=" . @filemtime(FCPATH . "assets/css/login.css")) ?>" rel="stylesheet">
    <link href="<?php echo base_url("assets/css/fontawesome.min.css") ?>" rel="stylesheet">


</head>

<body class="body login-page recuperar-page">
    <main class="form-signin w-50 m-auto">
        <div>
            <?php $this->load->view("mensajes") ?>
        </div>

        <div class="container card p-4">
            <div class="logo-badge">
                <img class="casa-recorte" src="<?php echo base_url("assets/img/casita.png?v=" . @filemtime(FCPATH . "assets/img/casita.png")) ?>" alt="Logo SIGECO">
            </div>

            <form action="<?php echo site_url("recuperar/update_password") ?>" method="POST">
                <?= csrf_field() ?>
                <div class="heading">Nueva Contraseña</div>

                <div class="campo-ico">
                    <i class="fa-solid fa-lock" aria-hidden="true"></i>
                    <input type="password" class="input" id="password" name="password" maxlength="16"
                        placeholder="Nueva contraseña" required>
                </div>
                <div class="campo-ico">
                    <i class="fa-solid fa-lock" aria-hidden="true"></i>
                    <input type="password" class="input" id="re_password" name="re_password" maxlength="16"
                        placeholder="Confirme su contraseña" required>
                </div>

                <button type="submit" class="login-button">Guardar</button>
                <span class="regis"><a href="<?php echo site_url("login") ?>">Iniciar Sesión</a></span>
            </form>
            <p class="pie-login">&copy; 2024-2026</p>
        </div>
        <script src="<?php echo base_url("assets/js/bootstrap.bundle.min.js") ?>"></script>
        <script src="<?php echo base_url("assets/js/validaciones.js?v=" . APPLICATION_VERSION) ?>"></script>
        <script src="<?php echo base_url("assets/js/seguridad_campos.js?v=" . APPLICATION_VERSION) ?>"></script>
    </main>
</body>

</html>
