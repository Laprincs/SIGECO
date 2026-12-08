<?php $this->load->view("parcial/header") ?>
<link href="<?php echo base_url("assets/css/estilo.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">

<div class="container-fluid">
    <div class="row justify-content-center">
        <?php $this->load->view("mensajes") ?>

        <div class="col-lg-12">
            <div class="card mt-4">
                <div class="card-header card-header-primary text-center">
                    <span class="fa-solid fa-server me-2" style="vertical-align: middle;"></span>
                    <div style="display:inline-block; vertical-align:middle;">
                        <h4 class="card-title mb-0">Estado del Sistema</h4>
                        <p class="card-category mb-0">Información técnica de SIGECO</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="p-3 border rounded">
                                <div class="text-muted" style="font-size:12px;">PHP</div>
                                <strong><?= e($info["php"]) ?></strong>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3 border rounded">
                                <div class="text-muted" style="font-size:12px;">MySQL</div>
                                <strong><?= e($info["mysql"]) ?></strong>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3 border rounded">
                                <div class="text-muted" style="font-size:12px;">Base de datos (<?= e($info["db_nombre"]) ?>)</div>
                                <strong><?= number_format($info["db_tamano"], 2) ?> MB</strong>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3 border rounded">
                                <div class="text-muted" style="font-size:12px;">Conexión a internet</div>
                                <strong>
                                    <?php if ($info["internet"]): ?>
                                        <span class="text-success">Disponible</span>
                                    <?php else: ?>
                                        <span class="text-danger">No disponible</span>
                                    <?php endif; ?>
                                </strong>
                            </div>
                        </div>
                    </div>

                    <div class="row text-center mt-3">
                        <div class="col-md-4">
                            <div class="p-3 border rounded">
                                <div class="text-muted" style="font-size:12px;">Servidor web</div>
                                <strong><?= e($info["servidor"]) ?></strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border rounded">
                                <div class="text-muted" style="font-size:12px;">Última copia automática</div>
                                <strong><?= e($info["ultima_copia"]) ?></strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border rounded">
                                <div class="text-muted" style="font-size:12px;">Modo mantenimiento</div>
                                <strong>
                                    <?php if ($mantenimiento_activo): ?>
                                        <span class="text-danger">ACTIVO</span>
                                    <?php else: ?>
                                        <span class="text-success">Inactivo</span>
                                    <?php endif; ?>
                                </strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (!empty($bloqueos)): ?>
            <!-- ACCESOS BLOQUEADOS -->
            <div class="card mt-5">
                <div class="card-header card-header-primary text-center">
                    <span class="fa-solid fa-unlock-keyhole me-2" style="vertical-align: middle;"></span>
                    <div style="display:inline-block; vertical-align:middle;">
                        <h4 class="card-title mb-0">Accesos Bloqueados</h4>
                        <p class="card-category mb-0">Cuentas o IPs bloqueadas por intentos fallidos de acceso</p>
                    </div>
                </div>
                <div class="card-body">
                    <p style="font-size:13px;" class="text-muted mb-3">
                        Si alguien falla varias veces al iniciar sesión, su cuenta o IP se bloquea temporalmente.
                        Desde aquí se puede liberar antes de tiempo.
                    </p>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Cuenta / IP bloqueada</th>
                                    <th style="width:100px;">Intentos</th>
                                    <th style="width:160px;">Bloqueado hasta</th>
                                    <th style="width:120px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bloqueos as $b): ?>
                                <tr>
                                    <td><code><?= e($b->clave) ?></code></td>
                                    <td><?= (int)$b->intentos ?></td>
                                    <td><span class="text-danger"><?= date("d/m/Y H:i:s", $b->bloqueado_hasta) ?></span></td>
                                    <td>
                                        <form action="<?php echo site_url("estado/desbloquear") ?>" method="POST"
                                            onsubmit="return confirm('¿Liberar esta cuenta o IP?')">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="clave" value="<?= e($b->clave) ?>">
                                            <button type="submit" class="btn btn-sm btn-warning">
                                                <i class="fa-solid fa-unlock"></i> Liberar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <form action="<?php echo site_url("estado/desbloquear_todo") ?>" method="POST" class="mt-3 text-end"
                        onsubmit="return confirm('¿Liberar TODOS los accesos bloqueados?')">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-danger">
                            <i class="fa-solid fa-unlock-keyhole"></i> Liberar todo
                        </button>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <!-- MANTENIMIENTO Y CORREO -->
            <div class="row mt-5">
                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-header card-header-primary text-center">
                            <h4 class="card-title mb-0">Modo Mantenimiento</h4>
                        </div>
                        <div class="card-body text-center">
                            <p style="font-size:14px;">
                                Al activarlo, solo las desarrolladoras podrán entrar al sistema.
                                Los demás usuarios verán una página de "Sistema en mantenimiento".
                            </p>
                            <form action="<?php echo site_url("estado/mantenimiento") ?>" method="POST"
                                onsubmit="return confirm('<?= $mantenimiento_activo ? "¿Desactivar el modo mantenimiento?" : "¿Activar el modo mantenimiento? Los usuarios serán bloqueados." ?>')">
                                <?= csrf_field() ?>
                                <?php if ($mantenimiento_activo): ?>
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="fa-solid fa-power-off"></i> Desactivar mantenimiento
                                    </button>
                                <?php else: ?>
                                    <button type="submit" class="btn btn-danger btn-lg">
                                        <i class="fa-solid fa-triangle-exclamation"></i> Activar mantenimiento
                                    </button>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card h-100">
                        <div class="card-header card-header-primary text-center">
                            <h4 class="card-title mb-0">Probar Correo</h4>
                        </div>
                        <div class="card-body">
                            <form action="<?php echo site_url("estado/probar_correo") ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="input-group">
                                    <input type="email" name="correo" class="form-control" maxlength="100"
                                        placeholder="correo@ejemplo.com" required>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa-solid fa-paper-plane"></i> Enviar prueba
                                    </button>
                                </div>
                                <small class="text-muted">Verifica la conexión a internet y el envío real de correos del servidor.</small>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php $this->load->view("parcial/footer") ?>
