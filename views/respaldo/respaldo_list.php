<?php $this->load->view("parcial/header") ?>
<link href="<?php echo base_url("assets/css/estilo.css?v=12" . APPLICATION_VERSION) ?>" rel="stylesheet">

<!-- Cargar Material Icons -->


<div class="container-fluid">
    <div class="row justify-content-center">
        <?php $this->load->view("mensajes") ?>

        <div class="col-lg-12">
            <div class="card mt-4 shadow-sm">
                <!-- Header morado centrado con botón a la derecha -->
                <div class="card-header card-header-primary d-flex justify-content-center align-items-center">
                    <div>
                        <i class="fas fa-cloud-arrow-up me-2" style="vertical-align: middle;"></i>
                        <h4 class="card-title mb-0 d-inline">Lista de Respaldos</h4>
                        <p class="card-category mb-0">Gestión de respaldos generados</p>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Botones arriba a la derecha dentro del card-body -->
                    <div class="d-flex justify-content-end mb-2 mt-0 gap-2">
                        <?php if ($user_info->rol == 3): ?>
                        <a class="btn btn-success text-white"
                            href="#"
                            onclick="new bootstrap.Modal(document.getElementById('modalSubirArchivo')).show()">
                            <i class="fas fa-upload me-1"></i>Restaurar desde archivo
                        </a>
                        <?php endif; ?>
                        <a class="btn btn-primary text-white"
                            href="<?php echo site_url("respaldo/generar_respaldo") ?>">
                            Generar respaldo
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table id="tabla" class="table table-hover table-striped table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Usuario</th>
                                    <th>Navegador</th>
                                    <th>Fecha</th>
                                    <th>Descarga</th>
                                    <?php if ($user_info->rol == 3): ?>
                                    <th>Acción</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($all_backup as $backup) { ?>
                                <tr>
                                    <td><?php echo e($backup->nombre) . " " . e($backup->apellido); ?></td>
                                    <td><?php echo e($backup->navegador); ?></td>
                                    <td><?php echo $backup->fecha_registro; ?></td>
                                    <td class="text-center" style="vertical-align:middle;">
                                        <a title="Descargar respaldo" href="<?php echo base_url($backup->url) ?>"
                                            style="color:#9c27b0; font-size:22px; margin:0 6px;">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        <a title="Enviar por correo"
                                            href="<?php echo site_url("respaldo/enviar_respaldo/" . $backup->id_respaldo) ?>"
                                            style="color:#0dcaf0; font-size:22px; margin:0 6px;"
                                            onclick="return confirm('¿Enviar este respaldo por correo a sigeco05@gmail.com?')">
                                            <i class="fas fa-envelope"></i>
                                        </a>
                                    </td>
                                    <?php if ($user_info->rol == 3): ?>
                                    <td class="text-center" style="vertical-align:middle;">
                                        <a title="Restaurar base de datos"
                                            href="#"
                                            style="color:#ffc107; font-size:22px; margin:0 6px;"
                                            onclick="confirmarRestaurar(<?php echo $backup->id_respaldo; ?>, '<?php echo basename($backup->url); ?>')">
                                            <i class="fas fa-database"></i>
                                        </a>
                                        <a title="Eliminar respaldo"
                                            href="<?php echo site_url("respaldo/eliminar/" . $backup->id_respaldo) ?>"
                                            style="color:#dc3545; font-size:22px; margin:0 6px;"
                                            onclick="return confirm('Seguro que desea eliminar este respaldo?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>


                <div class="card-footer text-center text-muted">
                    Total de respaldos: <?php echo count($all_backup); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Confirmar Restaurar -->
<div class="modal fade" id="modalRestaurar" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i>Confirmar Restauración</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que deseas restaurar la base de datos?</p>
                <p><strong>Archivo:</strong> <span id="nombreArchivoRestaurar"></span></p>
                <p class="text-danger"><i class="fas fa-exclamation-circle"></i> Esta acción sobrescribirá todos los datos actuales.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a id="btnConfirmarRestaurar" href="#" data-restaurar-url="<?= site_url('respaldo/restaurar/') ?>" class="btn btn-warning text-dark">Restaurar</a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Subir Archivo SQL -->
<?php if ($user_info->rol == 3): ?>
<div class="modal fade" id="modalSubirArchivo" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-upload me-2"></i>Restaurar desde archivo</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formRestaurarArchivo" action="<?php echo site_url("respaldo/restaurar_archivo") ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <p>Selecciona un archivo <strong>.sql</strong> para restaurar la base de datos.</p>
                    <div class="mb-3">
                        <input type="file" class="form-control" name="archivo_sql" accept=".sql" required
                            onchange="validarArchivoSQL(this)">
                        <div class="form-text">Solo se permiten archivos .sql</div>
                    </div>
                    <div id="infoArchivo" class="alert alert-info d-none">
                        <i class="fas fa-file-code me-1"></i>
                        <span id="nombreArchivoSubido"></span>
                    </div>
                    <div class="alert alert-danger d-none" id="errorArchivo">
                        <i class="fas fa-exclamation-circle me-1"></i>
                        <span id="mensajeError"></span>
                    </div>
                    <p class="text-danger mb-0"><i class="fas fa-exclamation-circle"></i> Esta acción sobrescribirá todos los datos actuales.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success" id="btnSubirRestaurar" disabled>
                        <i class="fas fa-database me-1"></i>Restaurar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="<?php echo base_url("assets/js/respaldo.js?v=" . APPLICATION_VERSION) ?>"></script>

<?php $this->load->view("parcial/footer") ?>