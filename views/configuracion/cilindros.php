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
                    <span class="material-icons">propane_tank</span>
                    <h5>Precios de Cilindros</h5>
                </div>
                <p class="config-card-desc">Administra los precios de cada tamaño de cilindro.</p>
                <div class="config-card-body">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th hidden>ID</th>
                                    <th>Tamaño</th>
                                    <th>Precio (Bs.)</th>
                                    <th style="width:90px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($all_cilindros as $cilindro): ?>
                                <tr>
                                    <td hidden><?php echo $cilindro->id ?></td>
                                    <td><?php echo $cilindro->tamano ?></td>
                                    <td><?php echo $cilindro->precio ?></td>
                                    <td>
                                        <a href="<?php echo site_url("configuracion/edit/" . $cilindro->id) ?>" style="color:#9c27b0;">
                                            <span class="material-icons" style="font-size:1.1rem;">edit</span>
                                        </a>
                                        <a href="<?php echo site_url("configuracion/delete_tamano/" . $cilindro->id) ?>"
                                           style="color:#dc3545;" onclick="return confirm('¿Eliminar este tamaño?')">
                                            <span class="material-icons" style="font-size:1.1rem;">delete</span>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


<?php $this->load->view("parcial/footer") ?>