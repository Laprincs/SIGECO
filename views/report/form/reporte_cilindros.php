<?php $this->load->view("parcial/header") ?>
<link href="<?php echo base_url("assets/css/estilo.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">

<div class="content">
    <?php $this->load->view("mensajes") ?>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="card mt-4">
                    <div class="card-header card-header-primary text-center">
                        <i class="fas fa-fire me-2"></i>
                        <h4 class="card-title">Reporte de Cilindros de Gas</h4>
                        <p class="card-category">Inventario de cilindros por jefe de familia</p>
                    </div>
                    <div class="card-body">

                        <!-- FILTROS -->
                        <form action="<?php echo site_url('reportecilindros/filtrar') ?>" method="POST">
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
                                                <select name="empresa" class="form-select form-control">
                                                    <option value="">Todas las empresas</option>
                                                    <?php foreach ($empresas as $e): ?>
                                                    <option value="<?= (int)$e->id ?>" <?= ($empresa == $e->id) ? 'selected' : '' ?>><?= htmlspecialchars($e->empresa) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <label class="bmd-label-floating">Empresa</label>
                                            </div>
                                        </div>
                                        <div class="col-md">
                                            <div class="form-group bmd-form-group">
                                                <select name="tamano" class="form-select form-control">
                                                    <option value="">Todos los tamaños</option>
                                                    <?php foreach ($tamanos as $t): ?>
                                                    <option value="<?= (int)$t->id ?>" <?= ($tamano == $t->id) ? 'selected' : '' ?>><?= htmlspecialchars($t->tamano) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <label class="bmd-label-floating">Tamaño</label>
                                            </div>
                                        </div>
                                        <div class="col-md">
                                            <div class="form-group bmd-form-group">
                                                <select name="calle" class="form-select form-control">
                                                    <option value="">Todas las calles</option>
                                                    <?php foreach ($calles as $c): ?>
                                                    <option value="<?= (int)$c->id ?>" <?= ($calle == $c->id) ? 'selected' : '' ?>><?= htmlspecialchars($c->nombre_calle) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <label class="bmd-label-floating">Calle</label>
                                            </div>
                                        </div>
                                        <div class="col-md">
                                            <div class="form-group bmd-form-group">
                                                <input type="text" name="jefe" class="form-control" placeholder=" " value="<?php echo htmlspecialchars($jefe ?? '') ?>">
                                                <label class="bmd-label-floating">Jefe / Cédula</label>
                                            </div>
                                        </div>
                                        <div class="col-md">
                                            <div class="form-group bmd-form-group">
                                                <input type="number" name="stock_bajo" class="form-control solo-numeros" placeholder=" " min="0" maxlength="4" value="<?php echo htmlspecialchars($stock_bajo ?? '') ?>">
                                                <label class="bmd-label-floating">Stock ≤</label>
                                            </div>
                                        </div>
                                    </div>
                                    <hr style="border-color: #E9D8F0;" class="my-3">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-filtrar"><i class="fas fa-filter me-1"></i> Filtrar</button>
                                            <a href="<?php echo site_url('reportecilindros/limpiar') ?>" class="btn btn-limpiar"><i class="fas fa-undo me-1"></i> Limpiar</a>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <a href="<?php echo site_url('reportecilindros/pdf') ?>" class="btn btn-pdf" target="_blank"><i class="fas fa-file-pdf me-1"></i> PDF</a>
                                            <a href="<?php echo site_url('reportecilindros/excel') ?>" class="btn btn-excel"><i class="fas fa-file-excel me-1"></i> Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <!-- REPORTE -->
                        <?php if (!empty($jefes)): ?>
                        <?php foreach ($jefes as $j): ?>
                        <div class="reporte-section">
                            <div class="jefe-header d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?php echo htmlspecialchars(mb_convert_case($j->jefe_nombre . ' ' . $j->jefe_apellido, MB_CASE_UPPER)) ?></strong>
                                    <small class="ms-2">CI: <?php echo htmlspecialchars($j->jefe_cedula) ?></small>
                                    <small class="ms-2">— <?php echo htmlspecialchars($j->nombre_calle) ?></small>
                                </div>
                                <span class="stock-badge"><?php echo $j->stock_total ?> unidades</span>
                            </div>
                            <div class="d-flex flex-wrap gap-3 p-3">
                                <?php foreach ($j->cilindros_detalle as $det): ?>
                                <div class="cil-card">
                                    <strong><?php echo (int)$det->cantidad ?></strong>
                                    <span class="ms-1"><?php echo htmlspecialchars($det->tamano) ?></span>
                                    <div><small><?php echo htmlspecialchars($det->empresa) ?></small></div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>

                        <?php if ($total_paginas > 1): ?>
                        <nav class="mt-3">
                            <ul class="pagination justify-content-center">
                                <li class="page-item <?= ($pagina == 1) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="<?= site_url('reportecilindros?pagina=' . ($pagina - 1)) ?>">Anterior</a>
                                </li>
                                <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                                <li class="page-item <?= ($i == $pagina) ? 'active' : '' ?>">
                                    <a class="page-link" href="<?= site_url('reportecilindros?pagina=' . $i) ?>"><?= $i ?></a>
                                </li>
                                <?php endfor; ?>
                                <li class="page-item <?= ($pagina == $total_paginas) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="<?= site_url('reportecilindros?pagina=' . ($pagina + 1)) ?>">Siguiente</a>
                                </li>
                            </ul>
                        </nav>
                        <?php endif; ?>

                        <?php else: ?>
                        <div class="text-center text-muted py-4">No se encontraron cilindros</div>
                        <?php endif; ?>

                        <div class="text-center text-muted mt-3">
                            Total de Jefes: <?php echo $total_jefes ?>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("parcial/footer") ?>
