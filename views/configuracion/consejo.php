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

            <!-- Datos del Consejo -->
            <div class="config-card">
                <div class="config-card-header">
                    <span class="material-icons">apartment</span>
                    <h5>Datos del Consejo Comunal</h5>
                </div>
                <p class="config-card-desc">Información que aparece en las cartas oficiales.</p>
                <div class="config-card-body">
                    <form action="<?php echo site_url('configuracion/save_consejo') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="row g-3">
                            <div class="col-md-12">
                                <div class="form-group bmd-form-group">
                                    <input type="text" name="nombre" class="form-control" placeholder=" "
                                           value="<?php echo htmlspecialchars($consejo['nombre']) ?>" required>
                                    <label class="bmd-label-floating">Nombre del Consejo Comunal</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group bmd-form-group">
                                    <input type="text" name="rif" class="form-control" placeholder=" "
                                           value="<?php echo htmlspecialchars($consejo['rif']) ?>" required>
                                    <label class="bmd-label-floating">RIF</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group bmd-form-group">
                                    <select name="parroquia" class="form-select form-control" required>
                                        <option value="" disabled
                                            <?= empty($consejo['parroquia']) ? 'selected' : '' ?>>Seleccione
                                        </option>
                                        <?php foreach ($catalogos['parroquia'] as $op): ?>
                                        <option value="<?= $op->id ?>"
                                            <?= ($consejo['parroquia'] == $op->valor) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($op->valor) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <label class="bmd-label-floating">Parroquia</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group bmd-form-group">
                                    <select name="municipio" class="form-select form-control" required>
                                        <option value="" disabled
                                            <?= empty($consejo['municipio']) ? 'selected' : '' ?>>Seleccione
                                        </option>
                                        <?php foreach ($catalogos['municipio'] as $op): ?>
                                        <option value="<?= $op->id ?>"
                                            <?= ($consejo['municipio'] == $op->valor) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($op->valor) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <label class="bmd-label-floating">Municipio</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group bmd-form-group">
                                    <select name="estado" class="form-select form-control" required>
                                        <option value="" disabled
                                            <?= empty($consejo['estado']) ? 'selected' : '' ?>>Seleccione
                                        </option>
                                        <?php foreach ($catalogos['estado'] as $op): ?>
                                        <option value="<?= $op->id ?>"
                                            <?= ($consejo['estado'] == $op->valor) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($op->valor) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <label class="bmd-label-floating">Estado</label>
                                </div>
                            </div>
                        </div>
                        <div class="text-end mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Guardar
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Logo -->
            <div class="config-card mt-3">
                <div class="config-card-header">
                    <span class="material-icons">image</span>
                    <h5>Logo del Consejo</h5>
                </div>
                <p class="config-card-desc">Imagen que aparece en las cartas oficiales.</p>
                <div class="config-card-body">
                    <div class="text-center mb-3">
                        <?php if (file_exists(FCPATH . $consejo['logo'])): ?>
                            <img src="<?php echo base_url($consejo['logo']) ?>?v=<?php echo time() ?>"
                                 alt="Logo" style="max-height:100px; object-fit:contain;">
                        <?php else: ?>
                            <p class="text-muted">No hay logo configurado</p>
                        <?php endif; ?>
                    </div>
                    <form action="<?php echo site_url('configuracion/upload_logo') ?>" method="POST" enctype="multipart/form-data" class="d-flex gap-2 mb-3">
                        <?= csrf_field() ?>
                        <input type="file" name="imagen" accept="image/*" class="form-control form-control-sm" required>
                        <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-upload me-1"></i> Subir</button>
                    </form>
                    <form action="<?php echo site_url('configuracion/delete_logo') ?>" method="POST" onsubmit="return confirm('¿Restablecer el logo a la imagen por defecto?')">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="fas fa-undo me-1"></i> Restablecer</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>


<?php $this->load->view("parcial/footer") ?>