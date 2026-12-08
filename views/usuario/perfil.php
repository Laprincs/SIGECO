<?php $this->load->view("parcial/header") ?>
<link href="<?= base_url("assets/css/personalizado.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">
<link href="<?= base_url("assets/css/estilo.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">
<link href="<?= base_url("assets/css/perfil.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">

<!-- TARJETA SUPERIOR: MI PERFIL -->
<div class="card mb-4">
    <div class="card-header card-header-primary text-center">
        <h4 class="card-title">Mi Perfil</h4>
        <p class="card-category">Administra tu información y seguridad</p>
    </div>

    <div class="container-fluid">
        <div class="row justify-content-center perfil-content">
            <?php $this->load->view("mensajes") ?>

            <div class="col-lg-9 mb-5">

                <!-- INFORMACIÓN PERSONAL -->
                <form action="<?= site_url("user/update_personal/" . @$id) ?>" method="POST" class="perfil-azul">
                    <?= csrf_field() ?>
                    <div class="card mt-5 mb-5">
                        <div class="card-header card-header-primary text-center perfil-header-azul">
                            <i class="fas fa-user me-2"></i>
                            Información Personal
                            <button type="button" id="editButtonInfo" class="btn p-0 m-0 position-absolute perfil-edit-btn">
                                <i class="fas fa-edit"></i>
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group bmd-form-group <?= !empty(@$nombre) ? 'is-filled' : '' ?>">
                                        <input type="text" placeholder=" " name="nombre" value="<?= (@$nombre) ?>"
                                            class="form-control personal-field solo-letras" maxlength="25" required disabled>
                                        <label class="bmd-label-floating">Nombre</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group bmd-form-group <?= !empty(@$apellido) ? 'is-filled' : ''; ?>">
                                        <input type="text" placeholder=" " name="apellido"
                                            value="<?= htmlspecialchars(@$apellido); ?>"
                                            class="form-control personal-field solo-letras" maxlength="25" required disabled>
                                        <label class="bmd-label-floating">Apellido</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group bmd-form-group <?= !empty(@$correo) ? 'is-filled' : ''; ?>">
                                        <input type="email" placeholder=" " name="correo"
                                            value="<?= htmlspecialchars(@$correo); ?>"
                                            class="form-control personal-field" required disabled>
                                        <label class="bmd-label-floating">Correo</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group bmd-form-group">
                                        <input type="text" placeholder=" " class="form-control personal-field"
                                            value="<?= htmlspecialchars(@$username); ?>" readonly disabled>
                                        <label class="bmd-label-floating">Usuario</label>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary personal-field btn-perfil-azul" disabled>
                                    <i class="fas fa-save"></i> Guardar Cambios
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- CAMBIAR CONTRASEÑA -->
                <form action="<?= site_url("user/update_password/" . @$id) ?>" method="POST" class="perfil-amarillo"
                    id="passwordForm">
                    <?= csrf_field() ?>
                    <div class="card mt-4 mb-5">
                        <div class="card-header card-header-primary text-center position-relative perfil-header-amarillo">
                            <i class="fas fa-lock me-2"></i>
                            Cambiar Contraseña
                            <button type="button" id="editButtonPass" class="btn p-0 m-0 position-absolute perfil-edit-btn">
                                <i class="fas fa-edit"></i>
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <div class="form-group position-relative">
                                        <input type="password" name="password_actual"
                                            class="form-control password-field" placeholder=" " required disabled>
                                        <label class="bmd-label-floating">Contraseña Actual</label>
                                        <i class="fa-solid fa-eye toggle-password"></i>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group position-relative">
                                        <input type="password" name="password_nueva"
                                            class="form-control password-field" placeholder=" " required
                                            minlength="8" disabled>
                                        <label class="bmd-label-floating">Nueva Contraseña</label>
                                        <i class="fa-solid fa-eye toggle-password"></i>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group position-relative">
                                        <input type="password" name="re_password"
                                            class="form-control password-field" placeholder=" " required
                                            minlength="8" disabled>
                                        <label class="bmd-label-floating">Confirmar Contraseña</label>
                                        <i class="fa-solid fa-eye toggle-password"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary submit-btn btn-perfil-amarillo" disabled>
                                    <i class="fas fa-key"></i> Cambiar Contraseña
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- PREGUNTAS DE SEGURIDAD -->
                <form action="<?= site_url("user/update_security/" . @$id) ?>" method="POST" class="perfil-verde">
                    <?= csrf_field() ?>
                    <div class="card mt-4">
                        <div class="card-header card-header-primary text-center perfil-header-verde">
                            <i class="fas fa-circle-question me-2"></i>
                            Preguntas de Seguridad
                            <button type="button" id="editButtonSec" class="btn p-0 m-0 position-absolute perfil-edit-btn">
                                <i class="fas fa-edit"></i>
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <?php for ($i=0; $i<3; $i++): ?>
                                <div class="col-md-4 mb-5">
                                    <div class="form-group bmd-form-group">
                                        <select name="pregunta[]" class="form-select securityField" required
                                            disabled>
                                            <option value="">Seleccione pregunta</option>
                                            <?php foreach ($preguntas as $p): ?>
                                            <option value="<?= $p->id ?>"
                                                <?= isset($respuestas[$i]) && $respuestas[$i]->pregunta_id == $p->id ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($p->pregunta) ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group bmd-form-group mt-2">
                                        <input type="text" placeholder=" " name="respuesta[]" disabled
                                            class="form-control securityField" value="">
                                        <label class="bmd-label-floating">Respuesta</label>
                                    </div>
                                </div>
                                <?php endfor; ?>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-success securityField btn-perfil-verde" disabled>
                                    <i class="fas fa-check-circle"></i>
                                    <?= isset($respuestas) && count($respuestas) > 0 ? "Actualizar Preguntas" : "Guardar Preguntas" ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

            </div>

            <!-- PERFIL LATERAL -->
            <div class="col-lg-3">
                <div class="card card-profile mt-5 text-center">
                    <div class="card-body">
                        <div class="profile-img-wrapper">
                            <?php if (!empty(@$foto)): ?>
                            <img src="<?= base_url("uploads/" . @$foto); ?>" class="profile-img" alt="perfil" id="previewImg" onclick="openPhotoModal(this.src)">
                            <?php else: ?>
                            <div class="profile-placeholder" id="previewPlaceholder">
                                <i class="fas fa-user"></i>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="photo-actions">
                            <label for="fotoInput" class="photo-btn photo-btn-camera" title="Cambiar foto">
                                <i class="fas fa-camera"></i>
                            </label>
                            <?php if (!empty(@$foto)): ?>
                            <a href="<?= site_url("user/delete_foto/" . @$id) ?>" 
                               class="photo-btn photo-btn-delete" 
                               title="Eliminar foto"
                               onclick="return confirm('¿Estás seguro de eliminar tu foto de perfil?')">
                                <i class="fas fa-trash"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                        <form action="<?= site_url("user/update_foto/" . @$id) ?>" method="POST"
                            enctype="multipart/form-data" id="fotoForm">
                            <?= csrf_field() ?>
                            <input type="file" name="foto" id="fotoInput" accept="image/*" class="foto-input-hidden"
                                onchange="previewImage(this); this.form.submit();">
                        </form>
                        <h5 class="mb-0"><?= htmlspecialchars(@$nombre . " " . @$apellido); ?></h5>
                        <p class="text-muted mb-2"><?= htmlspecialchars(@$correo); ?></p>
                        <span class="badge badge-rol">
                            <?= nombre_rol($rol); ?>
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Modal para foto ampliada -->
<div id="photoModal" class="photo-modal" onclick="closePhotoModal()">
    <div class="photo-modal-content">
        <span class="photo-modal-close" onclick="closePhotoModal()">&times;</span>
        <img id="modalImage" src="" alt="Foto de perfil ampliada">
    </div>
</div>

<?php $this->load->view("parcial/footer") ?>
<script src="<?= base_url('assets/js/perfil.js') ?>"></script>
