<?php $this->load->view("parcial/header") ?>
<link href="<?php echo base_url("assets/css/estilo.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">
<link href="<?php echo base_url("assets/css/material-icons.css") ?>" rel="stylesheet">

<div class="container-fluid">
    <?php $this->load->view("mensajes") ?>

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <h4 class="mt-4 mb-3" style="font-weight:600; color:#333;">
                <i class="fas fa-gear me-2"></i>Configuración
            </h4>

            <div class="config-card" style="cursor:pointer;" onclick="location.href='<?php echo site_url('configuracion/consejo') ?>'">
                <div class="config-card-header">
                    <span class="material-icons">apartment</span>
                    <h5>Consejo Comunal</h5>
                    <i class="fas fa-chevron-right ms-auto" style="color:#bbb;"></i>
                </div>
                <p class="config-card-desc">Datos del consejo comunal y logo para las cartas oficiales.</p>
            </div>

            <div class="config-card" style="cursor:pointer;" onclick="location.href='<?php echo site_url('configuracion/cilindros') ?>'">
                <div class="config-card-header">
                    <span class="material-icons">propane_tank</span>
                    <h5>Precios de Cilindros</h5>
                    <i class="fas fa-chevron-right ms-auto" style="color:#bbb;"></i>
                </div>
                <p class="config-card-desc">Administra los precios de cada tamaño de cilindro.</p>
            </div>

            <div class="config-card" style="cursor:pointer;" onclick="location.href='<?php echo site_url('configuracion/metodos') ?>'">
                <div class="config-card-header">
                    <span class="material-icons">payments</span>
                    <h5>Métodos de Pago</h5>
                    <i class="fas fa-chevron-right ms-auto" style="color:#bbb;"></i>
                </div>
                <p class="config-card-desc">Agrega o edita los métodos de pago disponibles en el sistema.</p>
            </div>

            <div class="config-card" style="cursor:pointer;" onclick="location.href='<?php echo site_url('configuracion/firmas') ?>'">
                <div class="config-card-header">
                    <span class="material-icons">draw</span>
                    <h5>Firmas y Sello</h5>
                    <i class="fas fa-chevron-right ms-auto" style="color:#bbb;"></i>
                </div>
                <p class="config-card-desc">Administra las imágenes que aparecen en las cartas oficiales.</p>
            </div>

        </div>
    </div>
</div>


<?php $this->load->view("parcial/footer") ?>