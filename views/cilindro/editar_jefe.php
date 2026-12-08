<?php $this->load->view("parcial/header") ?>
<link href="<?php echo base_url("assets/css/estilo.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">

<div class="content">
    <?php $this->load->view("mensajes") ?>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card mt-4">
                    <div class="card-header card-header-primary">
                        <h4 class="card-title">Editar Cilindros de <?php echo htmlspecialchars($jefe->nombre . ' ' . $jefe->apellido) ?></h4>
                        <p class="card-category">CI: <?php echo htmlspecialchars($jefe->cedula) ?> — Modificar, agregar o quitar cilindros</p>
                    </div>
                    <div class="card-body card-compact">

                        <form action="<?php echo site_url('cilindro/editar_jefe/' . $jefe->id) ?>" method="POST" id="formEditarJefe">
                            <?= csrf_field() ?>

                            <div class="table-responsive">
                                <table class="table table-sm" id="tablaCilindros" data-empresas='<?= json_encode($empresas) ?>' data-tipos='<?= json_encode($tipos_boca) ?>' data-tamanos='<?= json_encode($tamanos) ?>'>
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
                                        <?php if (!empty($cilindros)): ?>
                                            <?php foreach ($cilindros as $c): ?>
                                            <tr class="fila-cilindro">
                                                <td>
                                                    <input type="hidden" name="cilindro_id[]" value="<?php echo $c->id ?>">
                                                    <select name="empresa[]" class="form-select form-control" required>
                                                        <option value="" disabled>Seleccione</option>
                                                        <?php foreach ($empresas as $empresa): ?>
                                                            <option value="<?= $empresa->id ?>" <?php echo $c->empresa == $empresa->id ? 'selected' : '' ?>><?= $empresa->empresa ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select name="tipo_de_boca[]" class="form-select form-control" required>
                                                        <option value="" disabled>Seleccione</option>
                                                        <?php foreach ($tipos_boca as $tipo): ?>
                                                            <option value="<?= (int)$tipo->id ?>" <?php echo $c->tipo_de_boca == $tipo->id ? 'selected' : '' ?>><?= htmlspecialchars($tipo->tipo_de_boca) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select name="tamano[]" class="form-select form-control" required>
                                                        <option value="" disabled>Seleccione</option>
                                                        <?php foreach ($tamanos as $tamano): ?>
                                                            <option value="<?= (int)$tamano->id ?>" <?php echo $c->tamano == $tamano->id ? 'selected' : '' ?>><?= htmlspecialchars($tamano->tamano) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="number" name="cantidad[]" class="form-control solo-numeros" placeholder=" " min="1" required value="<?php echo (int)$c->cantidad ?>">
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-danger btn-quitar" title="Quitar">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="text-center mb-3">
                                <button type="button" class="btn btn-sm btn-success" id="btnAgregar">
                                    <i class="fas fa-plus me-1"></i> Agregar otro cilindro
                                </button>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary float-end">
                                    <i class="fas fa-save me-1"></i> Guardar Cambios
                                </button>
                                <a href="<?php echo site_url('cilindro/listar') ?>" class="btn btn-secondary float-start">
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

<script src="<?php echo base_url("assets/js/editar_jefe_cilindro.js?v=" . APPLICATION_VERSION) ?>"></script>

<?php $this->load->view("parcial/footer") ?>
