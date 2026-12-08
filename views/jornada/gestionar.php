<?php $this->load->view("parcial/header") ?>
<link href="<?php echo base_url("assets/css/estilo.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">

<div class="content">
    <?php $this->load->view("mensajes") ?>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="card mt-4">
                    <div class="card-header card-header-primary text-center">
                        <i class="fas fa-calendar-alt me-2"></i>
                        <h4 class="card-title">Gestión de Jornadas</h4>
                        <p class="card-category">Abrir, cerrar y administrar jornadas de trabajo</p>
                    </div>
                    <div class="card-body">

                        <!-- JORNADA ABIERTA ACTUAL -->
                        <?php if ($jornada_abierta): ?>
                        <div class="alert alert-success mb-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="text-nowrap">
                                    <i class="fas fa-circle-check me-2"></i>
                                    <strong>Jornada #<?php echo $jornada_abierta->numero_jornada ?></strong> ABIERTA
                                    <span class="d-none d-md-inline">desde <?php echo date('d/m/Y H:i', strtotime($jornada_abierta->fecha_apertura)) ?></span>
                                </div>
                                <div class="d-flex gap-1">
                                    <a href="<?php echo site_url('jornada/registrar') ?>" class="btn btn-success btn-sm text-nowrap">
                                        <i class="fas fa-cart-plus me-1"></i><span class="d-none d-lg-inline">Registrar</span>
                                    </a>
                                    <a href="<?php echo site_url('jornada/editar/' . $jornada_abierta->id) ?>" class="btn btn-warning btn-sm text-nowrap">
                                        <i class="fas fa-edit me-1"></i><span class="d-none d-lg-inline">Detalles</span>
                                    </a>
                                    <button type="button" class="btn btn-danger btn-sm text-nowrap" data-bs-toggle="modal" data-bs-target="#cerrarModal">
                                        <i class="fas fa-lock me-1"></i><span class="d-none d-lg-inline">Cerrar</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Cerrar Jornada -->
                        <div class="modal fade" id="cerrarModal" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content" style="border-radius:12px;">
                                    <div class="modal-header" style="background:#dc3545; color:white;">
                                        <h5 class="modal-title"><i class="fas fa-lock me-2"></i>Cerrar Jornada #<?php echo $jornada_abierta->numero_jornada ?></h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="<?php echo site_url('jornada/cerrar/' . $jornada_abierta->id) ?>" method="POST">
                                        <?= csrf_field() ?>
                                        <div class="modal-body">
                                            <p>¿Está seguro de cerrar esta jornada?</p>
                                            <div class="mb-3">
                                                <label class="form-label">Observaciones (opcional)</label>
                                                <textarea name="observaciones" class="form-control" rows="2" placeholder="Notas sobre esta jornada..."></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                            <button type="submit" class="btn btn-danger">Cerrar Jornada</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php else: ?>
                        <!-- NO HAY JORNADA ABIERTA -->
                        <div class="alert alert-warning d-flex align-items-center justify-content-between mb-4">
                            <div>
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>No hay ninguna jornada abierta.</strong> Debe abrir una jornada para registrar compras.
                            </div>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#abrirModal">
                                <i class="fas fa-folder-open me-1"></i> Abrir Jornada
                            </button>
                        </div>

                        <!-- Modal Abrir Jornada -->
                        <div class="modal fade" id="abrirModal" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content" style="border-radius:12px;">
                                    <div class="modal-header" style="background:#0d6efd; color:white;">
                                        <h5 class="modal-title"><i class="fas fa-folder-open me-2"></i>Abrir Nueva Jornada</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="<?php echo site_url('jornada/abrir') ?>" method="POST">
                                        <?= csrf_field() ?>
                                        <div class="modal-body">
                                            <p>Se creará una nueva jornada de trabajo.</p>
                                            <div class="mb-3">
                                                <label class="form-label">Observaciones (opcional)</label>
                                                <textarea name="observaciones" class="form-control" rows="2" placeholder="Ej: Jornada del turno mañana..."></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                            <button type="submit" class="btn btn-primary">Abrir Jornada</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- HISTORIAL DE JORNADAS -->
                        <h5 class="mt-4 mb-3"><i class="fas fa-history me-2"></i>Historial de Jornadas</h5>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th># Jornada</th>
                                        <th>Estado</th>
                                        <th>Apertura</th>
                                        <th>Cierre</th>
                                        <th>Jefes</th>
                                        <th>Unidades</th>
                                        <th>Costo Total</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($jornadas)): ?>
                                    <?php foreach ($jornadas as $j): ?>
                                    <tr class="<?php echo $j->estado == 'abierta' ? 'table-success' : '' ?>">
                                        <td><strong>#<?php echo $j->numero_jornada ?></strong></td>
                                        <td>
                                            <?php if ($j->estado == 'abierta'): ?>
                                                <span class="badge bg-success">Abierta</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Cerrada</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($j->fecha_apertura)) ?></td>
                                        <td><?php echo $j->fecha_cierre ? date('d/m/Y H:i', strtotime($j->fecha_cierre)) : '-' ?></td>
                                        <td><?php echo $j->total_detalles ?></td>
                                        <td><?php echo $j->total_unidades ?></td>
                                        <td>Bs. <?php echo number_format($j->costo_total, 2) ?></td>
                                        <td>
                                            <a href="<?php echo site_url('jornada/editar/' . $j->id) ?>" class="btn btn-outline-primary btn-sm" title="Ver/Editar">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?php echo site_url('jornada/eliminar_jornada/' . $j->id) ?>"
                                                class="btn btn-outline-danger btn-sm" title="Eliminar"
                                                onclick="return confirm('¿Eliminar la jornada #<?php echo $j->numero_jornada ?> y todos sus registros?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">No hay jornadas registradas</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("parcial/footer") ?>
