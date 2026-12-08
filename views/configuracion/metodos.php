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

            <div class="config-card" style="padding:16px 20px;">
                <div class="config-card-header">
                    <span class="material-icons">payments</span>
                    <h5>Métodos de Pago</h5>
                </div>
                <p class="config-card-desc">Agrega o edita los métodos de pago disponibles en el sistema.</p>
                <div class="config-card-body">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th hidden>ID</th>
                                    <th>Método</th>
                                    <th style="width:90px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($all_metodos as $metodo): ?>
                                <tr>
                                    <td hidden><?php echo $metodo->id ?></td>
                                    <td><?php echo e($metodo->metodo_pago) ?></td>
                                    <td>
                                        <a href="#" style="color:#9c27b0;">
                                            <span class="material-icons" style="font-size:1.1rem;">edit</span>
                                        </a>
                                        <a href="<?php echo site_url("configuracion/delete_metodo/" . $metodo->id) ?>"
                                           style="color:#dc3545;" onclick="return confirm('¿Eliminar este método de pago?')">
                                            <span class="material-icons" style="font-size:1.1rem;">delete</span>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <a href="<?php echo site_url("configuracion/agregar") ?>" class="config-link">
                        <span><i class="fas fa-plus me-2"></i>Agregar método de pago</span>
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>


<?php $this->load->view("parcial/footer") ?>