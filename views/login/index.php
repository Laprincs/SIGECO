<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGECO</title>

    <link href="<?php echo base_url("assets/css/login.css?v=" . @filemtime(FCPATH . "assets/css/login.css")) ?>" rel="stylesheet">
    <link href="<?php echo base_url("assets/css/fontawesome.min.css") ?>" rel="stylesheet">
    <link href="<?php echo base_url("assets/css/personalizado.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">

</head>

<body class="body login-page">

    <main class="form-signin w-50 m-auto">

        <div>
            <?php $this->load->view("mensajes") ?>
        </div>
        <div class="container">

            <!-- Casita dentro del badge tipo squircle (círculo medio cuadrado) -->
            <div class="logo-badge">
                <img class="casa-recorte" src="<?php echo base_url("assets/img/casita.png?v=" . @filemtime(FCPATH . "assets/img/casita.png")) ?>" alt="Logo SIGECO">
            </div>
            <div class="heading">Iniciar Sesión</div>
            <div class="bienvenida-chica">Bienvenido a SIGECO</div>

            <form action="<?php echo site_url("login/iniciar_sesion") ?>" method="POST">
                <?= csrf_field() ?>

                <div class="campo-ico">
                    <i class="fa-solid fa-user" aria-hidden="true"></i>
                    <input required=" " class="input" type="text" name="username" id="username" maxlength="20"
                        placeholder="Usuario">
                </div>
                <div class="campo-ico">
                    <i class="fa-solid fa-lock" aria-hidden="true"></i>
                    <input required=" " class="input" type="password" name="password" id="password" maxlength="16"
                        placeholder="Contraseña">
                    <i class="fa-regular fa-eye" id="togglePassword"
                       style="position:absolute; right:30px; top:52%; transform:translateY(-50%); cursor:pointer; color:#4b0f7a; font-size:16px;"
                       onclick="togglePass()"></i>
                </div>

                <span class="regis"><a href="<?php echo site_url("recuperar") ?>">¿Olvidó su Contraseña?</a></span>
                <input class="login-button" type="submit" value="Iniciar Sesión">
                <p class="pie-login">&copy; 2024-2026</p>

            </form>

        </div>
        <script src="<?php echo base_url("assets/js/bootstrap.bundle.min.js") ?>"></script>
        <script src="<?php echo base_url("assets/js/validaciones.js?v=" . APPLICATION_VERSION) ?>"></script>
        <script src="<?php echo base_url("assets/js/seguridad_campos.js?v=" . APPLICATION_VERSION) ?>"></script>
        <script src="<?php echo base_url("assets/js/login.js?v=" . APPLICATION_VERSION) ?>"></script>
    </main>
</body>

</html>
