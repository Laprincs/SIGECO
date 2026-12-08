<?php $this->load->view("parcial/header") ?>
<link href="<?php echo base_url("assets/css/home.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">

<?php $this->load->view("mensajes") ?>

<div class="container-fluid py-4">

    <!-- Fila 1: Tarjetas resumen -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <a href="<?php echo site_url("user") ?>" class="text-decoration-none">
                <div class="stat-card stat-card--usuarios">
                    <div class="stat-card__icon"><i class="fa-solid fa-users"></i></div>
                    <div class="stat-card__info">
                        <span class="stat-card__number"><?php echo number_format($total_usuarios) ?></span>
                        <span class="stat-card__label">Usuarios</span>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-md-6">
            <a href="<?php echo site_url("jefe") ?>" class="text-decoration-none">
                <div class="stat-card stat-card--jefes">
                    <div class="stat-card__icon"><i class="fa-solid fa-people-group"></i></div>
                    <div class="stat-card__info">
                        <span class="stat-card__number"><?php echo number_format($total_jefes) ?></span>
                        <span class="stat-card__label">Jefes de Familia</span>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-md-6">
            <a href="<?php echo site_url("jefe/carga") ?>" class="text-decoration-none">
                <div class="stat-card stat-card--cargas">
                    <div class="stat-card__icon"><i class="fa-solid fa-children"></i></div>
                    <div class="stat-card__info">
                        <span class="stat-card__number"><?php echo number_format($total_cargas) ?></span>
                        <span class="stat-card__label">Cargas Familiares</span>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-md-6">
            <a href="<?php echo site_url("cilindro") ?>" class="text-decoration-none">
                <div class="stat-card stat-card--cilindros">
                    <div class="stat-card__icon"><i class="fa-solid fa-fire"></i></div>
                    <div class="stat-card__info">
                        <span class="stat-card__number"><?php echo number_format($total_cilindros) ?></span>
                        <span class="stat-card__label">Tipos de Cilindro</span>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Fila 2: Ventas + Jornada abierta + Accesos -->
    <div class="row g-3 mb-4">
        <div class="col-xl-4 col-md-6">
            <div class="info-card info-card--ventas-hoy">
                <div class="info-card__header">
                    <i class="fa-solid fa-bolt"></i>
                    <span>Ventas Hoy</span>
                </div>
                <div class="info-card__body">
                    <span class="info-card__monto">Bs. <?php echo number_format($ventas_hoy, 2, ',', '.') ?></span>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6">
            <div class="info-card info-card--ventas-mes">
                <div class="info-card__header">
                    <i class="fa-solid fa-calendar-days"></i>
                    <span>Ventas del Mes</span>
                </div>
                <div class="info-card__body">
                    <span class="info-card__monto">Bs. <?php echo number_format($ventas_mes, 2, ',', '.') ?></span>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-12">
            <?php if ($jornada_abierta): ?>
            <div class="info-card info-card--jornada-abierta">
                <div class="info-card__header">
                    <i class="fa-solid fa-lock-open"></i>
                    <span>Jornada #<?php echo (int)$jornada_abierta->numero_jornada ?> Abierta</span>
                </div>
                <div class="info-card__body">
                    <span
                        class="info-card__detalle"><?php echo date('d/m/Y H:i', strtotime($jornada_abierta->fecha_apertura)) ?></span>
                </div>
            </div>
            <?php else: ?>
            <div class="info-card info-card--sin-jornada">
                <div class="info-card__header">
                    <i class="fa-solid fa-lock"></i>
                    <span>Sin Jornada Activa</span>
                </div>
                <div class="info-card__body">
                    <a href="<?php echo site_url("jornada") ?>" class="btn btn-sm btn-outline-light mt-2">Abrir
                        Jornada</a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Fila 3: Accesos rapidos -->
    <div class="row g-3">
        <div class="col-12">
            <div class="panel-card">
                <div class="panel-card__header">
                    <i class="fa-solid fa-bolt"></i>
                    <span>Accesos Rápidos</span>
                </div>
                <div class="panel-card__body">
                    <div class="quick-links">
                        <a href="<?php echo site_url("jornada/gestionar") ?>" class="quick-link quick-link--jornada">
                            <i class="fa-solid fa-door-open"></i>
                            <span>Jornadas</span>
                        </a>
                        <a href="<?php echo site_url("reportejornada/compras") ?>"
                            class="quick-link quick-link--compras">
                            <i class="fa-solid fa-chart-line"></i>
                            <span>Reporte Compras</span>
                        </a>
                        <a href="<?php echo site_url("reportejefe") ?>" class="quick-link quick-link--jefes">
                            <i class="fa-solid fa-address-book"></i>
                            <span>Listado Jefes</span>
                        </a>
                        <a href="<?php echo site_url("reportecilindros") ?>" class="quick-link quick-link--cilindros">
                            <i class="fa-solid fa-fire"></i>
                            <span>Reporte Cilindros</span>
                        </a>
                        <a href="<?php echo site_url("carta") ?>" class="quick-link quick-link--cartas">
                            <i class="fa-solid fa-file-lines"></i>
                            <span>Cartas</span>
                        </a>
                        <a href="<?php echo site_url("configuracion") ?>" class="quick-link quick-link--config">
                            <i class="fa-solid fa-gear"></i>
                            <span>Configuración</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?php $this->load->view("parcial/footer") ?>