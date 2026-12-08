<?php $this->load->view("parcial/header") ?>
<link href="<?php echo base_url("assets/css/estilo.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">
<link href="<?php echo base_url("assets/css/material-icons.css") ?>" rel="stylesheet">

<div class="container-fluid">
    <?php $this->load->view("mensajes") ?>

    <div class="row justify-content-center">
        <div class="col-lg-6">

            <div class="mt-4 mb-3">
                <a href="<?php echo site_url('configuracion/cilindros') ?>" style="text-decoration:none; color:#777; font-size:.85rem;">
                    <i class="fas fa-arrow-left me-1"></i> Volver
                </a>
            </div>

            <div class="config-card">
                <div class="config-card-header">
                    <span class="material-icons">edit</span>
                    <h5>Editar Tamaño</h5>
                </div>
                <p class="config-card-desc">Modifica el nombre y precio del tamaño de bombona.</p>
                <div class="config-card-body">
                    <form action="<?php echo site_url("configuracion/save/" . @$Ajuste->id) ?>" method="POST">
                        <?= csrf_field() ?>

                        <div class="form-group bmd-form-group <?= !empty(@$Ajuste->tamano)?'is-filled':'' ?>">
                            <input type="text" name="tamano" maxlength="10"
                                value="<?= @$Ajuste->tamano ?>" class="form-control solo-letras" placeholder=" " required>
                            <label class="bmd-label-floating">Tamaño</label>
                        </div>

                        <div class="form-group bmd-form-group <?= !empty(@$Ajuste->precio)?'is-filled':'' ?>">
                            <input type="number" name="precio" step="0.01" min="0.01"
                                value="<?= @$Ajuste->precio ?>" class="form-control" placeholder=" " required>
                            <label class="bmd-label-floating">Precio (Bs.)</label>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="<?php echo site_url('configuracion/cilindros') ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Actualizar</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>


<?php $this->load->view("parcial/footer") ?>
