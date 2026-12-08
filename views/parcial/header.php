<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGECO</title>

    <!-- Favicon -->
    <link rel="icon" href="<?php echo base_url("assets/img/photo_2025-09-10_18-38-50.jpg") ?>">

    <!-- CSS principales -->
    <link href="<?php echo base_url("assets/css/bootstrap.min.css") ?>" rel="stylesheet">
    <link href="<?php echo base_url("assets/css/fontawesome.min.css") ?>" rel="stylesheet">
    <link href="<?php echo base_url("assets/css/dataTables.bootstrap5.css") ?>" rel="stylesheet">
    <link href="<?php echo base_url("assets/css/personalizado.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">
    <link href="<?php echo base_url("assets/css/iconos.css") ?>" rel="stylesheet">

    <!-- 🚫 Eliminado Google Fonts + Material Icons -->

    <!-- JS principales -->
    <script defer src="<?php echo base_url("assets/js/jquery-3.7.1.min.js") ?>"></script>
    <script defer src="<?php echo base_url("assets/js/bootstrap.bundle.min.js") ?>"></script>
    <link href="<?php echo base_url("assets/css/fontawesome.min.css") ?>" rel="stylesheet">
    <script defer src="<?php echo base_url("assets/js/dataTables.js") ?>"></script>
    <script defer src="<?php echo base_url("assets/js/dataTables.bootstrap5.js") ?>"></script>
    <script defer src="<?php echo base_url("assets/js/personalizado.js?v=" . APPLICATION_VERSION) ?>"></script>

</head>

<body>

    <div class="d-flex">

        <!-- SIDEBAR -->
        <aside class="app-sidebar">
            <div class="logo">
                <img src="<?php echo base_url('assets/img/logo_claro.png?v=' . APPLICATION_VERSION); ?>" alt="Logo">
            </div>

            <div class="sidebar-wrapper">
                <ul class="nav flex-column" id="sidebarMenu">

                    <!-- Inicio -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo site_url("home") ?>">
                            <i class="fa-sharp fa-solid fa-house"></i>
                            <p>Inicio</p>
                        </a>
                    </li>

                    <!-- Usuario -->
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="#submenuUsuario" data-bs-toggle="collapse">
                            <i class="fa-solid fa-user"></i>
                            <p>Usuario</p>
                            <i class="fa fa-angle-right ms-auto"></i>
                        </a>
                        <div class="collapse" id="submenuUsuario" data-bs-parent="#sidebarMenu">
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo site_url("user/create") ?>">
                                        <i class="fa-solid fa-user-plus"></i>
                                        <p>Crear Usuario</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo site_url("user") ?>">
                                        <i class="fa-solid fa-users"></i>
                                        <p>Listar Usuario</p>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <!-- Jefes de Familia -->
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="#submenuJefe" data-bs-toggle="collapse">
                            <i class="fa-solid fa-people-group"></i>
                            <p>Jefes de Familia</p>
                            <i class="fa fa-angle-right ms-auto"></i>
                        </a>
                        <div class="collapse" id="submenuJefe" data-bs-parent="#sidebarMenu">
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo site_url("jefe/create") ?>">
                                        <i class="fa-solid fa-user-plus"></i>
                                        <p>Registrar Jefe</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo site_url("jefe") ?>">
                                        <i class="fa-solid fa-users"></i>
                                        <p>Listar Jefes</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo site_url("jefe/carga") ?>">
                                        <i class="fa-solid fa-users"></i>
                                        <p>Listar Cargas</p>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <!-- Cilindros -->
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="#submenuCilindros" data-bs-toggle="collapse">
                            <i class="fa-solid fa-fire-flame-curved"></i>
                            <p>Cilindros</p>
                            <i class="fa fa-angle-right ms-auto"></i>
                        </a>
                        <div class="collapse" id="submenuCilindros" data-bs-parent="#sidebarMenu">
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo site_url("cilindro/create") ?>">
                                        <i class="fa-solid fa-plus"></i>
                                        <p>Registrar Cilindro</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo site_url("cilindro/listar") ?>">
                                        <i class="fa-solid fa-list"></i>
                                        <p>Listar Cilindros</p>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <!-- Jornadas -->
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="#submenuJornadas" data-bs-toggle="collapse">
                            <i class="fa-solid fa-calendar"></i>
                            <p>Jornadas</p>
                            <i class="fa fa-angle-right ms-auto"></i>
                        </a>
                        <div class="collapse" id="submenuJornadas" data-bs-parent="#sidebarMenu">
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo site_url("jornada/gestionar") ?>">
                                        <i class="fa-solid fa-calendar-check"></i>
                                        <p>Gestionar Jornadas</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo site_url("jornada/registrar") ?>">
                                        <i class="fa-solid fa-cart-plus"></i>
                                        <p>Registrar Compra</p>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <!-- Reportes -->
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="#submenuReportes" data-bs-toggle="collapse">
                            <i class="fa-solid fa-clipboard"></i>
                            <p>Reportes</p>
                            <i class="fa fa-angle-right ms-auto"></i>
                        </a>
                        <div class="collapse" id="submenuReportes" data-bs-parent="#sidebarMenu">
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo site_url("reportecilindros") ?>">
                                        <i class="fa-solid fa-fire"></i>
                                        <p>Cilindros de Gas</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo site_url('reportejornada/compras'); ?>">
                                        <i class="fa-solid fa-chart-bar"></i>
                                        <p>Reporte de Compras</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo site_url("reportejefe"); ?>">
                                        <i class="fa-solid fa-users"></i>
                                        <p>Listado de Jefes</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo site_url('carta'); ?>">
                                        <i class="fa-solid fa-file"></i>
                                        <p>Cartas / Constancias</p>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <?php if ($user_info->rol == 3): ?>
                    <!-- Auditoría (solo Desarrollador) -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo site_url("user/auditoria") ?>">
                            <i class="fa-solid fa-clipboard-list"></i>
                            <p>Auditoría</p>
                        </a>
                    </li>
                    <?php endif; ?>
                    <!-- Respaldo BD -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo site_url("respaldo") ?>">
                            <i class="fa-solid fa-database"></i>
                            <p>Respaldo BD</p>
                        </a>
                    </li>

                    <?php if ($user_info->rol == 3): ?>
                    <!-- Estado del Sistema (solo Desarrollador) -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo site_url("estado") ?>">
                            <i class="fa-solid fa-server"></i>
                            <p>Estado del Sistema</p>
                        </a>
                    </li>
                    <?php endif; ?>

                    <!-- Soporte -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo site_url("soporte") ?>">
                            <i class="fa-solid fa-headset"></i>
                            <p>Soporte</p>
                        </a>
                    </li>

                    <!-- Ayuda -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url("assets/pdf/Manual de Usuario.pdf") ?>"
                            target="_blank">
                            <i class="fa-solid fa-circle-question"></i>
                            <p>Ayuda</p>
                        </a>
                    </li>
                </ul>
            </div>
        </aside>

        <!-- CONTENIDO -->
        <div class="content-wrapper">
            <nav class="navbar navbar-light w-100 px-3">
                <?php
                /* Título variable según el módulo (controlador) activo */
                $CI_titulo = &get_instance();
                $ctrl_titulo = strtolower($CI_titulo->router->class);
                $met_titulo = strtolower($CI_titulo->router->method);

                $titulos_modulo = array(
                    'home'             => 'Dashboard',
                    'user'             => 'Gestión de Usuarios',
                    'jefe'             => 'Jefes de Familia',
                    'cilindro'         => 'Cilindros',
                    'jornada'          => 'Jornadas',
                    'carta'            => 'Cartas / Constancias',
                    'reportecilindros' => 'Reportes',
                    'reportejornada'   => 'Reportes',
                    'reportejefe'      => 'Reportes',
                    'respaldo'         => 'Respaldo BD',
                    'estado'           => 'Estado del Sistema',
                    'soporte'          => 'Soporte',
                    'configuracion'    => 'Configuración',
                );

                /* Métodos con título propio */
                $titulos_metodo = array(
                    'user|auditoria' => 'Auditoría',
                    'user|perfil'    => 'Mi Perfil',
                );

                $clave_metodo = $ctrl_titulo . '|' . $met_titulo;
                if (isset($titulos_metodo[$clave_metodo])) {
                    $titulo_actual = $titulos_metodo[$clave_metodo];
                } elseif (isset($titulos_modulo[$ctrl_titulo])) {
                    $titulo_actual = $titulos_modulo[$ctrl_titulo];
                } else {
                    $titulo_actual = 'SIGECO';
                }
                ?>
                <a class="marca-pill" href="<?php echo site_url("home") ?>"><?php echo $titulo_actual ?></a>



                <ul class="navbar-nav ms-auto">

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle usuario" href="#" data-bs-toggle="dropdown">
                            <?php echo e($user_info->nombre) ?>
                            <?php if (!empty($user_info->foto)): ?>
                            <img class="foto-avatar" src="<?php echo base_url('uploads/' . $user_info->foto); ?>"
                                alt="Foto de perfil">
                            <?php else: ?>
                            <i class="fa-solid fa-circle-user"></i>
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?php echo site_url("user/perfil") ?>"><i
                                        class="fa-regular fa-user"></i> Perfil</a></li>
                            <li><a class="dropdown-item" href="<?php echo site_url("configuracion/index") ?>"><i
                                        class="fa-solid fa-gear"></i> Configuración</a>
                            </li>
                            <li><a class="dropdown-item" href="<?php echo site_url("user/cerrar_sesion") ?>"><i
                                        class="fa-solid fa-right-to-bracket"></i> Cerrar sesión</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>

            <div class="container-fluid container-center py-4" style="padding-top: 50px !important;">