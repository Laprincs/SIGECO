<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema en Mantenimiento - SIGECO</title>
    <link href="<?php echo base_url("assets/css/login.css") ?>" rel="stylesheet">
    <link href="<?php echo base_url("assets/css/fontawesome.min.css") ?>" rel="stylesheet">
    <style>
        .mantenimiento-box {
            text-align: center;
            background: #fff;
            border-radius: 12px;
            padding: 40px 30px;
            max-width: 480px;
            margin: 80px auto;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }
        .mantenimiento-box i {
            font-size: 60px;
            color: #9B72AA;
            margin-bottom: 15px;
        }
        .mantenimiento-box h1 {
            font-size: 24px;
            color: #4A285D;
            margin-bottom: 10px;
        }
        .mantenimiento-box p {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
        }
    </style>
</head>

<body class="body">
    <div class="mantenimiento-box">
        <i class="fas fa-screwdriver-wrench"></i>
        <h1>Sistema en Mantenimiento</h1>
        <p>
            SIGECO se encuentra en mantenimiento en este momento.
            Estamos realizando trabajos de mejora y pronto volveremos a estar disponibles.
        </p>
        <p style="font-size:12px; color:#999; margin-top:20px;">
            Si necesita acceso urgente, contacte al equipo de desarrollo.
        </p>
        <a href="<?php echo site_url("user/cerrar_sesion") ?>" class="login-button" style="display:inline-block; margin-top:15px; text-decoration:none; width:100%;">
            Cerrar sesión
        </a>
    </div>
</body>

</html>
