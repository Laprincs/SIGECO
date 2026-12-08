<?php $this->load->view("parcial/header") ?>
<link href="<?php echo base_url("assets/css/estilo.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">
<link href="<?php echo base_url("assets/css/material-icons.css") ?>" rel="stylesheet">

<div class="container-fluid">
    <?php $this->load->view("mensajes") ?>

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="mt-2 mb-2">
                <a href="<?php echo site_url('configuracion/index') ?>" style="text-decoration:none; color:#777; font-size:.85rem;">
                    <i class="fas fa-arrow-left me-1"></i> Volver
                </a>
            </div>

            <div class="config-card">
                <div class="config-card-header">
                    <span class="material-icons">draw</span>
                    <h5>Firmas y Sello</h5>
                </div>
                <p class="config-card-desc">Administra las imágenes que aparecen en las cartas oficiales y el cargo que se imprime debajo de cada firma.</p>
                <div class="config-card-body">
                    <div class="row g-2">
                        <!-- Firma 1 -->
                        <div class="col-md-4">
                            <div class="firma-card">
                                <div class="firma-card-img">
                                    <img src="<?php echo base_url($firmas['firma1']) ?>?v=<?php echo time() ?>" alt="Firma 1">
                                </div>
                                <div class="firma-card-body">
                                    <h6>Firma 1</h6>
                                    <form action="<?php echo site_url('configuracion/save_cargos') ?>" method="POST" class="d-flex gap-1 mb-2">
                                        <?= csrf_field() ?>
                                        <input type="text" name="cargo1" class="form-control form-control-sm"
                                               value="<?php echo htmlspecialchars($firmas['cargo1'], ENT_QUOTES, 'UTF-8') ?>"
                                               maxlength="60" required aria-label="Cargo de la firma 1"
                                               style="font-size:.78rem;" title="Cargo que se imprime bajo la firma 1">
                                        <button type="submit" class="btn btn-sm btn-primary" style="padding:2px 8px;" title="Guardar cargo"><i class="fas fa-save"></i></button>
                                    </form>
                                    <form action="<?php echo site_url('configuracion/upload_firma') ?>" method="POST" enctype="multipart/form-data" class="d-flex gap-1 mb-2">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="tipo" value="firma1">
                                        <input type="file" name="imagen" accept="image/*" class="form-control form-control-sm" required style="font-size:.78rem;">
                                        <button type="submit" class="btn btn-sm btn-primary" style="padding:2px 8px;"><i class="fas fa-upload"></i></button>
                                    </form>
                                    <form action="<?php echo site_url('configuracion/delete_firma') ?>" method="POST" onsubmit="return confirm('¿Restablecer esta firma?')">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="tipo" value="firma1">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary w-100" style="font-size:.78rem;"><i class="fas fa-undo me-1"></i>Restablecer</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Sello -->
                        <div class="col-md-4">
                            <div class="firma-card">
                                <div class="firma-card-img">
                                    <img src="<?php echo base_url($firmas['sello']) ?>?v=<?php echo time() ?>" alt="Sello">
                                </div>
                                <div class="firma-card-body">
                                    <h6>Sello - Consejo Comunal</h6>
                                    <form action="<?php echo site_url('configuracion/upload_firma') ?>" method="POST" enctype="multipart/form-data" class="d-flex gap-1 mb-2">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="tipo" value="sello">
                                        <input type="file" name="imagen" accept="image/*" class="form-control form-control-sm" required style="font-size:.78rem;">
                                        <button type="submit" class="btn btn-sm btn-primary" style="padding:2px 8px;"><i class="fas fa-upload"></i></button>
                                    </form>
                                    <form action="<?php echo site_url('configuracion/delete_firma') ?>" method="POST" onsubmit="return confirm('¿Restablecer el sello?')">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="tipo" value="sello">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary w-100" style="font-size:.78rem;"><i class="fas fa-undo me-1"></i>Restablecer</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Firma 2 -->
                        <div class="col-md-4">
                            <div class="firma-card">
                                <div class="firma-card-img">
                                    <img src="<?php echo base_url($firmas['firma2']) ?>?v=<?php echo time() ?>" alt="Firma 2">
                                </div>
                                <div class="firma-card-body">
                                    <h6>Firma 2</h6>
                                    <form action="<?php echo site_url('configuracion/save_cargos') ?>" method="POST" class="d-flex gap-1 mb-2">
                                        <?= csrf_field() ?>
                                        <input type="text" name="cargo2" class="form-control form-control-sm"
                                               value="<?php echo htmlspecialchars($firmas['cargo2'], ENT_QUOTES, 'UTF-8') ?>"
                                               maxlength="60" required aria-label="Cargo de la firma 2"
                                               style="font-size:.78rem;" title="Cargo que se imprime bajo la firma 2">
                                        <button type="submit" class="btn btn-sm btn-primary" style="padding:2px 8px;" title="Guardar cargo"><i class="fas fa-save"></i></button>
                                    </form>
                                    <form action="<?php echo site_url('configuracion/upload_firma') ?>" method="POST" enctype="multipart/form-data" class="d-flex gap-1 mb-2">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="tipo" value="firma2">
                                        <input type="file" name="imagen" accept="image/*" class="form-control form-control-sm" required style="font-size:.78rem;">
                                        <button type="submit" class="btn btn-sm btn-primary" style="padding:2px 8px;"><i class="fas fa-upload"></i></button>
                                    </form>
                                    <form action="<?php echo site_url('configuracion/delete_firma') ?>" method="POST" onsubmit="return confirm('¿Restablecer esta firma?')">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="tipo" value="firma2">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary w-100" style="font-size:.78rem;"><i class="fas fa-undo me-1"></i>Restablecer</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


<?php $this->load->view("parcial/footer") ?>