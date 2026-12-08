<?php $this->load->view("parcial/header") ?>
<link href="<?php echo base_url("assets/css/estilo.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">
<link href="<?php echo base_url("assets/css/material-icons.css") ?>" rel="stylesheet">

<div class="container-fluid">
    <?php $this->load->view("mensajes") ?>

    <div class="row justify-content-center">
        <div class="col-lg-6">

            <div class="mt-4 mb-3">
                <a href="<?php echo site_url('configuracion/metodos') ?>" style="text-decoration:none; color:#777; font-size:.85rem;">
                    <i class="fas fa-arrow-left me-1"></i> Volver
                </a>
            </div>

            <div class="config-card">
                <div class="config-card-header">
                    <span class="material-icons">add_circle</span>
                    <h5>Agregar Método de Pago</h5>
                </div>
                <p class="config-card-desc">Registra un nuevo método de pago disponible.</p>
                <div class="config-card-body">
                    <form action="<?php echo site_url("configuracion/agregar_metodo/" . @$Ajuste->id) ?>" method="POST">
                        <?= csrf_field() ?>

                        <div class="form-group bmd-form-group <?= !empty(@$Ajuste->metodo_pago)?'is-filled':'' ?>">
                            <input type="text" name="metodo_pago" maxlength="50"
                                value="<?= @$Ajuste->metodo_pago ?>" class="form-control" placeholder=" " required>
                            <label class="bmd-label-floating">Método de Pago</label>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="<?php echo site_url('configuracion/metodos') ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Registrar</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>


<?php $this->load->view("parcial/footer") ?>