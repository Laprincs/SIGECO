<?php $this->load->view("parcial/header"); ?>

<link href="<?php echo base_url("assets/css/estilo.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">
<script>
    window.CATALOGOS = <?= json_encode([
        "tipo_discapacidad" => $catalogos["tipo_discapacidad"],
        "que_estudia" => $catalogos["que_estudia"],
        "nivel_de_estudio" => $catalogos["nivel_de_estudio"],
        "ocupacion" => $catalogos["ocupacion"],
        "parentesco" => $catalogos["parentesco"],
    ], JSON_UNESCAPED_UNICODE) ?>;
</script>
<script defer src="<?php echo base_url("assets/js/jefe_familia.js?v=" . APPLICATION_VERSION) ?>"></script>


    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="alert-danger"><?php $this->load->view("mensajes") ?></div>
            <div class="col-md-10">
                <div class="card mt-4">
                    <div class="card-header card-header-primary text-center">
                        <h4 class="card-title">
                            <?= !empty(@$Jefe->id) ? 'Editar Jefe de Familia' : 'Registro de Jefe de Familia' ?></h4>
                        <p class="card-category">
                            <?php
                            $currentStep = isset($_GET['step']) ? (int)$_GET['step'] : 1;
                            switch ($currentStep) {
                                case 1:
                                    echo 'Datos Personales';
                                    break;
                                case 2:
                                    echo 'Dirección de Habitación';
                                    break;
                                case 3:
                                    echo 'Antecedentes Médicos';
                                    break;
                                case 4:
                                    echo 'Datos Académicos';
                                    break;
                                case 5:
                                    echo 'Carga Familiar';
                                    break;
                            }
                            ?>
                        </p>
                    </div>

                    <div class="card-body card-compact">
                        <form action="<?php echo site_url('jefe/save/' . @$id) ?>" method="POST" novalidate>
                            <?= csrf_field() ?>
                            <?php if (!empty(@$Jefe->id)): ?>
                            <input type="hidden" name="id" value="<?= @$Jefe->id ?>">
                            <?php endif; ?>

                            <!-- PASO 1: Datos Personales -->
                            <div class="step <?= $currentStep == 1 ? '' : 'd-none' ?>" id="step1">
                                <div class="row g-3">
                                    <!-- Fila 1 (3 campos): identidad -->
                                    <div class="col-md-4">
                                        <div
                                            class="form-group bmd-form-group <?= !empty(@$Jefe->cedula) ? 'is-filled' : '' ?>">
                                            <input type="text" name="cedula" maxlength="8" value="<?= @$Jefe->cedula ?>"
                                                class="form-control solo-numeros" placeholder=" ">
                                            <label class="bmd-label-floating">Cédula</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div
                                            class="form-group bmd-form-group <?= !empty(@$Jefe->nombre) ? 'is-filled' : '' ?>">
                                            <input type="text" name="nombre" maxlength="25"
                                                value="<?= @$Jefe->nombre ?>" class="form-control solo-letras" placeholder=" ">
                                            <label class="bmd-label-floating">Nombres</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div
                                            class="form-group bmd-form-group <?= !empty(@$Jefe->apellido) ? 'is-filled' : '' ?>">
                                            <input type="text" name="apellido" maxlength="25"
                                                value="<?= @$Jefe->apellido ?>" class="form-control solo-letras" placeholder=" ">
                                            <label class="bmd-label-floating">Apellidos</label>
                                        </div>
                                    </div>

                                    <!-- Fila 2 (3 campos): nacimiento -->
                                    <div class="col-md-4">
                                        <div
                                            class="form-group bmd-form-group <?= !empty(@$Jefe->fecha_de_nacimiento) ? 'is-filled' : '' ?>">
                                            <input type="date" name="fecha_de_nacimiento"
                                                value="<?= @$Jefe->fecha_de_nacimiento ?: '' ?>" class="form-control"
                                                onchange="calcularEdad(this.value)" required>
                                            <label class="bmd-label-floating">Fecha de Nacimiento</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div
                                            class="form-group bmd-form-group <?= !empty(@$Jefe->edad) ? 'is-filled' : '' ?>">
                                            <input type="text" name="edad" id="edad" value="<?= @$Jefe->edad ?>"
                                                readonly class="form-control" placeholder=" ">
                                            <label class="bmd-label-floating">Edad</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group bmd-form-group">
                                            <select name="genero" class="form-select form-control" required>
                                                <option value="" disabled
                                                    <?= empty(@$Jefe->genero) ? 'selected' : '' ?>>
                                                    Seleccione
                                                </option>
                                                <option value="Masculino"
                                                    <?= @$Jefe->genero == 'Masculino' ? 'selected' : '' ?>>
                                                    Masculino
                                                </option>
                                                <option value="Femenino"
                                                    <?= @$Jefe->genero == 'Femenino' ? 'selected' : '' ?>>
                                                    Femenino
                                                </option>
                                            </select>
                                            <label class="bmd-label-floating">Género</label>
                                        </div>
                                    </div>

                                    <!-- Fila 3 (4 campos): contacto y documento de identidad -->
                                    <div class="col-md-3">
                                        <div
                                            class="form-group bmd-form-group <?= !empty(@$Jefe->telefono) ? 'is-filled' : '' ?>">
                                            <input type="text" name="telefono" maxlength="11"
                                                value="<?= @$Jefe->telefono ?>" class="form-control solo-numeros" placeholder=" ">
                                            <label class="bmd-label-floating">Teléfono</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div
                                            class="form-group bmd-form-group <?= !empty(@$Jefe->correo) ? 'is-filled' : '' ?>">
                                            <input type="email" name="correo" value="<?= @$Jefe->correo ?>"
                                                class="form-control" placeholder=" ">
                                            <label class="bmd-label-floating">Correo</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div
                                            class="form-group bmd-form-group <?= !empty(@$Jefe->codigo_carnet) ? 'is-filled' : '' ?>">
                                            <input type="text" name="codigo_carnet"
                                                value="<?= @$Jefe->codigo_carnet ?>" class="form-control solo-numeros"
                                                placeholder=" " maxlength="10">
                                            <label class="bmd-label-floating">Código Carnet</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div
                                            class="form-group bmd-form-group <?= !empty(@$Jefe->serial_carnet) ? 'is-filled' : '' ?>">
                                            <input type="text" name="serial_carnet"
                                                value="<?= @$Jefe->serial_carnet ?>" class="form-control solo-numeros"
                                                placeholder=" " maxlength="20">
                                            <label class="bmd-label-floating">Serial Carnet</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3 text-end">
                                    <button type="button" class="btn btn-primary"
                                        onclick="nextStep()">Siguiente</button>
                                </div>
                            </div>

                            <!-- PASO 2: Dirección de Habitación -->
                            <div class="step <?= $currentStep == 2 ? '' : 'd-none' ?>" id="step2">
                                <div class="row g-3">

                                    <div class="col-md-4">
                                        <div
                                            class="form-group bmd-form-group <?= !empty(@$Jefe->calle_id) ? 'is-filled' : '' ?>">
                                            <select name="calle_id" class="form-select form-control" required>
                                                <option value="" disabled
                                                    <?= empty(@$Jefe->calle_id) ? 'selected' : '' ?>>
                                                    Seleccione una calle</option>
                                                <?php foreach ($calles as $calle): ?>
                                                <option value="<?php echo $calle->id; ?>"
                                                    <?= (isset($Jefe->calle_id) && $Jefe->calle_id == $calle->id) ? 'selected' : '' ?>>
                                                    <?php echo $calle->nombre_calle; ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <label class="bmd-label-floating">Calle</label>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group bmd-form-group">
                                            <input type="text" name="numero_de_casa"
                                                value="<?= @$Jefe->numero_de_casa ?>" class="form-control solo-numeros"
                                                placeholder=" " maxlength="5">
                                            <label class="bmd-label-floating">Número de Casa</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group bmd-form-group">
                                            <select name="municipio" class="form-select form-control" required>
                                                <option value="" disabled
                                                    <?= empty(@$Jefe->municipio_id) ? 'selected' : '' ?>>Seleccione
                                                </option>
                                                <?php foreach ($catalogos['municipio'] as $op): ?>
                                                <option value="<?= $op->id ?>"
                                                    <?= (isset($Jefe->municipio_id) && $Jefe->municipio_id == $op->id) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($op->valor) ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <label class="bmd-label-floating">Municipio</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group bmd-form-group">
                                            <select name="parroquia" class="form-select form-control" required>
                                                <option value="" disabled
                                                    <?= empty(@$Jefe->parroquia_id) ? 'selected' : '' ?>>Seleccione
                                                </option>
                                                <?php foreach ($catalogos['parroquia'] as $op): ?>
                                                <option value="<?= $op->id ?>"
                                                    <?= (isset($Jefe->parroquia_id) && $Jefe->parroquia_id == $op->id) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($op->valor) ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <label class="bmd-label-floating">Parroquia</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group bmd-form-group">
                                            <select name="estado" class="form-select form-control" required>
                                                <option value="" disabled
                                                    <?= empty(@$Jefe->estado_id) ? 'selected' : '' ?>>Seleccione
                                                </option>
                                                <?php foreach ($catalogos['estado'] as $op): ?>
                                                <option value="<?= $op->id ?>"
                                                    <?= (isset($Jefe->estado_id) && $Jefe->estado_id == $op->id) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($op->valor) ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <label class="bmd-label-floating">Estado</label>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group-radio">
                                            <label>¿Es líder de calle?</label>
                                            <div class="radio-options">
                                                <input type="radio" name="lider_de_calle" value="Sí" id="lider-si"
                                                    <?= @$Jefe->lider_de_calle == 'Sí' ? 'checked' : '' ?>>
                                                <label for="lider-si">Sí</label>

                                                <input type="radio" name="lider_de_calle" value="No" id="lider-no"
                                                    <?= @$Jefe->lider_de_calle == 'No' ? 'checked' : '' ?>>
                                                <label for="lider-no">No</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <button type="button" class="btn btn-secondary-custom"
                                        onclick="prevStep()">Atrás</button>
                                    <button type="button" class="btn btn-primary float-end"
                                        onclick="nextStep()">Siguiente</button>
                                </div>
                            </div>

                            <!-- PASO 3: Antecedentes Médicos -->
                            <div class="step <?= $currentStep == 3 ? '' : 'd-none' ?>" id="step3">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div
                                            class="form-group bmd-form-group <?= !empty(@$Jefe->discapacidad) ? 'is-filled' : '' ?>">
                                            <select name="discapacidad" id="discapacidad"
                                                class="form-select form-control" required
                                                onchange="toggleTipoDiscapacidad(this.value)">
                                                <option value="" disabled
                                                    <?= empty(@$Jefe->discapacidad) ? 'selected' : '' ?>>Seleccione
                                                </option>
                                                <option value="Sí"
                                                    <?= @$Jefe->discapacidad == 'Sí' ? 'selected' : '' ?>>Sí
                                                </option>
                                                <option value="No"
                                                    <?= @$Jefe->discapacidad == 'No' ? 'selected' : '' ?>>No
                                                </option>
                                            </select>
                                            <label class="bmd-label-floating">¿Tiene alguna discapacidad?</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6" id="tipoDiscapacidadContainer"
                                        style="display:<?= (@$Jefe->discapacidad == 'Sí') ? 'block' : 'none' ?>;">
                                        <div class="form-group bmd-form-group">
                                            <select name="tipo_discapacidad" class="form-select form-control">
                                                <option value=""
                                                    <?= empty(@$Jefe->tipo_discapacidad_id) ? 'selected' : '' ?>>
                                                    Seleccione
                                                </option>
                                                <?php foreach ($catalogos['tipo_discapacidad'] as $op): ?>
                                                <option value="<?= $op->id ?>"
                                                    <?= (isset($Jefe->tipo_discapacidad_id) && $Jefe->tipo_discapacidad_id == $op->id) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($op->valor) ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <label class="bmd-label-floating">Tipo de discapacidad</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <button type="button" class="btn btn-secondary-custom"
                                        onclick="prevStep()">Atrás</button>
                                    <button type="button" class="btn btn-primary float-end"
                                        onclick="nextStep()">Siguiente</button>
                                </div>
                            </div>

                            <!-- PASO 4: Datos Académicos -->
                            <div class="step <?= $currentStep == 4 ? '' : 'd-none' ?>" id="step4">
                                <div class="row g-3">

                                    <div class="col-md-4">
                                        <div
                                            class="form-group bmd-form-group <?= !empty(@$Jefe->nivel_de_estudio_id) ? 'is-filled' : '' ?>">
                                            <select name="nivel_de_estudio" class="form-select form-control" required>
                                                <option value="" disabled
                                                    <?= empty(@$Jefe->nivel_de_estudio_id) ? 'selected' : '' ?>>
                                                    Seleccione
                                                </option>
                                                <?php foreach ($catalogos['nivel_de_estudio'] as $op): ?>
                                                <option value="<?= $op->id ?>"
                                                    <?= (isset($Jefe->nivel_de_estudio_id) && $Jefe->nivel_de_estudio_id == $op->id) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($op->valor) ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>

                                            <label class="bmd-label-floating">Nivel de estudio</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group-radio">
                                            <label>¿Sabe leer?</label>
                                            <div class="radio-options">
                                                <input type="radio" name="sabe_leer" value="Sí" id="leer-si"
                                                    <?= @$Jefe->sabe_leer == 'Sí' ? 'checked' : '' ?>>
                                                <label for="leer-si">Sí</label>

                                                <input type="radio" name="sabe_leer" value="No" id="leer-no"
                                                    <?= @$Jefe->sabe_leer == 'No' ? 'checked' : '' ?>>
                                                <label for="leer-no">No</label>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group-radio">
                                            <label>¿Sabe escribir?</label>
                                            <div class="radio-options">
                                                <input type="radio" name="sabe_escribir" value="Sí" id="escribir-si"
                                                    <?= @$Jefe->sabe_escribir == 'Sí' ? 'checked' : '' ?>>
                                                <label for="escribir-si">Sí</label>

                                                <input type="radio" name="sabe_escribir" value="No" id="escribir-no"
                                                    <?= @$Jefe->sabe_escribir == 'No' ? 'checked' : '' ?>>
                                                <label for="escribir-no">No</label>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="col-md-6">
                                        <div
                                            class="form-group bmd-form-group <?= !empty(@$Jefe->estudia) ? 'is-filled' : '' ?>">
                                            <select name="estudia" id="estudia" class="form-select form-control"
                                                required onchange="toggleEstudiaJefe(this.value)">
                                                <option value="" disabled
                                                    <?= empty(@$Jefe->estudia) ? 'selected' : '' ?>>Seleccione</option>
                                                <option value="Sí" <?= @$Jefe->estudia == 'Sí' ? 'selected' : '' ?>>Sí
                                                </option>
                                                <option value="No" <?= @$Jefe->estudia == 'No' ? 'selected' : '' ?>>No
                                                </option>
                                            </select>
                                            <label class="bmd-label-floating">¿Estudia?</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6" id="estudiaContainer"
                                        style="display: <?= (@$Jefe->estudia == 'Sí') ? 'block' : 'none' ?>;">
                                        <div class="form-group bmd-form-group">
                                            <select name="que_estudia" class="form-select form-control">
                                                <option value=""
                                                    <?= empty(@$Jefe->que_estudia_id) ? 'selected' : '' ?>>
                                                    Seleccione
                                                </option>
                                                <?php foreach ($this->Jefe->agrupar_catalogo($catalogos['que_estudia']) as $nombreGrupo => $opciones): ?>
                                                <?php if ($nombreGrupo !== ''): ?>
                                                <optgroup label="<?= htmlspecialchars($nombreGrupo, ENT_QUOTES, 'UTF-8') ?>">
                                                <?php endif; ?>
                                                    <?php foreach ($opciones as $op): ?>
                                                    <option value="<?= $op->id ?>"
                                                        <?= (isset($Jefe->que_estudia_id) && $Jefe->que_estudia_id == $op->id) ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($op->valor, ENT_QUOTES, 'UTF-8') ?>
                                                    </option>
                                                    <?php endforeach; ?>
                                                <?php if ($nombreGrupo !== ''): ?>
                                                </optgroup>
                                                <?php endif; ?>
                                                <?php endforeach; ?>
                                            </select>
                                            <label class="bmd-label-floating">¿Qué estudia?</label>
                                        </div>
                                    </div>





                                    <div class="col-md-6">
                                        <div
                                            class="form-group bmd-form-group <?= !empty(@$Jefe->trabaja) ? 'is-filled' : '' ?>">
                                            <select name="trabaja" id="jefe_trabaja" class="form-select form-control"
                                                required onchange="toggleTrabajaJefe(this.value)">
                                                <option value="" disabled
                                                    <?= empty(@$Jefe->trabaja) ? 'selected' : '' ?>>Seleccione</option>
                                                <option value="Sí" <?= @$Jefe->trabaja == 'Sí' ? 'selected' : '' ?>>Sí
                                                </option>
                                                <option value="No" <?= @$Jefe->trabaja == 'No' ? 'selected' : '' ?>>No
                                                </option>
                                            </select>
                                            <label class="bmd-label-floating">¿Trabaja?</label>
                                        </div>

                                    </div>
                                    <div class="col-md-6" id="trabajaContainer"
                                        style="display: <?= (@$Jefe->trabaja == 'Sí') ? 'block' : 'none' ?>;">
                                        <div class="form-group bmd-form-group">
                                            <select name="ocupacion" class="form-select form-control">
                                                <option value=""
                                                    <?= empty(@$Jefe->ocupacion_id) ? 'selected' : '' ?>>
                                                    Seleccione
                                                </option>
                                                <?php foreach ($catalogos['ocupacion'] as $op): ?>
                                                <option value="<?= $op->id ?>"
                                                    <?= (isset($Jefe->ocupacion_id) && $Jefe->ocupacion_id == $op->id) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($op->valor) ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <label class="bmd-label-floating">Ocupación</label>
                                        </div>
                                    </div>


                                </div>
                                <div class="mt-3">
                                    <button type="button" class="btn btn-secondary-custom"
                                        onclick="prevStep()">Atrás</button>
                                    <button type="button" class="btn btn-primary float-end"
                                        onclick="nextStep()">Siguiente</button>
                                </div>
                            </div>

                            <!-- Paso 5: Carga Familiar -->
                            <div class="step <?= $currentStep == 5 ? '' : 'd-none' ?>" id="step5">
                                <h5 class="mb-3 text-center">Agregar Carga Familiar</h5>

                                <?php
                                // Tomar datos de sesión si hubo errores, o datos existentes si es edición
                                $cf_data = $this->session->flashdata("cf_data") ?? [];
                                if (empty($cf_data) && isset($cargas)) {
                                    $cf_data = $cargas;
                                }
                                $step = isset($_GET['step']) ? $_GET['step'] : 5; // paso actual
                                ?>

                                <div class="table-responsive" style="max-width:1000px; margin:auto; overflow-x:auto;">
                                    <table id="tablaCargaFamiliar" class="table table-bordered table-striped mb-0 tam"
                                        style="min-width:1000px; ">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="min-width:150px;">Nombres</th>
                                                <th style="min-width:150px;">Apellidos</th>
                                                <th style="min-width:120px;">Cédula</th>
                                                <th style="min-width:120px;">Fecha de Nacimiento</th>
                                                <th style="min-width:80px;">Edad</th>
                                                <th style="min-width:120px;">Género</th>
                                                <th style="min-width:130px;">Teléfono</th>
                                                <th style="min-width:150px;">Correo</th>
                                                <th style="min-width:120px;">Discapacidad</th>
                                                <th style="min-width:150px;">Tipo discapacidad</th>
                                                <th style="min-width:120px;">Estudia</th>
                                                <th style="min-width:150px;">Qué estudia</th>
                                                <th style="min-width:120px;">Nivel estudio</th>
                                                <th style="min-width:120px;">Sabe leer</th>
                                                <th style="min-width:120px;">Sabe escribir</th>
                                                <th style="min-width:120px;">Trabaja</th>
                                                <th style="min-width:150px;">Ocupación</th>
                                                <th style="min-width:120px;">Parentesco</th>
                                                <th style="min-width:60px;">Eliminar</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($cf_data)): ?>
                                            <?php foreach ($cf_data as $cf): ?>
                                            <tr>
                                                <td>
                                                    <input type="hidden" name="cf_id[]" value="<?= $cf->id ?? '' ?>">
                                                    <input type="text" name="cf_nombre[]"
                                                        value="<?= $cf->nombre ?? '' ?>"
                                                        class="form-control form-control-sm solo-letras" maxlength="25" required>
                                                </td>
                                                <td><input type="text" name="cf_apellido[]"
                                                        value="<?= $cf->apellido ?? '' ?>"
                                                        class="form-control form-control-sm solo-letras" maxlength="25" required></td>
                                                <td><input type="text" name="cf_cedula[]"
                                                        value="<?= $cf->cedula ?? '' ?>"
                                                        class="form-control form-control-sm solo-numeros" maxlength="8" required></td>

                                                <td><input type="date" name="cf_fecha_de_nacimiento[]"
                                                        value="<?= $cf->fecha_de_nacimiento ?? '' ?>"
                                                        class="form-control form-control-sm"
                                                        onchange="calcularEdadParaFila(this)"></td>
                                                <td><input type="text" name="cf_edad[]" value="<?= $cf->edad ?? '' ?>"
                                                        class="form-control form-control-sm" readonly></td>

                                                <td>
                                                    <select name="cf_genero[]" class="form-select form-select-sm">
                                                        <option value=""></option>
                                                        <option value="Masculino"
                                                            <?= (@$cf->genero=='Masculino')?'selected':'' ?>>
                                                            Masculino
                                                        </option>
                                                        <option value="Femenino"
                                                            <?= (@$cf->genero=='Femenino')?'selected':'' ?>>Femenino
                                                        </option>
                                                    </select>
                                                </td>

                                                <td><input type="text" name="cf_telefono[]"
                                                        value="<?= $cf->telefono ?? '' ?>"
                                                        class="form-control form-control-sm solo-numeros" maxlength="11">
                                                </td>
                                                <td><input type="email" name="cf_correo[]"
                                                        value="<?= $cf->correo ?? '' ?>"
                                                        class="form-control form-control-sm">
                                                </td>

                                                <td>
                                                    <select name="cf_discapacidad[]" onchange="toggleTipoDiscFila(this)"
                                                        class="form-select form-select-sm">
                                                        <option value=""></option>
                                                        <option value="Sí"
                                                            <?= (@$cf->discapacidad=='Sí')?'selected':'' ?>>
                                                            Sí</option>
                                                        <option value="No"
                                                            <?= (@$cf->discapacidad=='No')?'selected':'' ?>>
                                                            No</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select name="cf_tipo_discapacidad[]"
                                                        class="form-select form-select-sm">
                                                        <option value=""></option>
                                                        <?php foreach ($catalogos['tipo_discapacidad'] as $op): ?>
                                                        <option value="<?= $op->id ?>"
                                                            <?= (@$cf->tipo_discapacidad_id == $op->id) ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($op->valor) ?>
                                                        </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </td>

                                                <td>
                                                    <select name="cf_estudia[]" onchange="toggleEstudiaFila(this)"
                                                        class="form-select form-select-sm">
                                                        <option value=""></option>
                                                        <option value="Sí" <?= (@$cf->estudia=='Sí')?'selected':'' ?>>Sí
                                                        </option>
                                                        <option value="No" <?= (@$cf->estudia=='No')?'selected':'' ?>>No
                                                        </option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select name="cf_que_estudia[]"
                                                        class="form-select form-select-sm">
                                                        <option value=""></option>
                                                        <?php foreach ($this->Jefe->agrupar_catalogo($catalogos['que_estudia']) as $nombreGrupo => $opciones): ?>
                                                        <?php if ($nombreGrupo !== ''): ?>
                                                        <optgroup label="<?= htmlspecialchars($nombreGrupo, ENT_QUOTES, 'UTF-8') ?>">
                                                        <?php endif; ?>
                                                            <?php foreach ($opciones as $op): ?>
                                                            <option value="<?= $op->id ?>"
                                                                <?= (@$cf->que_estudia_id == $op->id) ? 'selected' : '' ?>>
                                                                <?= htmlspecialchars($op->valor, ENT_QUOTES, 'UTF-8') ?>
                                                            </option>
                                                            <?php endforeach; ?>
                                                        <?php if ($nombreGrupo !== ''): ?>
                                                        </optgroup>
                                                        <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </td>

                                                <td>
                                                    <select name="cf_nivel_de_estudio[]"
                                                        class="form-select form-select-sm">
                                                        <option value=""></option>
                                                        <?php foreach ($catalogos['nivel_de_estudio'] as $op): ?>
                                                        <option value="<?= $op->id ?>"
                                                            <?= (@$cf->nivel_de_estudio_id == $op->id) ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($op->valor) ?>
                                                        </option>
                                                        <?php endforeach; ?>
                                                    </select>

                                                </td>

                                                <td>
                                                    <select name="cf_sabe_leer[]" class="form-select form-select-sm">
                                                        <option value="">--</option>
                                                        <option value="Sí" <?= (@$cf->sabe_leer=='Sí')?'selected':'' ?>>
                                                            Sí
                                                        </option>
                                                        <option value="No" <?= (@$cf->sabe_leer=='No')?'selected':'' ?>>
                                                            No
                                                        </option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select name="cf_sabe_escribir[]"
                                                        class="form-select form-select-sm">
                                                        <option value=""></option>
                                                        <option value="Sí"
                                                            <?= (@$cf->sabe_escribir=='Sí')?'selected':'' ?>>
                                                            Sí</option>
                                                        <option value="No"
                                                            <?= (@$cf->sabe_escribir=='No')?'selected':'' ?>>
                                                            No</option>
                                                    </select>
                                                </td>

                                                <td>
                                                    <select name="cf_trabaja[]" onchange="toggleTrabajaFila(this)"
                                                        class="form-select form-select-sm">
                                                        <option value=""></option>
                                                        <option value="Sí" <?= (@$cf->trabaja=='Sí')?'selected':'' ?>>Sí
                                                        </option>
                                                        <option value="No" <?= (@$cf->trabaja=='No')?'selected':'' ?>>No
                                                        </option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select name="cf_ocupacion[]"
                                                        class="form-select form-select-sm">
                                                        <option value=""></option>
                                                        <?php foreach ($catalogos['ocupacion'] as $op): ?>
                                                        <option value="<?= $op->id ?>"
                                                            <?= (@$cf->ocupacion_id == $op->id) ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($op->valor) ?>
                                                        </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </td>

                                                <td>
                                                    <select name="cf_parentesco[]"
                                                        class="form-select form-select-sm" required>
                                                        <option value=""></option>
                                                        <?php foreach ($catalogos['parentesco'] as $op): ?>
                                                        <option value="<?= $op->id ?>"
                                                            <?= (@$cf->parentesco_id == $op->id) ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($op->valor) ?>
                                                        </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </td>

                                                <td>
                                                    <?php if (!empty($cf->id)): ?>
                                                    <a href="<?= site_url('jefe/eliminar_carga/' . $cf->id . '?jefe_id=' . $Jefe->id . '&step=' . $step) ?>"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('¿Seguro que quieres eliminar este registro?');">X</a>
                                                    <?php else: ?>
                                                    <button type="button" class="btn btn-danger btn-sm"
                                                        onclick="eliminarFila(this)">X</button>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>

                                    </table>
                                </div>

                                <button type="button" class="btn btn-primary" style="margin-top: 15px;"
                                    onclick="agregarCargaFamiliar()">Agregar
                                    Integrante</button>

                                <div class="mt-3">
                                    <button type="button" class="btn btn-secondary" onclick="prevStep()">Atrás</button>
                                    <button type="submit" class="btn btn-success float-end">
                                        <?= !empty(@$Jefe->id) ? 'Actualizar' : 'Registrar' ?>
                                    </button>

                                </div>


                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


<?php $this->load->view("parcial/footer") ?>