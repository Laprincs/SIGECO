<?php $this->load->view("parcial/header") ?>
<link href="<?php echo base_url("assets/css/estilo.css?v=" . APPLICATION_VERSION) ?>" rel="stylesheet">
<!-- Select2 CSS -->
<link href="<?php echo base_url("assets/css/select2.min.css") ?>" rel="stylesheet" />
<!-- Select2 Bootstrap Theme -->
<link href="<?php echo base_url("assets/css/select2-bootstrap-theme.min.css") ?>" rel="stylesheet" />

<div class="container-fluid">
    <div class="row justify-content-center">
        <div>
            <?php $this->load->view("mensajes") ?>
        </div>

        <div class="col-12 col-md-6">
            <div class="card mt-4">
                <div class="card-header card-header-primary">
                    <h4 class="card-title"><i class="fas fa-file-alt me-2"></i>Generar Carta</h4>
                    <p class="card-category">Seleccione la persona y el tipo de carta</p>
                </div>

                <div class="card-body">
                    <form action="<?php echo site_url("carta/generar") ?>" method="POST" class="row g-3"
                         id="formCartas" data-url-preview="<?php echo site_url("carta/previsualizar") ?>"
                        novalidate>
                        <?= csrf_field() ?>

                        <!-- Seleccionar persona -->
                        <div class="col-md-12">
                            <div class="form-group bmd-form-group">
                                <select name="persona_id" id="selectPersona" class="form-select form-control" required>
                                    <option value="">Seleccione una persona</option>
                                    <?php foreach ($personas as $p): ?>
                                    <option value="<?php echo $p->id ?>">
                                        <?php echo htmlspecialchars($p->cedula. " ". $p->nombre . " " . $p->apellido . " (" . $p->tipo . ")") ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <label class="bmd-label-floating">Persona</label>
                            </div>
                        </div>

                        <!-- Seleccionar tipo de carta -->
                        <div class="col-md-12">
                            <div class="form-group bmd-form-group">
                                <select name="tipo_carta" id="selectTipoCarta" class="form-select form-control"
                                    required>
                                    <option value="">Seleccione el tipo de carta</option>
                                    <option value="fe_de_vida">Fe de Vida</option>
                                    <option value="residencia">Constancia de Residencia</option>
                                    <option value="conducta">Certificación de Conducta</option>
                                    <option value="permiso_evento">Permiso de Evento Comunitario</option>


                                </select>
                                <label class="bmd-label-floating">Tipo de Carta</label>
                            </div>
                        </div>


                        <!-- Modal elegante estilo SIGECO -->
                        <div class="modal fade" id="residenciaModal" tabindex="-1"
                            aria-labelledby="residenciaModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-dialog-narrow">
                                <div class="modal-content custom-sigeco-modal">

                                    <!-- Header del modal (con icono y texto SIGECO, letras en color #312162) -->
                                    <div class="modal-header">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="sigeco-badge-icon">
                                                <i class="fas fa-home"></i>

                                            </div>
                                            <span class="modal-title sigeco-header-title"
                                                id="residenciaModalLabel">SIGECO</span>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Cerrar"></button>
                                    </div>

                                    <!-- Cuerpo del modal (tus inputs originales intactos) -->
                                    <div class="modal-body">
                                        <h5 class="modal-title-body">Complete los datos adicionales</h5>
                                        <p class="text-muted mb-3 text-center"
                                            style="font-size: .85rem; line-height: 1.4;">
                                            Por favor, indique el tiempo de residencia en la comunidad para completar
                                            su Constancia de Residencia.
                                        </p>

                                        <div class="form-group bmd-form-group">
                                            <input type="text" name="desde_hace" id="desde_hace_modal"
                                                class="form-control" placeholder=" " required>
                                            <label class="bmd-label-floating">¿Desde hace cuánto tiempo vive usted en
                                                esta comunidad?</label>
                                            <small class="form-text text-muted">Ejemplo: 5 años</small>
                                        </div>
                                    </div>

                                    <!-- Footer con botones (fuera de cualquier franja morada, botón cancelar corregido) -->
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cancelar</button>
                                        <button type="button" class="btn btn-primary"
                                            id="guardar_desde_hace">Guardar</button>
                                    </div>

                                    <!-- Sección inferior con líneas y el texto del paso -->
                                    <div class="modal-step-lines-footer">
                                        <div class="step-line-container">
                                            <div class="step-line-purple"></div>
                                            <span class="step-text-label">Paso 2 de 3</span>
                                            <div class="step-line-gray"></div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- Modal Confirmar Vacío Residencia -->
                        <div class="modal fade" id="confirmEmptyModal" tabindex="-1" aria-labelledby="confirmEmptyLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-dialog-narrow-sm">
                                <div class="modal-content custom-sigeco-modal">
                                    <div class="modal-header">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="sigeco-badge-icon"><i class="fas fa-home"></i></div>
                                            <span class="modal-title sigeco-header-title">SIGECO</span>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Cerrar"></button>
                                    </div>
                                    <div class="modal-body">
                                        <h5 class="modal-title-body">Campo vacío</h5>
                                        <p class="text-center">¿Está seguro de dejar el campo "Desde hace" vacío?</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cancelar</button>
                                        <button type="button" class="btn btn-primary" id="confirmEmptyYes">Sí,
                                            continuar</button>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <input type="hidden" name="desde_hace" id="desde_hace">



                        <!-- Modal Conducta -->
                        <div class="modal fade" id="conductaModal" tabindex="-1" aria-labelledby="conductaModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-dialog-narrow">
                                <div class="modal-content custom-sigeco-modal">
                                    <div class="modal-header">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="sigeco-badge-icon"><i class="fas fa-home"></i></div>
                                            <span class="modal-title sigeco-header-title">SIGECO</span>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Cerrar"></button>
                                    </div>
                                    <div class="modal-body">
                                        <h5 class="modal-title-body">Complete los datos adicionales</h5>
                                        <p class="text-muted mb-3 text-center"
                                            style="font-size: .85rem; line-height: 1.4;">
                                            Indique la conducta evaluada y el trámite al cual será destinada la
                                            Certificación de Conducta.
                                        </p>
                                        <div class="form-group bmd-form-group">
                                            <input type="text" name="conducta_modal" id="conducta_modal"
                                                class="form-control solo-letras" maxlength="30" placeholder=" " required>
                                            <label class="bmd-label-floating">Conducta</label>
                                            <small class="form-text text-muted">Ejemplo: Excelente, Buena, etc.</small>
                                        </div>
                                        <div class="form-group bmd-form-group">
                                            <input type="text" name="para_tramites_modal" id="para_tramites_modal"
                                                class="form-control solo-letras" maxlength="50" placeholder=" " required>
                                            <label class="bmd-label-floating">Para trámites de:</label>
                                            <small class="form-text text-muted">Ejemplo: Solicitud de beca, Trabajo,
                                                etc.</small>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cancelar</button>
                                        <button type="button" class="btn btn-primary"
                                            id="guardar_conducta">Guardar</button>
                                    </div>
                                    <div class="modal-step-lines-footer">
                                        <div class="step-line-container">
                                            <div class="step-line-purple"></div>
                                            <span class="step-text-label">Paso 2 de 3</span>
                                            <div class="step-line-gray"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- Modal Confirmar Vacío Conducta -->
                        <div class="modal fade" id="confirmEmptyConductaModal" tabindex="-1"
                            aria-labelledby="confirmEmptyConductaLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-dialog-narrow-sm">
                                <div class="modal-content custom-sigeco-modal">
                                    <div class="modal-header">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="sigeco-badge-icon"><i class="fas fa-home"></i></div>
                                            <span class="modal-title sigeco-header-title">SIGECO</span>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Cerrar"></button>
                                    </div>
                                    <div class="modal-body">
                                        <h5 class="modal-title-body">Campo vacío</h5>
                                        <p class="text-center">¿Está seguro de dejar el campo "Conducta" o "Para
                                            trámites" vacío?</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cancelar</button>
                                        <button type="button" class="btn btn-primary" id="confirmEmptyConductaYes">Sí,
                                            continuar</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Inputs ocultos que se envían al generar PDF -->
                        <input type="hidden" name="conducta" id="conducta">
                        <input type="hidden" name="para_tramites" id="para_tramites">


                        <!-- Botón Generar + Previsualizar -->
                        <div class="col-12 d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-outline-secondary" id="btnPrevisualizar" disabled>
                                <i class="fas fa-eye me-2"></i> Previsualizar
                            </button>
                            <button type="submit" class="btn btn-primary" id="btnGenerar" disabled>
                                <i class="fas fa-file-pdf me-2"></i> Generar Carta
                            </button>
                        </div>



                        <!-- Modal Permiso de Evento -->
                        <div class="modal fade" id="eventoModal" tabindex="-1" aria-labelledby="eventoModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content custom-sigeco-modal">
                                    <div class="modal-header">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="sigeco-badge-icon"><i class="fas fa-home"></i></div>
                                            <span class="modal-title sigeco-header-title">SIGECO</span>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Cerrar"></button>
                                    </div>
                                    <div class="modal-body">
                                        <h5 class="modal-title-body">Complete los datos del evento</h5>
                                        <p class="text-muted mb-3 text-center"
                                            style="font-size: .85rem; line-height: 1.4;">
                                            Complete los datos del evento comunitario para generar el Permiso
                                            correspondiente.
                                        </p>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group bmd-form-group">
                                                    <input type="text" name="evento_modal" id="evento_modal"
                                                        class="form-control" placeholder=" " required>
                                                    <label class="bmd-label-floating">Nombre del evento</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group bmd-form-group">
                                                    <input type="date" name="fecha_evento_modal" id="fecha_evento_modal"
                                                        class="form-control" placeholder=" " required>
                                                    <label class="bmd-label-floating">Fecha del evento</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group bmd-form-group">
                                                    <input type="text" name="motivo_modal" id="motivo_modal"
                                                        class="form-control" placeholder=" " required>
                                                    <label class="bmd-label-floating">Motivo</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group bmd-form-group">
                                                    <select name="calle_evento_modal" id="calle_evento_modal"
                                                        class="form-control" required>
                                                        <option value="">Seleccione</option>
                                                        <?php foreach ($calles as $calle): ?>
                                                        <option value="<?= htmlspecialchars($calle->nombre_calle) ?>">
                                                            <?= htmlspecialchars($calle->nombre_calle) ?>
                                                        </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <label class="bmd-label-floating">Calle del evento</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group bmd-form-group">
                                                    <input type="text" name="hora_inicio_modal" id="hora_inicio_modal"
                                                        class="form-control" placeholder=" " required>
                                                    <label class="bmd-label-floating">Hora inicio</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group bmd-form-group">
                                                    <input type="text" name="hora_fin_modal" id="hora_fin_modal"
                                                        class="form-control" placeholder=" " required>
                                                    <label class="bmd-label-floating">Hora fin</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cancelar</button>
                                        <button type="button" class="btn btn-primary"
                                            id="guardar_evento">Guardar</button>
                                    </div>
                                    <div class="modal-step-lines-footer">
                                        <div class="step-line-container">
                                            <div class="step-line-purple"></div>
                                            <span class="step-text-label">Paso 2 de 3</span>
                                            <div class="step-line-gray"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Modal Confirmar Vacío Evento -->
                        <div class="modal fade" id="confirmEmptyEventoModal" tabindex="-1"
                            aria-labelledby="confirmEmptyEventoLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-dialog-narrow-sm">
                                <div class="modal-content custom-sigeco-modal">
                                    <div class="modal-header">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="sigeco-badge-icon"><i class="fas fa-home"></i></div>
                                            <span class="modal-title sigeco-header-title">SIGECO</span>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Cerrar"></button>
                                    </div>
                                    <div class="modal-body">
                                        <h5 class="modal-title-body">Campos vacíos</h5>
                                        <p class="text-center">Algunos campos del evento están vacíos. ¿Desea continuar
                                            de todas formas?</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cancelar</button>
                                        <button type="button" class="btn btn-primary" id="confirmEmptyEventoYes">Sí,
                                            continuar</button>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- Input oculto para enviar -->
                        <input type="hidden" name="evento" id="evento">
                        <input type="hidden" name="fecha_evento" id="fecha_evento">
                        <input type="hidden" name="motivo" id="motivo">
                        <input type="hidden" name="calle_evento" id="calle_evento">
                        <input type="hidden" name="hora_inicio" id="hora_inicio">
                        <input type="hidden" name="hora_fin" id="hora_fin">

                        <!-- Modal Previsualización -->
                        <div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="sigeco-badge-icon"><i class="fas fa-home"></i></div>
                                            <span class="modal-title sigeco-header-title">Previsualización de
                                                Carta</span>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Cerrar"></button>
                                    </div>
                                    <div class="modal-body" id="previewBody">
                                        <div class="text-center py-5">
                                            <div class="spinner-border text-primary" role="status"></div>
                                            <p class="mt-2 text-muted">Cargando previsualización...</p>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cerrar</button>
                                        <button type="submit" class="btn btn-primary" id="btnDescargarPdf">
                                            <i class="fas fa-file-pdf me-2"></i> Descargar PDF
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- jQuery y Cartas JS -->
<script src="<?php echo base_url("assets/js/jquery-3.7.1.min.js") ?>"></script>
<script src="<?php echo base_url("assets/js/cartas.js?v=" . APPLICATION_VERSION) ?>"></script>

<?php $this->load->view("parcial/footer") ?>