<?php $this->load->view("parcial/header") ?>
<link href="<?php echo base_url("assets/css/estilo.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">

<div class="content">
    <?php $this->load->view("mensajes") ?>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card mt-4">
                    <div class="card-header card-header-primary text-center">
                        <h4 class="card-title">Editar Cilindro #<?php echo $cilindro->id ?></h4>
                        <p class="card-category">Modificar la información del cilindro</p>
                    </div>
                    <div class="card-body card-compact">

                        <form action="<?php echo site_url('cilindro/editar/' . $cilindro->id) ?>" method="POST" class="row g-3">
                            <?= csrf_field() ?>

                            <div class="col-md-6">
                                <div class="form-group bmd-form-group">
                                    <select id="jefe_de_familia" name="jefe_de_familia" class="form-select form-control" required>
                                        <option value="" disabled>Seleccione</option>
                                        <?php foreach ($jefes as $jefe): ?>
                                            <option value="<?= (int)$jefe->id ?>" <?php echo $cilindro->jefe_de_familia_id == $jefe->id ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($jefe->nombre ?? '') ?> <?= htmlspecialchars($jefe->apellido ?? '') ?> - <?= htmlspecialchars($jefe->cedula ?? '') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <label for="jefe_de_familia" class="bmd-label-floating">Jefe de Familia</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group bmd-form-group">
                                    <select id="empresa" name="empresa" class="form-select" required>
                                        <option value="" disabled>Seleccione</option>
                                        <?php foreach ($empresas as $empresa): ?>
                                            <option value="<?= $empresa->id ?>" <?php echo $cilindro->empresa == $empresa->id ? 'selected' : '' ?>>
                                                <?= $empresa->empresa ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <label for="empresa" class="bmd-label-floating">Empresa</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group bmd-form-group">
                                    <select id="tipo_de_boca" name="tipo_de_boca" class="form-select" required>
                                        <option value="" disabled>Seleccione</option>
                                        <?php foreach ($tipos_boca as $tipo): ?>
                                            <option value="<?= (int)$tipo->id ?>" <?php echo $cilindro->tipo_de_boca == $tipo->id ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($tipo->tipo_de_boca) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <label for="tipo_de_boca" class="bmd-label-floating">Tipo de Boca</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group bmd-form-group">
                                    <select id="tamano" name="tamano" class="form-select" required>
                                        <option value="" disabled>Seleccione</option>
                                        <?php foreach ($tamanos as $tamano): ?>
                                            <option value="<?= (int)$tamano->id ?>" <?php echo $cilindro->tamano == $tamano->id ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($tamano->tamano) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <label for="tamano" class="bmd-label-floating">Tamaño</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group bmd-form-group">
                                    <input type="number" id="cantidad" name="cantidad" class="form-control solo-numeros" placeholder=" " required value="<?php echo $cilindro->cantidad ?>">
                                    <label for="cantidad" class="bmd-label-floating">Cantidad</label>
                                </div>
                            </div>

                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Guardar Cambios
                                </button>
                                <a href="<?php echo site_url('cilindro/listar') ?>" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-1"></i> Volver
                                </a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("parcial/footer") ?>
