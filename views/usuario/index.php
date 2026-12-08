<?php $this->load->view("parcial/header") ?>
<link href="<?= base_url("assets/css/personalizado.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">
<link href="<?= base_url("assets/css/estilo.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">

<div class="content">
    <div class="container-fluid">
        <?php $this->load->view("mensajes") ?>
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card mt-4">
                    <div class="card-header card-header-primary">
                        <h4 class="card-title"><?= !empty(@$Usuario->id) ? 'Editar Usuario' : 'Registro de Usuario' ?></h4>
                        <p class="card-category"><?= !empty(@$Usuario->id) ? 'Actualiza los datos del usuario' : 'Completa los datos para registrar' ?></p>
                    </div>
                    <div class="card-body card-compact">
                        <form action="<?= site_url('user/save/' . @$Usuario->id) ?>" method="POST" class="row g-3">
                            <?= csrf_field() ?>

                            <div class="col-md-4">
                                <div class="form-group bmd-form-group <?= !empty(@$Usuario->cedula) ? 'is-filled' : '' ?>">
                                    <input placeholder=" " type="text" name="cedula" maxlength="8"
                                        value="<?= (@$Usuario->cedula) ?>" class="form-control solo-numeros" required>
                                    <label class="bmd-label-floating">Cédula</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group bmd-form-group <?= !empty(@$Usuario->nombre) ? 'is-filled' : '' ?>">
                                    <input placeholder=" " type="text" name="nombre" maxlength="25"
                                        value="<?= (@$Usuario->nombre) ?>" class="form-control solo-letras" required>
                                    <label class="bmd-label-floating">Nombre</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group bmd-form-group <?= !empty(@$Usuario->apellido) ? 'is-filled' : '' ?>">
                                    <input placeholder=" " type="text" name="apellido" maxlength="25"
                                        value="<?= (@$Usuario->apellido) ?>" class="form-control solo-letras" required>
                                    <label class="bmd-label-floating">Apellido</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group bmd-form-group <?= !empty(@$Usuario->correo) ? 'is-filled' : '' ?>">
                                    <input placeholder=" " type="email" name="correo"
                                        value="<?= (@$Usuario->correo) ?>" class="form-control" required>
                                    <label class="bmd-label-floating">Correo</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group bmd-form-group <?= !empty(@$Usuario->username) ? 'is-filled' : '' ?>">
                                    <input placeholder=" " type="text" name="username" maxlength="20"
                                        value="<?= (@$Usuario->username) ?>" class="form-control" required>
                                    <label class="bmd-label-floating">Usuario</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group bmd-form-group <?= !empty(@$Usuario->rol) ? 'is-filled' : '' ?>">
                                    <select name="rol" class="form-select form-control" required>
                                        <option value="">Seleccione</option>
                                        <?php foreach ($roles as $r): ?>
                                        <option value="<?= $r->id ?>" <?= @$Usuario->rol == $r->id ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($r->rol) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <label class="bmd-label-floating">Tipo de usuario</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group bmd-form-group position-relative">
                                    <input placeholder=" " type="password" name="password" class="form-control password-field"
                                        style="padding-right:40px;"
                                        <?= empty(@$Usuario->id) ? 'required' : '' ?>>
                                    <label class="bmd-label-floating"><?= !empty(@$Usuario->id) ? 'Contraseña (dejar vacío para no cambiar)' : 'Contraseña' ?></label>
                                    <i class="fa-regular fa-eye toggle-password"
                                       style="position:absolute; right:10px; top:50%; transform:translateY(-50%); cursor:pointer; color:#999; font-size:16px; z-index:5;"></i>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group bmd-form-group position-relative">
                                    <input placeholder=" " type="password" name="re_password" class="form-control password-field"
                                        style="padding-right:40px;"
                                        <?= empty(@$Usuario->id) ? 'required' : '' ?>>
                                    <label class="bmd-label-floating">Confirmar Contraseña</label>
                                    <i class="fa-regular fa-eye toggle-password"
                                       style="position:absolute; right:10px; top:50%; transform:translateY(-50%); cursor:pointer; color:#999; font-size:16px; z-index:5;"></i>
                                </div>
                            </div>

                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-primary">
                                    <?= !empty(@$Usuario->id) ? 'Actualizar' : 'Registrar' ?>
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("parcial/footer") ?>
