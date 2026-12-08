<?php $this->load->view("parcial/header") ?>
<link href="<?php echo base_url("assets/css/estilo.css?v=12" . APPLICATION_VERSION) ?>" rel="stylesheet">


<link href="<?php echo base_url("assets/css/material-icons.css") ?>" rel="stylesheet">

<div class="container-fluid">
    <div class="row justify-content-center">
        <?php $this->load->view("mensajes") ?>

        <div class="col-lg-12">
            <div class="card mt-4">

                <div class="card-header card-header-primary text-center">
                    <span class="fa-solid fa-user-friends me-2" style="vertical-align: middle;"></span>
                    <div style="display:inline-block; vertical-align:middle;">
                        <h4 class="card-title mb-0">Lista de Usuarios</h4>
                        <p class="card-category mb-0">Gestión de cuentas registradas</p>
                    </div>
                </div>


                <div class="card-body">
                    <div class="table-responsive">
                        <table id="tabla" class="table mb-0">
                            <thead>
                                <tr>
                                    <th hidden>ID</th>
                                    <th>Usuario</th>
                                    <th>Cédula</th>
                                    <th>Nombre</th>
                                    <th>Apellido</th>
                                    <th>Correo</th>
                                    <th>Rol</th>
                                    <th>Estatus</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($all_users as $user) { ?>
                                <tr>
                                    <td hidden><?php echo $user->id ?></td>
                                    <td><?php echo e($user->username) ?></td>
                                    <td><?php echo e($user->cedula) ?></td>
                                    <td><?php echo e($user->nombre) ?></td>
                                    <td><?php echo e($user->apellido) ?></td>
                                    <td><?php echo e($user->correo) ?></td>
                                    <td><?php echo e($user->rol) ?></td>
                                    <td>
                                        <?php if ($user->status) { ?>
                                            <span class="badge bg-success">Activo</span>
                                        <?php } else { ?>
                                            <span class="badge bg-secondary">Inactivo</span>
                                        <?php } ?>
                                    </td>
                                    <td class="text-center">

                                        <a href="<?php echo site_url("user/edit/" . $user->id) ?>"
                                            style="color:#9c27b0;">
                                            <i class="fas fa-edit me-2"></i>

                                        </a>

                                        <?php if ($user->status) { ?>
                                        <a href="#" style="color:#e53935;"
                                            data-id="<?php echo $user->id ?>"
                                            data-nombre="<?php echo e($user->nombre . ' ' . $user->apellido) ?>"
                                            onclick="openDeleteModal(this)">
                                            <i class="fas fa-trash me-2"></i>
                                        </a>
                                        <?php } else { ?>
                                        <a href="<?php echo site_url("user/enable/" . $user->id) ?>"
                                            style="color:#4caf50;"
                                            onclick="return confirm('¿Activar este usuario?')">
                                            <i class="fas fa-check-circle me-2"></i>
                                        </a>
                                        <?php } ?>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer text-muted text-center">
                    Total de usuarios: <?php echo count($all_users); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de eliminación -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Eliminar usuario</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-exclamation-triangle text-danger" style="font-size:48px;"></i>
                <p class="mt-3 mb-1">¿Qué desea hacer con <strong id="deleteUserName"></strong>?</p>
                <small class="text-muted">La desactivación puede revertirse; la eliminación es permanente.</small>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-warning" id="btnDisable">Desactivar</button>
                <button type="button" class="btn btn-danger" id="btnDelete">Eliminar permanentemente</button>
            </div>
        </div>
    </div>
</div>

<script>
var deleteModal;
var BASE_URL = '<?php echo site_url(); ?>';
document.addEventListener('DOMContentLoaded', function () {
    deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

    document.getElementById('btnDisable').addEventListener('click', function () {
        window.location.href = BASE_URL + '/user/disable/' + document.getElementById('deleteModal').dataset.userId;
    });
    document.getElementById('btnDelete').addEventListener('click', function () {
        if (confirm('¿Seguro que desea eliminar este usuario PERMANENTEMENTE? Esta acción no se puede deshacer.')) {
            window.location.href = BASE_URL + '/user/delete/' + document.getElementById('deleteModal').dataset.userId;
        }
    });
});

function openDeleteModal(el) {
    var id = el.getAttribute('data-id');
    var nombre = el.getAttribute('data-nombre');
    document.getElementById('deleteUserName').textContent = nombre;
    document.getElementById('deleteModal').dataset.userId = id;
    deleteModal.show();
}
</script>

<?php $this->load->view("parcial/footer") ?>