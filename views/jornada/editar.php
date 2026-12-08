<?php $this->load->view("parcial/header") ?>
<link href="<?php echo base_url("assets/css/estilo.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">

<div class="content">
    <?php $this->load->view("mensajes") ?>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <!-- Header -->
                <div class="alert alert-warning mt-4 d-flex align-items-center">
                    <i class="fas fa-edit me-2 fs-5"></i>
                    <div>
                        <strong>Jornada #<?php echo $jornada->numero_jornada ?></strong> —
                        <?php if ($jornada->estado == 'abierta'): ?>
                            <span class="badge bg-success">ABIERTA</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">CERRADA</span>
                        <?php endif; ?>
                        | <?php echo date('d/m/Y H:i', strtotime($jornada->fecha_apertura)) ?>
                    </div>
                    <a href="<?php echo site_url('jornada/gestionar') ?>" class="btn btn-outline-warning btn-sm ms-auto">
                        <i class="fas fa-arrow-left me-1"></i> Volver
                    </a>
                </div>

                <div class="card mt-4">
                    <div class="card-header card-header-primary text-center">
                        <i class="fas fa-edit me-2"></i>
                        <h4 class="card-title">Detalles de Jornada #<?php echo $jornada->numero_jornada ?></h4>
                        <p class="card-category">Compras registradas — <?php echo count($jefes_con_compras) ?> jefe(s)</p>
                    </div>
                    <div class="card-body">

                        <!-- LISTA DE JEFES CON COMPRAS -->
                        <?php if (count($jefes_con_compras) > 0): ?>
                        <div class="table-responsive mb-4">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Cédula</th>
                                        <th>Nombre</th>
                                        <th>Cilindros</th>
                                        <th>Unidades</th>
                                        <th>Método Pago</th>
                                        <th>Referencia</th>
                                        <th>Total</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($jefes_con_compras as $jid => $j): ?>
                                    <tr class="<?php echo ($jefe_seleccionado == $jid) ? 'table-active' : '' ?>">
                                        <td><?php echo htmlspecialchars($j['cedula']) ?></td>
                                        <td><?php echo htmlspecialchars($j['nombre'] . ' ' . $j['apellido']) ?></td>
                                        <td style="white-space: nowrap;">
                                            <?php if (!empty($j['detalle'])): ?>
                                                <ul class="mb-0 ps-3" style="list-style-type: disc; font-size: 0.85rem;">
                                                <?php foreach ($j['detalle'] as $item): ?>
                                                    <li style="white-space: nowrap;"><?php echo $item['cantidad'] ?> <?php echo htmlspecialchars($item['tamano']) ?><?php echo $item['cantidad'] > 1 ? 's' : '' ?></li>
                                                <?php endforeach; ?>
                                                </ul>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo (int)$j['unidades'] ?></td>
                                        <td><?php echo htmlspecialchars($j['metodo_pago']) ?></td>
                                        <td><?php echo htmlspecialchars($j['referencia']) ?></td>
                                        <td><strong>Bs. <?php echo number_format($j['total'], 2) ?></strong></td>
                                        <td class="text-end">
                                            <a href="<?php echo site_url('jornada/editar/' . $jornada->id . '/' . $jid) ?>"
                                                class="btn btn-sm <?php echo ($jefe_seleccionado == $jid) ? 'btn-warning' : 'btn-outline-warning' ?>" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?php echo site_url('jornada/eliminar_compra/' . $jornada->id . '/' . $jid) ?>"
                                                class="btn btn-sm btn-outline-danger" title="Eliminar"
                                                onclick="return confirm('¿Eliminar esta compra?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- TOTAL JORNADA -->
                        <div class="alert alert-light border mb-3 d-flex justify-content-between">
                            <span><strong>TOTAL JORNADA:</strong></span>
                            <span><strong>Bs. <?php echo number_format($jornada->costo_total, 2) ?></strong></span>
                        </div>
                        <?php else: ?>
                        <p class="text-center text-muted">No hay compras registradas en esta jornada</p>
                        <?php endif; ?>

                        <!-- FORMULARIO DE EDICIÓN -->
                        <?php if ($jefe): ?>
                        <hr>
                        <div class="alert alert-light border mb-3">
                            <strong><i class="fas fa-user me-1"></i><?php echo htmlspecialchars($jefe->nombre . ' ' . $jefe->apellido) ?></strong>
                            — Cédula: <?php echo htmlspecialchars($jefe->cedula) ?>
                        </div>

                        <?php
                        $existe_detalle = !empty($detalle_grupo) && !empty($detalle_grupo->detalle_json) ? json_decode($detalle_grupo->detalle_json, true) : [];
                        $metodo_pago_actual = $detalle_grupo->metodo_pago_id ?? '';
                        $referencia_actual = $detalle_grupo->referencia ?? '';
                        ?>

                        <form action="<?php echo site_url("jornada/save_edicion") ?>" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="jornada_id" value="<?php echo $jornada->id ?>">
                            <input type="hidden" name="jefe_id" value="<?php echo $jefe->id ?>">

                            <div class="mt-3 mb-2">
                                <h5 style="color: #333; font-weight: 600;">
                                    <i class="fas fa-fire me-2"></i>Cilindros
                                </h5>
                            </div>

                            <?php
                            $totalB = count($bombona_data);
                            if ($totalB == 1) $colClass = 'col-12';
                            elseif ($totalB == 2) $colClass = 'col-6';
                            elseif ($totalB == 3) $colClass = 'col-4';
                            else $colClass = 'col-6 col-md-3';
                            ?>

                            <div class="row g-2 mb-3">
                                <?php foreach ($bombona_data as $bombona): ?>
                                <div class="<?php echo $colClass; ?>">
                                    <div class="border rounded p-2 text-center bombona-card">
                                        <div class="form-check mb-1">
                                            <?php
                                            $yaTiene = 0;
                                            foreach ($existe_detalle as $item) {
                                                if ($item['tamano_id'] == $bombona->bombona_id) {
                                                    $yaTiene = $item['cantidad'];
                                                    break;
                                                }
                                            }
                                            ?>
                                            <input type="checkbox" value="<?php echo $bombona->precio ?>"
                                                id="check_<?php echo $bombona->bombona_id ?>"
                                                data-inputid="<?php echo $bombona->bombona_id ?>"
                                                class="form-check-input"
                                                <?php echo $yaTiene > 0 ? 'checked' : '' ?>>
                                            <label for="check_<?php echo $bombona->bombona_id ?>"
                                                class="form-check-label fw-bold small">
                                                <?php echo htmlspecialchars($bombona->tamano) ?>
                                            </label>
                                        </div>
                                        <small class="text-muted">Stock: <strong><?php echo (int)$bombona->cantidad ?></strong></small>
                                        <input type="text"
                                            <?php echo $yaTiene > 0 ? '' : 'disabled' ?>
                                            placeholder="0"
                                            value="<?php echo $yaTiene > 0 ? (int)$yaTiene : '' ?>"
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
                                            <option value="" <?php echo empty($metodo_pago_actual) ? 'selected' : '' ?>>Seleccione</option>
                                            <?php foreach ($metodos_pago as $metodo): ?>
                                                <option value="<?= (int)$metodo->id ?>" <?php echo ((int)$metodo_pago_actual === (int)$metodo->id) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($metodo->metodo_pago) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <label class="bmd-label-floating" for="metodo_de_pago">Método de Pago</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group mb-0">
                                        <input type="text" name="referencia" id="referencia"
                                            class="form-control solo-numeros" placeholder=" "
                                            value="<?php echo htmlspecialchars($referencia_actual) ?>"
                                            <?php echo in_array($metodo_pago_actual, [1, 4]) || empty($metodo_pago_actual) ? 'disabled' : '' ?>>
                                        <label class="bmd-label-floating" for="referencia">Referencia</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-success px-4 float-end" id="guardar">
                                        <i class="fas fa-save me-1"></i> Actualizar Compra
                                    </button>
                                </div>
                            </div>
                        </form>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo base_url("assets/js/editar_jornada.js?v=" . APPLICATION_VERSION) ?>"></script>

<?php $this->load->view("parcial/footer") ?>
