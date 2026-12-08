<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificar Código</title>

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

            <div class="heading">Verificar Código</div>

            <p style="font-size: 13px; color: #3f3f46; text-align: center; margin-top:6px; margin-bottom: 8px;">
                Se envió un código de 6 dígitos a<br>
                <strong><?php echo htmlspecialchars($correo) ?></strong>
            </p>

            <div id="countdown-box" style="text-align:center; margin-bottom:8px;">
                <span style="font-size:13px; color:#3f3f46;">Expira en: </span>
                <span id="countdown" style="font-size:18px; font-weight:bold; color:#4b0f7a;">5:00</span>
            </div>

            <form id="codigoForm" action="<?php echo site_url("recuperar/validar_codigo") ?>" method="POST">
                <?= csrf_field() ?>
                <div class="campo-ico">
                    <i class="fa-solid fa-key" aria-hidden="true"></i>
                    <input type="text" class="input solo-numeros" id="codigo" name="codigo"
                        placeholder="Código de 6 dígitos"
                        pattern="[0-9]{6}" maxlength="6" inputmode="numeric"
                        autocomplete="off" required>
                </div>

                <button type="submit" id="btnVerificar" class="login-button">Verificar</button>
            </form>

            <div id="expired-box" style="display:none; text-align:center; margin-top:15px;">
                <p style="color:#c0392b; font-size:13px; margin-bottom:10px;">El código ha expirado</p>
                <a href="<?php echo site_url("recuperar/reenviar_codigo") ?>" class="login-button" style="text-decoration:none; display:inline-block; padding:10px 20px;">Reenviar Código</a>
            </div>

            <span class="regis" style="display:block; margin-top:8px;"><a href="<?php echo site_url("login") ?>">Iniciar Sesión</a></span>
            <p class="pie-login">&copy; 2024-2026</p>
        </div>
        <script src="<?php echo base_url("assets/js/bootstrap.bundle.min.js") ?>"></script>
        <script src="<?php echo base_url("assets/js/validaciones.js?v=" . APPLICATION_VERSION) ?>"></script>
        <script src="<?php echo base_url("assets/js/seguridad_campos.js?v=" . APPLICATION_VERSION) ?>"></script>
        <script>
            var expiresAt = <?php echo $expires_at; ?>;
            var countdownEl = document.getElementById('countdown');
            var form = document.getElementById('codigoForm');
            var expiredBox = document.getElementById('expired-box');
            var countdownBox = document.getElementById('countdown-box');

            function updateCountdown() {
                var now = Math.floor(Date.now() / 1000);
                var diff = expiresAt - now;

                if (diff <= 0) {
                    countdownEl.textContent = '0:00';
                    countdownEl.style.color = '#c0392b';
                    form.style.display = 'none';
                    countdownBox.style.display = 'none';
                    expiredBox.style.display = 'block';
                    return;
                }

                var min = Math.floor(diff / 60);
                var sec = diff % 60;
                countdownEl.textContent = min + ':' + (sec < 10 ? '0' : '') + sec;

                if (diff <= 60) {
                    countdownEl.style.color = '#c0392b';
                }

                setTimeout(updateCountdown, 1000);
            }

            updateCountdown();
        </script>
    </main>
</body>

</html>
