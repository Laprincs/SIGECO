<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña</title>

    <link href="<?php echo base_url("assets/css/login.css?v=" . @filemtime(FCPATH . "assets/css/login.css")) ?>" rel="stylesheet">
    <link href="<?php echo base_url("assets/css/fontawesome.min.css") ?>" rel="stylesheet">

    <style>
        .metodo-opcion {
            display: block;
            width: 100%;
            padding: 9px;
            margin-bottom: 8px;
            border: 2px solid #c7bcf1;
            border-radius: 14px;
            background: #f3effd;
            color: #4b0f7a;
            font-family: "Segoe UI", Helvetica, Arial, sans-serif;
            font-size: 14px;
            font-weight: bold;
            text-align: center;
            cursor: pointer;
            transition: all .2s;
        }
        .metodo-opcion:hover {
            background: #4b0f7a;
            color: #fff;
        }
        .metodo-opcion i {
            font-size: 20px;
            display: block;
            margin-bottom: 4px;
        }
        .metodo-opcion small {
            display: block;
            font-weight: normal;
            font-size: 11px;
            margin-top: 2px;
            color: #63606f;
        }
        .metodo-opcion:hover small { color: #ddd; }
    </style>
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

            <div class="heading">Verificar Identidad</div>

            <p style="font-size: 13px; color: #3f3f46; text-align: center; margin-top:6px; margin-bottom: 8px;">
                Seleccione cómo desea verificar su identidad
            </p>

            <form action="<?php echo site_url("recuperar/elegir_preguntas") ?>" method="POST">
                <?= csrf_field() ?>
                <button type="submit" class="metodo-opcion">
                    <i class="fas fa-question-circle"></i>
                    Preguntas de seguridad
                    <small>Responda las preguntas que configuró en su cuenta</small>
                </button>
            </form>

            <form action="<?php echo site_url("recuperar/elegir_correo") ?>" method="POST">
                <?= csrf_field() ?>
                <button type="submit" class="metodo-opcion">
                    <i class="fas fa-envelope"></i>
                    Código por correo electrónico
                    <small>Le enviaremos un código de 6 dígitos a su correo</small>
                </button>
            </form>

            <span class="regis" style="display:block; margin-top:8px;"><a href="<?php echo site_url("login") ?>">Iniciar Sesión</a></span>
            <p class="pie-login">&copy; 2024-2026</p>
        </div>
    </main>
    <script src="<?php echo base_url("assets/js/validaciones.js?v=" . APPLICATION_VERSION) ?>"></script>
    <script src="<?php echo base_url("assets/js/seguridad_campos.js?v=" . APPLICATION_VERSION) ?>"></script>
</body>

</html>
