<?php $this->load->view("parcial/header") ?>
<link href="<?php echo base_url("assets/css/estilo.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">

<div class="content">
    <?php $this->load->view("mensajes") ?>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card mt-4">
                    <div class="card-header card-header-primary text-center">
                        <h4 class="card-title"><i class="fas fa-fire-flame-curved me-2"></i>Listado de Cilindros</h4>
                        <p class="card-category">Cilindros de gas agrupados por Jefe de Familia</p>
                    </div>
                    <div class="card-body">
                        <div id="listaJefes">
                        <?php if (!empty($agrupados)): ?>
                            <?php foreach ($agrupados as $jefe): ?>
                            <div class="card mb-3 border jefe-card" data-nombre="<?php echo strtolower($jefe->nombre . ' ' . $jefe->apellido) ?>" data-cedula="<?php echo strtolower($jefe->cedula) ?>">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center" style="cursor:pointer" data-bs-toggle="collapse" data-bs-target="#jefe_<?php echo $jefe->jefe_id ?>">
                                    <div>
                                        <strong><?php echo htmlspecialchars($jefe->nombre . ' ' . $jefe->apellido) ?></strong>
                                        <span class="text-muted ms-2">CI: <?php echo htmlspecialchars($jefe->cedula) ?></span>
                                    </div>
                                    <div>
                                        <span class="badge bg-primary"><?php echo count($jefe->cilindros) ?> cilindro(s)</span>
                                        <a href="<?php echo site_url('cilindro/editar_jefe/' . $jefe->jefe_id) ?>" class="btn btn-sm btn-outline-primary ms-2" title="Editar"><i class="fas fa-edit"></i></a>
                                        <a href="<?php echo site_url('cilindro/eliminar_jefe/' . $jefe->jefe_id) ?>" class="btn btn-sm btn-outline-danger ms-1" title="Eliminar" onclick="return confirm('¿Eliminar todos los cilindros de este jefe?')"><i class="fas fa-trash"></i></a>
                                        <i class="fas fa-chevron-down ms-2"></i>
                                    </div>
                                </div>
                                <div class="collapse" id="jefe_<?php echo $jefe->jefe_id ?>">
                                    <div class="card-body p-0">
                                        <table class="table table-sm table-striped mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Empresa</th>
                                                    <th>Tipo Boca</th>
                                                    <th>Tamaño</th>
                                                    <th class="text-center">Cantidad</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($jefe->cilindros as $c): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($c->empresa ?? '') ?></td>
                                                    <td><?php echo htmlspecialchars($c->tipo_de_boca ?? '') ?></td>
                                                    <td><?php echo htmlspecialchars($c->tamano ?? '') ?></td>
                                                    <td class="text-center"><strong><?php echo (int)$c->cantidad ?></strong></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                            <tfoot>
                                                <tr class="table-active">
                                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                                    <td class="text-center"><strong><?php echo $jefe->total_cant ?></strong></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center text-muted py-4">No se encontraron cilindros registrados</div>
                        <?php endif; ?>
                        </div>

                        <?php if ($total_paginas > 1): ?>
                        <nav class="mt-3">
                            <ul class="pagination justify-content-center">
                                <li class="page-item <?= ($pagina == 1) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="<?= site_url('cilindro/listar?pagina=' . ($pagina - 1)) ?>">Anterior</a>
                                </li>
                                <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                                <li class="page-item <?= ($i == $pagina) ? 'active' : '' ?>">
                                    <a class="page-link" href="<?= site_url('cilindro/listar?pagina=' . $i) ?>"><?= $i ?></a>
                                </li>
                                <?php endfor; ?>
                                <li class="page-item <?= ($pagina == $total_paginas) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="<?= site_url('cilindro/listar?pagina=' . ($pagina + 1)) ?>">Siguiente</a>
                                </li>
                            </ul>
                        </nav>
                        <?php endif; ?>
                    </div>

                    <div class="text-center mt-3 mb-3">
                        <a href="<?php echo site_url('cilindro/create') ?>" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Registrar Cilindro
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("parcial/footer") ?>
