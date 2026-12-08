<?php $this->load->view("parcial/header") ?>
<link href="<?php echo base_url("assets/css/estilo.css?v=12" . APPLICATION_VERSION) ?>" rel="stylesheet">

<!-- Cargar Material Icons -->
<link href="<?php echo base_url("assets/css/material-icons.css") ?>" rel="stylesheet">


<div class="container-fluid">
    <div class="row justify-content-center">
        <?php $this->load->view("mensajes") ?>

        <div class="col-lg-12">
            <div class="card mt-4">
                <!-- Header morado como los formularios, centrado -->
                <div class="card-header card-header-primary text-center">
                    <span class="material-icons me-2" style="vertical-align: middle;">badge</span>
                    <div style="display:inline-block; vertical-align:middle;">
                        <h4 class="card-title mb-0">Lista de Jefes</h4>
                        <p class="card-category mb-0">Gestión de jefes de familia</p>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="tabla" class="table mb-0">
                            <thead>
                                <tr>
                                    <th>Cédula</th>
                                    <th>Nombres</th>
                                    <th>Apellidos</th>
                                    <th>Fecha de Nacimiento</th>
                                    <th>Teléfono</th>
                                    <th>Correo</th>
                                    <th>Calle</th>
                                    <th>Líder</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($all_users as $jefe) { ?>
                                <tr>
                                    <td><?php echo e($jefe->cedula) ?></td>
                                    <td><?php echo e($jefe->nombre) ?></td>
                                    <td><?php echo e($jefe->apellido) ?></td>
                                    <td><?php echo $jefe->fecha_de_nacimiento ?></td>
                                    <td><?php echo e($jefe->telefono) ?></td>
                                    <td><?php echo e($jefe->correo) ?></td>
                                    <td><?php echo e($jefe->nombre_calle) ?></td>
                                    <td><?php echo $jefe->lider_de_calle == 0 ? 'No' : 'Sí' ?></td>
                                    <td class="text-center">
                                        <!-- Icono de editar en morado -->
                                        <a href="<?php echo site_url("jefe/edit/" . $jefe->id) ?>"
                                            style="color:#9c27b0;">
                                            <i class="fas fa-edit me-2"></i>

                                        </a>
                                        <!-- Icono de eliminar en rojo -->
                                        <a href="<?php echo site_url("jefe/eliminar/" . $jefe->id) ?>"
                                            style="color:#e53935;"
                                            onclick="return confirm('¿Seguro que deseas eliminar este jefe?')">
                                            <i class="fas fa-trash me-2"></i>

                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer text-muted text-center">
                    Total de Jefes: <?php echo count($all_users); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("parcial/footer") ?>