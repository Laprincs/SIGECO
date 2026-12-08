<?php $this->load->view("parcial/header") ?>
<link href="<?php echo base_url("assets/css/estilo.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">

<div class="container-fluid">
    <div class="row justify-content-center">
        <?php $this->load->view("mensajes") ?>

        <div class="col-lg-12">
            <div class="card mt-4 shadow-sm">
                <div class="card-header card-header-primary d-flex justify-content-center align-items-center">
                    <div>
                        <i class="fas fa-clipboard-list me-2" style="vertical-align: middle;"></i>
                        <h4 class="card-title mb-0 d-inline">Auditoria del Sistema</h4>
                        <p class="card-category mb-0">Registro de actividades realizadas</p>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="tabla" class="table table-hover table-striped table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Fecha</th>
                                    <th>Usuario</th>
                                    <th>Accion</th>
                                    <th>Tabla</th>
                                    <th>Registro ID</th>
                                    <th>IP</th>
                                    <th>Detalles</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($registros as $r): ?>
                                <tr>
                                    <td><?php echo $r->fecha; ?></td>
                                    <td><?php echo ($r->nombre ?? '') . ' ' . ($r->apellido ?? ''); ?></td>
                                    <td>
                                        <?php
                                        $colores = [
                                            'crear' => 'success',
                                            'actualizar' => 'primary',
                                            'eliminar' => 'danger',
                                            'login' => 'info',
                                            'logout' => 'dark',
                                            'logout_inactividad' => 'dark',
                                            'abrir' => 'success',
                                            'cerrar' => 'secondary',
                                            'cambiar_password' => 'warning',
                                            'actualizar_seguridad' => 'primary',
                                            'actualizar_foto' => 'primary',
                                            'eliminar_foto' => 'danger',
                                            'respaldo' => 'warning'
                                        ];
                                        $color = $colores[$r->accion] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?php echo $color; ?>"><?php echo ucfirst($r->accion); ?></span>
                                    </td>
                                    <td><?php echo $r->tabla; ?></td>
                                    <td><?php echo $r->registro_id ?? '-'; ?></td>
                                    <td><?php echo $r->ip; ?></td>
                                    <td>
                                        <?php if ($r->datos_nuevos): ?>
                                            <button class="btn btn-sm btn-outline-secondary" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#detalle-<?php echo $r->id; ?>">
                                                Ver
                                            </button>
                                            <div class="collapse mt-1" id="detalle-<?php echo $r->id; ?>">
                                                <small class="text-muted"><?php echo htmlspecialchars($r->datos_nuevos); ?></small>
                                            </div>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <a title="Eliminar registro" href="<?php echo site_url("user/eliminar_auditoria/" . $r->id) ?>"
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Seguro que desea eliminar este registro de auditoria?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer d-flex justify-content-between align-items-center">
                    <span class="text-muted">Total de registros: <?php echo count($registros); ?></span>
                    <form action="<?php echo site_url("user/limpiar_auditoria") ?>" method="POST"
                        onsubmit="return confirm('¿Eliminar TODO el historial de auditoría? Solo se conservará una entrada indicando que se hizo esta limpieza.')">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="fa-solid fa-trash-can"></i> Eliminar historial
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("parcial/footer") ?>
