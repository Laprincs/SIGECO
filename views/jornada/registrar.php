<?php $this->load->view("parcial/header") ?>
<script defer src="<?php echo base_url("assets/js/costo.js") ?>"></script>
<link href="<?php echo base_url("assets/css/estilo.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">

<div class="content">
    <?php $this->load->view("mensajes") ?>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <!-- Header Jornada Abierta -->
                <div class="alert alert-success mt-4 d-flex align-items-center">
                    <i class="fas fa-circle-check me-2 fs-5"></i>
                    <div>
                        <strong>Jornada #<?php echo $jornada->numero_jornada ?></strong> activa |
                        Abierta: <?php echo date('d/m/Y H:i', strtotime($jornada->fecha_apertura)) ?>
                    </div>
                    <a href="<?php echo site_url('jornada/gestionar') ?>" class="btn btn-outline-success btn-sm ms-auto">
                        <i class="fas fa-arrow-left me-1"></i> Volver
                    </a>
                </div>

                <div class="card mt-4">
                    <div class="card-header card-header-primary text-center">
                        <i class="fas fa-cart-plus me-2"></i>
                        <h4 class="card-title">Registrar Compra de Bombonas</h4>
                        <p class="card-category">Buscar jefe de familia y registrar la compra</p>
                    </div>
                    <div class="card-body">
                        <!-- BUSCAR CÉDULA -->
                        <form action="<?php echo site_url("jornada/registrar") ?>" method="post">
                            <?= csrf_field() ?>
                            <div class="row g-3 align-items-end">
                                <div class="col-12 col-md-5">
                                    <div class="form-group">
                                        <input type="text" required name="cedula" id="buscar"
                                            class="form-control solo-numeros" placeholder=" " maxlength="8"
                                            value="<?php echo $cedula ?? '' ?>">
                                        <label for="buscar" class="bmd-label-floating">Cédula del Jefe de Familia</label>
                                    </div>
                                </div>
                                <div class="col-12 col-md-2">
                                    <div class="form-group mt-md-4">
                                        <label class="bmd-label-floating d-none d-md-block">&nbsp;</label>
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="fas fa-search me-1"></i> Buscar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <!-- TABLA DE RESULTADOS -->
                        <?php if (!empty($all_jornada)): ?>
                        <div class="table-responsive mt-4">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Cédula</th>
                                        <th>Nombre</th>
                                        <th>Apellido</th>
                                        <th>Teléfono</th>
                                        <th>Correo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($all_jornada as $j): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($j->cedula) ?></td>
                                        <td><?php echo htmlspecialchars($j->nombre) ?></td>
                                        <td><?php echo htmlspecialchars($j->apellido) ?></td>
                                        <td><?php echo htmlspecialchars($j->telefono ?? '') ?></td>
                                        <td><?php echo htmlspecialchars($j->correo ?? '') ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- FORMULARIO DE COMPRA -->
                        <?php if (count($bombona_data) > 0): ?>
                        <form action="<?php echo site_url("jornada/save_compra") ?>" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="jefe_id" value="<?php echo $jefe_id ?>">
                            <input type="hidden" name="cedula" value="<?php echo $cedula ?>">

                            <div class="mt-4 mb-2">
                                <h5 style="color: #333; font-weight: 600;">
                                    <i class="fas fa-fire me-2"></i>Cilindros Disponibles
                                </h5>
                            </div>

                            <?php
                            $total = count($bombona_data);
                            if ($total == 1) $colClass = 'col-12';
                            elseif ($total == 2) $colClass = 'col-6';
                            elseif ($total == 3) $colClass = 'col-4';
                            else $colClass = 'col-6 col-md-3';
                            ?>

                            <div class="row g-2 mb-3">
                                <?php foreach ($bombona_data as $bombona): ?>
                                <div class="<?php echo $colClass; ?>">
                                    <div class="border rounded p-2 text-center bombona-card">
                                        <div class="form-check mb-1">
                                            <input type="checkbox" value="<?php echo $bombona->precio ?>"
                                                id="check_<?php echo $bombona->bombona_id ?>"
                                                data-inputid="<?php echo $bombona->bombona_id ?>"
                                                class="form-check-input">
                                            <label for="check_<?php echo $bombona->bombona_id ?>"
                                                class="form-check-label fw-bold small">
                                                <?php echo htmlspecialchars($bombona->tamano) ?>
                                            </label>
                                        </div>
                                        <small class="text-muted">Disponible: <strong><?php echo (int)$bombona->cantidad ?></strong></small>
                                        <input type="text" disabled
                                            placeholder="0"
                                            name="bombona_cantidad[<?php echo $bombona->bombona_id ?>]"
                                            data-cantidad="<?php echo $bombona->cantidad ?>"
                                            data-precio="<?php echo $bombona->precio ?>"
                                            id="campo_<?php echo $bombona->bombona_id ?>"
                                            class="form-control form-control-sm bombona solo-numeros mt-1" maxlength="4">
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>

                            <!-- COSTO Y PAGO -->
                            <div class="row g-2 align-items-end mb-2">
                                <div class="col-md-4">
                                    <div class="form-group mb-0">
                                        <input type="text" id="costo" name="costo_total" class="form-control" readonly value="0">
                                        <label class="bmd-label-floating" for="costo">Costo Total</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group mb-0">
                                        <select id="metodo_de_pago" name="metodo_de_pago" class="form-select" required>
                                            <option value="" selected>Seleccione</option>
                                            <?php foreach ($metodos_pago as $metodo): ?>
                                                <option value="<?= (int)$metodo->id ?>"><?= htmlspecialchars($metodo->metodo_pago) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <label class="bmd-label-floating" for="metodo_de_pago">Método de Pago</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group mb-0">
                                        <input type="text" name="referencia" id="referencia" class="form-control solo-numeros" placeholder=" " disabled>
                                        <label class="bmd-label-floating" for="referencia">Referencia</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-success px-4 float-end" id="guardar">
                                        <i class="fas fa-save me-1"></i> Registrar Compra
                                    </button>
                                </div>
                            </div>
                        </form>
                        <?php else: ?>
                        <p class="text-center text-muted mt-4">No se encontraron cilindros registrados para esta persona</p>
                        <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("parcial/footer") ?>
