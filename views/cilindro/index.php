<?php $this->load->view("parcial/header"); ?>

<link href="<?php echo base_url("assets/css/estilo.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">

    <div class="content">

        <?php $this->load->view("mensajes") ?>
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card mt-4">
                        <div class="card-header card-header-primary">
                            <h4 class="card-title">Registro de Cilindros de Gas</h4>
                            <p class="card-category">Asigna uno o varios cilindros a un Jefe de Familia</p>
                        </div>
                        <div class="card-body card-compact">

                            <form action="<?php echo site_url("cilindro/save") ?>" method="POST" id="formCilindro" autocomplete="off">
                                <?= csrf_field() ?>

                                <?php
                                $post_empresa = isset($empresa) ? (array)$empresa : array();
                                $post_tipos = isset($tipo_de_boca) ? (array)$tipo_de_boca : array();
                                $post_tamanos = isset($tamano) ? (array)$tamano : array();
                                $post_cantidades = isset($cantidad) ? (array)$cantidad : array();
                                $max_filas = max(1, count($post_empresa));
                                ?>

                                <!-- Jefe de Familia -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-group bmd-form-group">
                                            <select id="jefe_de_familia" name="jefe_de_familia" class="form-select form-control" required autocomplete="new-password">
                                                <option value="" disabled>Seleccione un Jefe de Familia</option>
                                                <?php foreach ($jefes as $jefe): ?>
                                                    <option value="<?= (int)$jefe->id ?>" <?= (isset($jefe_de_familia) && $jefe_de_familia == $jefe->id) ? 'selected' : '' ?>><?= htmlspecialchars($jefe->nombre ?? '') ?> <?= htmlspecialchars($jefe->apellido ?? '') ?> - <?= htmlspecialchars($jefe->cedula ?? '') ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <label for="jefe_de_familia" class="bmd-label-floating">Jefe de Familia</label>
                                        </div>
                                    </div>
                                </div>

                                <hr>

                                <!-- Tabla de cilindros -->
                                <div class="table-responsive">
                                    <table class="table table-sm" id="tablaCilindros">
                                        <thead>
                                            <tr>
                                                <th>Empresa</th>
                                                <th>Tipo de Boca</th>
                                                <th>Tamaño</th>
                                                <th>Cantidad</th>
                                                <th class="text-center" style="width:80px">Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php for ($i = 0; $i < $max_filas; $i++): ?>
                                            <tr class="fila-cilindro">
                                                <td>
                                                    <select name="empresa[]" class="form-select form-control" required>
                                                        <option value="" disabled>Seleccione</option>
                                                        <?php foreach ($empresas as $empresa): ?>
                                                            <option value="<?= $empresa->id ?>" <?= (isset($post_empresa[$i]) && $post_empresa[$i] == $empresa->id) ? 'selected' : '' ?>><?= $empresa->empresa ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select name="tipo_de_boca[]" class="form-select form-control" required>
                                                        <option value="" disabled>Seleccione</option>
                                                        <?php foreach ($tipos_boca as $tipo): ?>
                                                            <option value="<?= (int)$tipo->id ?>" <?= (isset($post_tipos[$i]) && $post_tipos[$i] == $tipo->id) ? 'selected' : '' ?>><?= htmlspecialchars($tipo->tipo_de_boca) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select name="tamano[]" class="form-select form-control" required>
                                                        <option value="" disabled>Seleccione</option>
                                                        <?php foreach ($tamanos as $tamano): ?>
                                                            <option value="<?= (int)$tamano->id ?>" <?= (isset($post_tamanos[$i]) && $post_tamanos[$i] == $tamano->id) ? 'selected' : '' ?>><?= htmlspecialchars($tamano->tamano) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="number" name="cantidad[]" class="form-control solo-numeros" placeholder=" " min="1" required value="<?= isset($post_cantidades[$i]) ? htmlspecialchars($post_cantidades[$i]) : '' ?>">
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-danger btn-quitar" title="Quitar">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <?php endfor; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="text-center mb-3">
                                    <button type="button" class="btn btn-sm btn-success" id="btnAgregar">
                                        <i class="fas fa-plus me-1"></i> Agregar otro cilindro
                                    </button>
                                </div>

                                <!-- Botón -->
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary float-end">Registrar Todos</button>
                                    <a href="<?php echo site_url('cilindro/listar') ?>" class="btn btn-secondary float-start">Volver</a>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script src="<?php echo base_url("assets/js/cilindro_form.js?v=" . APPLICATION_VERSION) ?>"></script>

<?php $this->load->view("parcial/footer") ?>
