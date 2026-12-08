<?php $this->load->view("parcial/header") ?>
<link href="<?php echo base_url("assets/css/estilo.css?v=12" . APPLICATION_VERSION) ?>" rel="stylesheet">
<link href="<?php echo base_url("assets/css/material-icons.css") ?>" rel="stylesheet">

<div class="container-fluid">
    <div class="row justify-content-center">
        <?php $this->load->view("mensajes") ?>

        <div class="col-lg-12">
            <div class="card mt-4">
                <!-- Header morado centrado -->
                <div class="card-header card-header-primary text-center">
                    <span class="material-icons me-2" style="vertical-align: middle;">people</span>
                    <div style="display:inline-block; vertical-align:middle;">
                        <h4 class="card-title mb-0">Lista de Cargas Familiares</h4>
                        <p class="card-category mb-0">
                            Gestión de cargas de Jefes de Familia

                        </p>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="tabla" class="table mb-0">
                            <thead>
                                <tr>
                                    <th>Jefe de Familia</th>
                                    <th>Cédula</th>
                                    <th>Nombres</th>
                                    <th>Apellidos</th>
                                    <th>Edad</th>
                                    <th>Parentesco</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cargas as $carga) { ?>
                                <tr>
                                    <td><?php echo e($carga->nombre_jefe) . ' ' . e($carga->apellido_jefe); ?></td>
                                    <td><?php echo e($carga->cedula) ?></td>
                                    <td><?php echo e($carga->nombre_carga) ?></td>
                                    <td><?php echo e($carga->apellido_carga) ?></td>
                                    <td><?php echo $carga->edad ?></td>
                                    <td><?php echo e($carga->parentesco) ?></td>

                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer text-muted text-center">
                    Total de Cargas Familiares: <?php echo count($cargas); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("parcial/footer") ?>