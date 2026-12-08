<?php $this->load->view("parcial/header") ?>
<link href="<?php echo base_url("assets/css/estilo.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">

<div class="content">
    <?php $this->load->view("mensajes") ?>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="card mt-4">
                    <div class="card-header card-header-primary text-center">
                        <i class="fas fa-chart-bar me-2"></i>
                        <h4 class="card-title">Reporte de Compras</h4>
                        <p class="card-category">Consultas de ventas por jornada, jefe o período</p>
                    </div>
                    <div class="card-body">

                       <!-- FILTROS -->
                        <form action="<?php echo site_url('reportejornada/filtrar') ?>" method="POST">
                            <?= csrf_field() ?>
                            <div class="card border-0 shadow-sm rounded-3 mb-4">
                                <div class="card-body p-3 caja-filtros" style="background-color: #FAF5FC;">
                                    
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="fas fa-filter me-2" style="color: #5B3A70;"></i>
                                        <h6 class="mb-0 fw-bold" style="color: #4A285D;">Filtros de Búsqueda</h6>
                                    </div>

                                    <div class="row g-3 mb-3">
                                        <div class="col-md">
                                            <div class="form-group bmd-form-group">
                                                <select name="jornada_id" class="form-select form-control">
                                                    <option value="">Todas las jornadas</option>
                                                    <?php foreach ($jornadas as $j): ?>
                                                        <option value="<?= (int)$j->id ?>" <?= ($jornada_id == $j->id) ? 'selected' : '' ?>>
                                                            #<?= (int)$j->numero_jornada ?> (<?php echo date('d/m/Y', strtotime($j->fecha_apertura)) ?>)
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <label class="bmd-label-floating">Jornada</label>
                                            </div>
                                        </div>

                                        <div class="col-md">
                                            <div class="form-group bmd-form-group">
                                                <input type="text" name="jefe" class="form-control" placeholder=" "
                                                    value="<?php echo htmlspecialchars($jefe ?? '') ?>">
                                                <label class="bmd-label-floating">Jefe / Cédula</label>
                                            </div>
                                        </div>

                                        <div class="col-md">
                                            <div class="form-group bmd-form-group">
                                                <select name="metodo_pago" class="form-select form-control">
                                                    <option value="">Todos los métodos</option>
                                                    <?php foreach ($metodos_pago as $m): ?>
                                                        <option value="<?= (int)$m->id ?>" <?= ($metodo_pago == $m->id) ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($m->metodo_pago) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <label class="bmd-label-floating">Método de Pago</label>
                                            </div>
                                        </div>

                                        <div class="col-md">
                                            <div class="form-group bmd-form-group">
                                                <input type="date" name="fecha_in" class="form-control" placeholder=" "
                                                    value="<?php echo htmlspecialchars($fecha_in ?? '') ?>">
                                                <label class="bmd-label-floating">Fecha de Inicio</label>
                                            </div>
                                        </div>

                                        <div class="col-md">
                                            <div class="form-group bmd-form-group">
                                                <input type="date" name="fecha_out" class="form-control" placeholder=" "
                                                    value="<?php echo htmlspecialchars($fecha_out ?? '') ?>">
                                                <label class="bmd-label-floating">Fecha de Fin</label>
                                            </div>
                                        </div>
                                    </div>

                                    <hr style="border-color: #E9D8F0;" class="my-3">

                                    <!-- Botones de Acción -->
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-filtrar">
                                                <i class="fas fa-filter me-1"></i> Filtrar Resultados
                                            </button>
                                            <a href="<?php echo site_url('reportejornada/limpiar') ?>" class="btn btn-limpiar">
                                                <i class="fas fa-undo me-1"></i> Limpiar
                                            </a>
                                        </div>

                                        <div class="d-flex gap-2">
                                            <a href="<?php echo site_url('reportejornada/pdf') ?>" class="btn btn-pdf" target="_blank">
                                                <i class="fas fa-file-pdf me-1"></i> Exportar PDF
                                            </a>
                                            <a href="<?php echo site_url('reportejornada/excel') ?>" class="btn btn-excel">
                                                <i class="fas fa-file-excel me-1"></i> Exportar Excel
                                            </a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </form>
                        <!-- TABLA -->
                        <div class="table-responsive">
                            <table id="tabla" class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th style="width:8%">Jornada</th>
                                        <th style="width:16%">Fecha Inicio / Fin</th>
                                        <th style="width:18%">Jefe de Familia</th>
                                        <th style="width:8%">Calle</th>
                                        <th style="width:16%">Cilindros</th>
                                        <th style="width:5%; text-align:center">Unidades</th>
                                        <th style="width:10%">Método de Pago</th>
                                        <th style="width:8%">Referencia</th>
                                        <th style="width:11%; text-align:right">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($reporte)): ?>
                                    <?php foreach ($reporte as $r): ?>
                                    <tr>
                                        <td>
                                            <strong>#<?php echo (int)$r->numero_jornada ?></strong><br>
                                            <?php if ($r->estado == 'abierta'): ?>
                                                <span class="badge" style="background: #FFF3C4; color: #8A6D00; font-size:0.7rem;">Abierta</span>
                                            <?php else: ?>
                                                <span class="badge" style="background: #E8F5E9; color: #2E7D32; font-size:0.7rem;">Cerrada</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php echo date('d/m/Y', strtotime($r->fecha_apertura)) ?><br>
                                            <small style="color:#8A6D9B;"><?php echo $r->fecha_cierre ? date('d/m/Y', strtotime($r->fecha_cierre)) : 'Sin cierre' ?></small>
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars(mb_convert_case($r->nombre . ' ' . $r->apellido, MB_CASE_UPPER)) ?></strong><br>
                                            <small style="color:#8A6D9B;">C.I. <?php echo htmlspecialchars($r->cedula) ?></small>
                                        </td>
                                        <td><?php echo htmlspecialchars($r->nombre_calle ?? '') ?></td>
                                        <td>
                                            <?php
                                            $det = json_decode($r->detalle_json, true);
                                            if ($det) {
                                                $parts = [];
                                                foreach ($det as $item) {
                                                    $parts[] = $item['cantidad'] . ' ' . $item['tamano'];
                                                }
                                                echo implode(', ', $parts);
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </td>
                                        <td style="text-align:center"><?php echo (int)$r->cantidad_compra ?></td>
                                        <td><?php echo htmlspecialchars($r->metodo_pago ?? '-') ?></td>
                                        <td><?php echo htmlspecialchars($r->referencia ?? '-') ?></td>
                                        <td style="text-align:right"><strong>Bs. <?php echo number_format($r->precio, 2, ',', '.') ?></strong></td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php else: ?>
                                    <tr>
                                        <td colspan="9" class="text-center text-muted">No se encontraron registros</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-muted mt-2">Total: <?php echo count($reporte) ?> registro(s)</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo base_url("assets/js/compras_report.js?v=" . APPLICATION_VERSION) ?>"></script>

<?php $this->load->view("parcial/footer") ?>
