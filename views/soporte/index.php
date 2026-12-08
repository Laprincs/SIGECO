<?php $this->load->view("parcial/header") ?>
<link href="<?php echo base_url("assets/css/estilo.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">

<div class="content">
    <?php $this->load->view("mensajes") ?>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card mt-4" style="margin-top: 70px !important;">
                    <div class="card-header card-header-primary">
                        <h4 class="card-title"><i class="fas fa-headset me-2"></i>Soporte Técnico</h4>
                        <p class="card-category">Envíanos tu consulta o reporte de incidencia</p>
                    </div>
                    <div class="card-body">

                        <form action="<?php echo site_url('soporte/enviar') ?>" method="POST">
                            <?= csrf_field() ?>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <div class="form-group bmd-form-group">
                                        <input type="text" class="form-control" name="nombre" value="<?php echo htmlspecialchars(($user_info->nombre ?? '') . ' ' . ($user_info->apellido ?? '')) ?>" readonly style="background:#f5f5f5;">
                                        <label class="bmd-label-floating">Nombre</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group bmd-form-group">
                                        <input type="text" class="form-control" name="correo" value="<?php echo htmlspecialchars($user_info->correo ?? '') ?>" readonly style="background:#f5f5f5;">
                                        <label class="bmd-label-floating">Correo</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group bmd-form-group mb-3">
                                <select name="asunto" class="form-select form-control" required>
                                    <option value="">Seleccione un asunto</option>
                                    <option value="Sugerencia">Sugerencia</option>
                                    <option value="Reporte de error">Reporte de error</option>
                                    <option value="Solicitud de funcionalidad">Solicitud de funcionalidad</option>
                                    <option value="Consulta general">Consulta general</option>
                                    <option value="Otro">Otro</option>
                                </select>
                                <label class="bmd-label-floating">Asunto</label>
                            </div>

                            <div class="form-group bmd-form-group mb-4">
                                <textarea class="form-control" name="mensaje" rows="5" required placeholder=" "></textarea>
                                <label class="bmd-label-floating">Escriba su mensaje aquí...</label>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-filtrar">
                                    <i class="fas fa-paper-plane me-1"></i> Enviar Mensaje
                                </button>
                                <a href="<?php echo site_url('home') ?>" class="btn btn-limpiar">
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
