<?php $this->load->view("parcial/header") ?>
<link href="<?php echo base_url("assets/css/estilo.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">
<link href="<?php echo base_url("assets/css/select2.min.css") ?>" rel="stylesheet" />
<link href="<?php echo base_url("assets/css/select2-bootstrap-theme.min.css") ?>" rel="stylesheet" />

<div class="content">
    <?php $this->load->view("mensajes") ?>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="card mt-4">
                    <div class="card-header card-header-primary text-center">
                        <i class="fas fa-users me-2"></i>
                        <h4 class="card-title">Listado de Jefes de Familia</h4>
                        <p class="card-category">Gestión de información de jefes de familia</p>
                    </div>
                    <div class="card-body">

                        <!-- FILTROS -->
                        <form action="<?php echo site_url('reportejefe/search') ?>" method="POST">
                            <?= csrf_field() ?>
                            <div class="card border-0 shadow-sm rounded-3 mb-4">
                                <div class="card-body p-3 caja-filtros" style="background-color: #FAF5FC;">

                                    <div class="d-flex align-items-center mb-3">
                                        <i class="fas fa-filter me-2" style="color: #5B3A70;"></i>
                                        <h6 class="mb-0 fw-bold" style="color: #4A285D;">Filtros de Búsqueda</h6>
                                    </div>

                                    <!-- Fila 1 -->
                                    <div class="row g-3 mb-3">
                                        <div class="col-md">
                                            <div class="form-group bmd-form-group">
                                                <input type="text" name="cedula" class="form-control solo-numeros" maxlength="8" placeholder=" "
                                                    value="<?php echo htmlspecialchars($params['cedula'] ?? '') ?>">
                                                <label class="bmd-label-floating">Cédula</label>
                                            </div>
                                        </div>
                                        <div class="col-md">
                                            <div class="form-group bmd-form-group">
                                                <input type="text" name="edad_min" class="form-control solo-numeros" maxlength="3" placeholder=" "
                                                    value="<?php echo htmlspecialchars($params['edad_min'] ?? '') ?>">
                                                <label class="bmd-label-floating">Edad mínima</label>
                                            </div>
                                        </div>
                                        <div class="col-md">
                                            <div class="form-group bmd-form-group">
                                                <input type="text" name="edad_max" class="form-control solo-numeros" maxlength="3" placeholder=" "
                                                    value="<?php echo htmlspecialchars($params['edad_max'] ?? '') ?>">
                                                <label class="bmd-label-floating">Edad máxima</label>
                                            </div>
                                        </div>
                                        <div class="col-md">
                                            <div class="form-group bmd-form-group">
                                                <select name="genero" class="form-select form-control">
                                                    <option value="">Seleccione</option>
                                                    <option value="Masculino" <?= ($params['genero'] ?? '') == 'Masculino' ? 'selected' : '' ?>>Masculino</option>
                                                    <option value="Femenino" <?= ($params['genero'] ?? '') == 'Femenino' ? 'selected' : '' ?>>Femenino</option>
                                                </select>
                                                <label class="bmd-label-floating">Género</label>
                                            </div>
                                        </div>
                                        <div class="col-md">
                                            <div class="form-group bmd-form-group">
                                                <select name="calle" class="form-select form-control">
                                                    <option value="">Seleccione una calle</option>
                                                    <?php foreach ($calles as $c): ?>
                                                        <option value="<?= (int)$c->id ?>" <?= ($params['calle'] ?? '') == $c->id ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($c->nombre_calle) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <label class="bmd-label-floating">Calle</label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Fila 2 -->
                                    <div class="row g-3 mb-3">
                                        <div class="col-md">
                                            <div class="form-group bmd-form-group">
                                                <select name="discapacidad" class="form-select form-control">
                                                    <option value="">Seleccione</option>
                                                    <option value="SI" <?= ($params['discapacidad'] ?? '') == 'SI' ? 'selected' : '' ?>>Sí</option>
                                                    <option value="NO" <?= ($params['discapacidad'] ?? '') == 'NO' ? 'selected' : '' ?>>No</option>
                                                </select>
                                                <label class="bmd-label-floating">Discapacidad</label>
                                            </div>
                                        </div>
                                        <div class="col-md">
                                            <div class="form-group bmd-form-group">
                                                <select name="estudia" class="form-select form-control">
                                                    <option value="">Seleccione</option>
                                                    <option value="Si" <?= ($params['estudia'] ?? '') == 'Si' ? 'selected' : '' ?>>Sí</option>
                                                    <option value="No" <?= ($params['estudia'] ?? '') == 'No' ? 'selected' : '' ?>>No</option>
                                                </select>
                                                <label class="bmd-label-floating">Estudia</label>
                                            </div>
                                        </div>
                                        <div class="col-md">
                                            <div class="form-group bmd-form-group">
                                                <select name="trabaja" class="form-select form-control">
                                                    <option value="">Seleccione</option>
                                                    <option value="Si" <?= ($params['trabaja'] ?? '') == 'Si' ? 'selected' : '' ?>>Sí</option>
                                                    <option value="No" <?= ($params['trabaja'] ?? '') == 'No' ? 'selected' : '' ?>>No</option>
                                                </select>
                                                <label class="bmd-label-floating">Trabaja</label>
                                            </div>
                                        </div>
                                        <div class="col-md">
                                            <div class="form-group bmd-form-group">
                                                <select name="tipo_persona" class="form-select form-control">
                                                    <option value="">Seleccione</option>
                                                    <option value="todos" <?= ($params['tipo_persona'] ?? '') == 'todos' ? 'selected' : '' ?>>Todos</option>
                                                    <option value="jefe" <?= ($params['tipo_persona'] ?? '') == 'jefe' ? 'selected' : '' ?>>Solo Jefes</option>
                                                    <option value="carga" <?= ($params['tipo_persona'] ?? '') == 'carga' ? 'selected' : '' ?>>Solo Cargas</option>
                                                    <option value="lider" <?= ($params['tipo_persona'] ?? '') == 'lider' ? 'selected' : '' ?>>Líder de Calle</option>
                                                </select>
                                                <label class="bmd-label-floating">Tipo Persona</label>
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
                                            <a href="<?php echo site_url('reportejefe/search') ?>" class="btn btn-limpiar">
                                                <i class="fas fa-undo me-1"></i> Limpiar
                                            </a>
                                        </div>

                                        <div class="d-flex gap-2">
                                            <a href="<?php echo site_url('reportejefe/pdf') ?>" class="btn btn-pdf" target="_blank">
                                                <i class="fas fa-file-pdf me-1"></i> Exportar PDF
                                            </a>
                                            <a href="<?php echo site_url('reportejefe/excel') ?>" class="btn btn-excel">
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
                                        <th style="text-align:center">Nº</th>
                                        <th>Cédula</th>
                                        <th>Nombre</th>
                                        <th>Apellido</th>
                                        <th>Género</th>
                                        <th style="text-align:center">Edad</th>
                                        <th>Fecha Nacimiento</th>
                                        <th>Teléfono</th>
                                        <th>Correo</th>
                                        <th>Estado</th>
                                        <th>Municipio</th>
                                        <th>Parroquia</th>
                                        <th>Calle</th>
                                        <th>Código Carnet</th>
                                        <th>Serial Carnet</th>
                                        <th>Líder</th>
                                        <th>Discapacidad</th>
                                        <th>Nivel Estudio</th>
                                        <th>Estudia</th>
                                        <th>Qué estudia</th>
                                        <th>Trabaja</th>
                                        <th>Ocupación</th>
                                        <th>Sabe Leer</th>
                                        <th>Sabe Escribir</th>
                                        <th>Parentesco</th>
                                        <th>Total Carga</th>
                                        <th>Tipo Persona</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($jefes)): ?>
                                    <?php $n = 1; foreach ($jefes as $fila): ?>
                                    <tr>
                                        <td style="text-align:center"><?php echo $n++; ?></td>
                                        <td><?php echo htmlspecialchars($fila->cedula ?? '') ?></td>
                                        <td><strong><?php echo htmlspecialchars(mb_convert_case($fila->nombre, MB_CASE_UPPER)) ?></strong></td>
                                        <td><?php echo htmlspecialchars(mb_convert_case($fila->apellido, MB_CASE_UPPER)) ?></td>
                                        <td><?php echo htmlspecialchars($fila->genero ?? '') ?></td>
                                        <td style="text-align:center"><?php echo (int)$fila->edad ?></td>
                                        <td><?php echo (!empty($fila->fecha_de_nacimiento) && strtotime($fila->fecha_de_nacimiento)) ? date('d/m/Y', strtotime($fila->fecha_de_nacimiento)) : '-' ?></td>
                                        <td><?php echo htmlspecialchars($fila->telefono ?? '') ?></td>
                                        <td><?php echo htmlspecialchars($fila->correo ?? '') ?></td>
                                        <td><?php echo htmlspecialchars($fila->estado ?? '') ?></td>
                                        <td><?php echo htmlspecialchars($fila->municipio ?? '') ?></td>
                                        <td><?php echo htmlspecialchars($fila->parroquia ?? '') ?></td>
                                        <td><?php echo htmlspecialchars($fila->nombre_calle ?? '') ?></td>
                                        <td><?php echo htmlspecialchars($fila->codigo_carnet ?? '') ?></td>
                                        <td><?php echo htmlspecialchars($fila->serial_carnet ?? '') ?></td>
                                        <td style="text-align:center"><?php echo isset($fila->lider_de_calle) ? ($fila->lider_de_calle == 1 ? 'Sí' : 'No') : '' ?></td>
                                        <td><?php echo htmlspecialchars($fila->discapacidad ?? '') ?></td>
                                        <td><?php echo htmlspecialchars($fila->nivel_de_estudio ?? '') ?></td>
                                        <td><?php echo htmlspecialchars($fila->estudia ?? '') ?></td>
                                        <td><?php echo htmlspecialchars($fila->que_estudia ?? '') ?></td>
                                        <td><?php echo htmlspecialchars($fila->trabaja ?? '') ?></td>
                                        <td><?php echo htmlspecialchars($fila->ocupacion ?? '') ?></td>
                                        <td><?php echo htmlspecialchars($fila->sabe_leer ?? '') ?></td>
                                        <td><?php echo htmlspecialchars($fila->sabe_escribir ?? '') ?></td>
                                        <td><?php echo htmlspecialchars($fila->parentesco ?? '') ?></td>
                                        <td style="text-align:center"><strong><?php echo (int)$fila->total_carga ?></strong></td>
                                        <td>
                                            <?php if (($fila->tipo_persona ?? '') == 'Jefe'): ?>
                                                <span class="badge" style="background:#7C5CA5; color:#fff; font-size:0.7rem;">Jefe</span>
                                            <?php else: ?>
                                                <span class="badge" style="background:#C4A6D1; color:#333; font-size:0.7rem;">Carga</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php else: ?>
                                    <tr>
                                        <td colspan="27" class="text-center text-muted">No se encontraron registros</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>

                    <div class="card-footer text-muted text-center">
                        <?php
                        $tj = 0; $tc = 0; $tl = 0;
                        foreach ($jefes as $j) {
                            if (($j->tipo_persona ?? '') == 'Jefe') {
                                $tj++;
                                if (($j->lider_de_calle ?? 0) == 1) $tl++;
                            } else {
                                $tc++;
                            }
                        }
                        echo 'Total Jefes: ' . $tj . '  |  Líderes de Calle: ' . $tl . '  |  Total Cargas: ' . $tc . '  |  Total Registros: ' . count($jefes);
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo base_url("assets/js/select2.min.js") ?>"></script>
<script src="<?php echo base_url("assets/js/select2.es.min.js") ?>"></script>


<script src="<?php echo base_url("assets/js/listado_jefes.js?v=" . APPLICATION_VERSION) ?>"></script>

<?php $this->load->view("parcial/footer") ?>
