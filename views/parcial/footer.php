</div> <!-- cierre content-wrapper -->

<footer>
    <p class="mt-2 mb-0 text-center">&copy; 2024-2026 Vanessa Oca &mdash; SIGECO. Todos los derechos reservados.</p>
</footer>

</main> <!-- cierre content-area -->

</div> <!-- cierre app-container -->

<!-- MODAL INACTIVIDAD -->
<div id="modalInactividad" data-cerrar-url="<?= site_url('user/cerrar_sesion_inactividad') ?>"
    data-activar-url="<?= site_url('user/activar_sesion') ?>"
    style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
    <div
        style="background:#fff; border-radius:12px; padding:30px 40px; text-align:center; box-shadow:0 8px 30px rgba(0,0,0,0.3); max-width:400px;">
        <i class="fas fa-clock" style="font-size:40px; color:#e74c3c; margin-bottom:10px;"></i>
        <h4 style="color:#333; margin-bottom:8px;">Sesión por expirar</h4>
        <p style="color:#666; font-size:14px; margin-bottom:15px;">Tu sesión se cerrará por inactividad en <strong
                id="segundosRestantes" style="color:#e74c3c; font-size:20px;">10</strong> segundos.</p>
        <button id="btnExtender" class="btn btn-filtrar" style="padding:10px 30px; font-size:14px;">
            <i class="fas fa-redo me-1"></i> Extender Sesión
        </button>
    </div>
</div>

<span id="dtLangUrl" data-url="<?= base_url('assets/language/es-MX.json') ?>" style="display:none"></span>

<script src="<?php echo base_url("assets/js/validaciones.js?v=" . APPLICATION_VERSION) ?>"></script>
<script src="<?php echo base_url("assets/js/seguridad_campos.js?v=" . APPLICATION_VERSION) ?>"></script>
<script src="<?= base_url('assets/js/visualizar.js?v=1.0.4') ?>"></script>
<script src="<?php echo base_url("assets/js/inactividad.js?v=" . APPLICATION_VERSION) ?>"></script>

</body>

</html>