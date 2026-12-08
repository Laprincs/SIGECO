<?php $this->load->view("parcial/header"); ?>

<link href="<?php echo base_url("assets/css/estilo.css?v=12" . APPLICATION_VERSION) ?>" rel="stylesheet">
<link href="<?php echo base_url("assets/css/material-icons.css") ?>" rel="stylesheet">


<div class="container-fluid">
    <div class="row justify-content-center">
        <?php $this->load->view("mensajes"); ?>

        <div class="col-lg-12">
            <div class="card mt-4 shadow-sm">
                <!-- Header morado centrado con título -->
                <div class="card-header card-header-primary text-center">
                    <span class="material-icons me-2" style="vertical-align: middle;">people</span>
                    <div style="display:inline-block; vertical-align:middle;">
                        <h4 class="card-title mb-0">Listado de Jornadas</h4>
                        <p class="card-category mb-0">Gestión de información de Jornadas</p>
                    </div>
                </div>

                <div class="card-body">
                    <form action="<?php echo site_url("reportejornada/search") ?>" method="POST">
                        <?= csrf_field() ?>

                        <div class="row g-3">

                            <!-- IZQUIERDA: CAJA DE FILTROS -->
                            <div class="col-md-9">
                                <div class="caja-filtros h-100 d-flex flex-column justify-content-between">

                                    <!-- FILA 1: 3 campos -->
                                    <div class="row g-3 mb-1">
                                        <div class="col-md-4">
                                            <div class="form-group bmd-form-group <?= !empty(@$Jefe->cedula)?'is-filled':'' ?>">
                                                <input type="text" name="cedula" maxlength="8" value="<?= @$Jefe->cedula ?>"
                                                    class="form-control solo-numeros" placeholder=" ">
                                                <label class="bmd-label-floating">Cédula</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group bmd-form-group">
                                                <input type="date" name="fecha_in" value="<?php echo @$fecha_in ?>" class="form-control" placeholder=" ">
                                                <label class="bmd-label-floating">Fecha inicio</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group bmd-form-group">
                                                <input type="date" name="fecha_out" value="<?php echo @$fecha_out ?>" class="form-control" placeholder=" ">
                                                <label class="bmd-label-floating">Fecha hasta</label>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- DERECHA: BOTONES -->
                            <div class="col-md-3">
                                <div class="caja-filtros h-100 d-flex align-items-center">
                                    <div class="row g-2 w-100">
                                        <div class="col-6">
                                            <a href="<?php echo site_url("reportejornada/limpiar_search") ?>"
                                                class="btn btn-limpiar btn-sm w-100">
                                                <i class="fas fa-times"></i> Limpiar
                                            </a>
                                        </div>
                                        <div class="col-6">
                                            <button type="submit" class="btn btn-filtrar btn-sm w-100">
                                                <i class="fas fa-search"></i> Buscar
                                            </button>
                                        </div>
                                        <div class="col-6">
                                            <a href="<?php echo site_url("reporte/listado_jornada") ?>"
                                                class="btn btn-pdf btn-sm w-100">
                                                <i class="fas fa-file-pdf"></i> PDF
                                            </a>
                                        </div>
                                        <div class="col-6">
                                            <a href="<?php echo site_url("reporte/excel_jornada") ?>"
                                                class="btn btn-excel btn-sm w-100">
                                                <i class="fas fa-file-excel"></i> Excel
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </form>

                    <div class="table-responsive mt-4">
                        <table id="tabla" class="table mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">N° Jornada</th>
                                    <th scope="col">Estado</th>
                                    <th scope="col">Cédula</th>
                                    <th scope="col">Nombre</th>
                                    <th scope="col">Apellido</th>
                                    <th scope="col">Calle</th>
                                    <th scope="col">Método de Pago</th>
                                    <th scope="col">Fecha</th>
                                    <th scope="col">Cilindros</th>
                                    <th scope="col">Unidades</th>
                                    <th scope="col">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($lista as $listas) { ?>
                                <tr>
                                    <td><strong>#<?php echo (int)$listas->numero_jornada ?></strong></td>
                                    <td>
                                        <?php if ($listas->estado == 'abierta'): ?>
                                            <span class="badge bg-success">Abierta</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Cerrada</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($listas->cedula) ?></td>
                                    <td><?php echo htmlspecialchars($listas->nombre) ?></td>
                                    <td><?php echo htmlspecialchars($listas->apellido) ?></td>
                                    <td><?php echo htmlspecialchars($listas->nombre_calle) ?></td>
                                    <td><?php echo htmlspecialchars($listas->metodo_pago) ?></td>
                                    <td><?php echo htmlspecialchars($listas->fecha_registro) ?></td>
                                    <td style="white-space: nowrap;">
                                        <?php
                                        $det = json_decode($listas->detalle_json, true);
                                        if ($det) {
                                            echo '<ul class="mb-0 ps-3" style="list-style-type: disc; font-size: 0.85rem;">';
                                            foreach ($det as $item) {
                                                echo '<li style="white-space: nowrap;">' . $item['cantidad'] . ' ' . htmlspecialchars($item['tamano']) . ($item['cantidad'] > 1 ? 's' : '') . '</li>';
                                            }
                                            echo '</ul>';
                                        } else {
                                            echo htmlspecialchars($listas->tamano) . ' x ' . (int)$listas->cantidad_compra;
                                        }
                                        ?>
                                    </td>
                                    <td><?php echo (int)$listas->cantidad_compra ?></td>
                                    <td>Bs. <?php echo number_format($listas->precio, 2) ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
        <?php $this->load->view("parcial/footer") ?>
