<?php $this->load->view("parcial/header"); ?>

<div class="content">
    <div style="max-width:600px; margin:100px auto; text-align:center; font-family:Arial,sans-serif; background:#fff; padding:40px; border-radius:15px; box-shadow:0 0 10px rgba(0,0,0,0.1);">
        <h2 style="color:#dc3545;">Acceso denegado</h2>
        <p style="color:#555; font-size:16px;">
            No tiene permisos para acceder a esta seccion.
        </p>
        <p style="margin-top:20px; font-size:14px; color:#777;">
            Sera redirigido automaticamente en <span id="countdown" data-home-url="<?= site_url('home') ?>">5</span> segundos...
        </p>
        <a href="<?php echo site_url('home'); ?>"
           style="display:inline-block; margin-top:15px; background:#a945bb; color:white; padding:10px 20px; border-radius:5px; text-decoration:none;">
            Volver al inicio
        </a>
    </div>
</div>

<script src="<?php echo base_url("assets/js/error_acceso.js?v=" . APPLICATION_VERSION) ?>"></script>

<?php $this->load->view("parcial/footer"); ?>
