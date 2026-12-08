<?php
// Array con los meses en español
$meses = [
    1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
    5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
    9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
];
$mes_actual = $meses[date('n')];
$f1 = isset($firma1) ? $firma1 : './assets/img/firma1.jpg';
$f2 = isset($firma2) ? $firma2 : './assets/img/firma2.jpg';
$sl = isset($sello_img) ? $sello_img : './assets/img/sello.jpg';
$cargo1 = isset($cargo1) ? $cargo1 : 'Vocera Educación y Formación';
$cargo2 = isset($cargo2) ? $cargo2 : 'Vocero Administración Financiera';
$c = isset($consejo) ? $consejo : ['nombre'=>'Consejo Comunal Guaiqueries II','rif'=>'C-29930301-1','parroquia'=>'Altagracia de Orituco','municipio'=>'José Tadeo Monagas','estado'=>'Guárico'];


// ================================
// FECHA DEL EVENTO
// ================================
$fecha_evento = null;

if (!empty($persona->fecha_evento)) {
    $fecha_evento = new DateTime($persona->fecha_evento);
} elseif (!empty($_POST['fecha_evento'])) {
    $fecha_evento = new DateTime($_POST['fecha_evento']);
}

$dia_evento  = $fecha_evento ? $fecha_evento->format('d') : '___';
$mes_evento  = $fecha_evento ? $meses[(int)$fecha_evento->format('n')] : '____';
$anio_evento = $fecha_evento ? $fecha_evento->format('Y') : '____';

// ================================
// CAMPOS QUE A VECES VIENEN VACÍOS
// ================================
function campo($valor, $placeholder) {
    return (!empty($valor)) ? $valor : $placeholder;
}

$nombre  = campo($persona->nombre ?? '', '________');
$apellido = campo($persona->apellido ?? '', '________');
$cedula  = campo($persona->cedula ?? '', '________');

$evento       = campo($persona->evento ?? '', '________________________');
$motivo       = campo($persona->motivo ?? '', '______________________');
$calle_evento = campo($persona->calle_evento ?? '', '______');
$hora_inicio  = campo($persona->hora_inicio ?? '', '______');
$hora_fin     = campo($persona->hora_fin ?? '', '______');

?>

<page backtop="30mm" backbottom="20mm" backleft="20mm" backright="20mm">

    <!-- Encabezado -->
    <page_header>
        <div
            style="width:100%; text-align:center;font-family:times;font-style:italic; font-size:14pt; margin-top:20px; margin-bottom:15px;">
            República Bolivariana de Venezuela <br>
            <?php echo htmlspecialchars($c['nombre']) ?> Rif. <?php echo htmlspecialchars($c['rif']) ?> <br>
            <?php echo htmlspecialchars($c['parroquia']) ?><br>
            Municipio <?php echo htmlspecialchars($c['municipio']) ?><br>
            Estado <?php echo htmlspecialchars($c['estado']) ?>.
        </div>
    </page_header>

    <!-- Pie -->
    <page_footer>
        <div style="width:100%; text-align:center;font-family:times;font-style:italic; font-size:10pt;">
            &copy; <?php echo htmlspecialchars($c['nombre']) ?>
        </div>
    </page_footer>

    <div
        style="font-family:times;font-style:italic;font-size:12pt; line-height:1.7; margin-top:60px; text-align:justify;">

        <h2 style="text-align:center; margin-bottom:35px; font-family:times; font-weight:bold; font-size:24pt;">
            PERMISO DE EVENTO COMUNITARIO
        </h2>

        <p>
            Quien suscribe, el <?php echo htmlspecialchars($c['nombre']) ?>, por medio de la presente concede el permiso respectivo al
            ciudadano(a): <strong><?= $nombre ?> <?= $apellido ?></strong>, titular de la Cédula de Identidad Nº
            <strong><?= $cedula ?></strong>, para que realice el evento social y comunitario:
            <strong><?= $evento ?></strong> el día
            <strong><?= $dia_evento ?></strong> de <strong><?= $mes_evento ?></strong> del
            <strong><?= $anio_evento ?></strong>, por motivo de:
            <strong><?= $motivo ?></strong>.
        </p>

        <p>
            El mismo se realizará en la calle <strong><?= $calle_evento ?></strong> del Sector Guaiqueries II,
            en el horario comprendido desde <strong><?= $hora_inicio ?></strong> hasta
            <strong><?= $hora_fin ?></strong> con la participación de los habitantes de la Comunidad e invitados.
        </p>

        <p>
            En consecuencia, se emite a los fines de tramitar ante las autoridades gubernamentales el consentimiento de
            dicha actividad.
        </p>

        <p>
            Expedida para los fines legales que se estimen convenientes en <?php echo htmlspecialchars($c['parroquia']) ?>, a los
            <strong><?= date('d') ?></strong> días del mes de <strong><?= $mes_actual ?></strong> de
            <strong><?= date('Y') ?></strong>.
        </p>

    </div>

        <!-- FIRMAS -->
        <div style="position: absolute; left: 0mm; width: 160mm; bottom: 10mm; height: 45mm; vertical-align: bottom; font-family: times; font-style: italic; font-size: 12pt; line-height: 1.7; page-break-inside: avoid;">
            <table style="width:100%; text-align:center;">
                <tr>
                    <td style="width:33%;">
                        <img src="<?php echo $f1 ?>" style="width:100px; max-height:70px;"><br>
                        _____________________<br>
                        <?php echo htmlspecialchars($cargo1, ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td style="width:33%;">
                        <img src="<?php echo $sl ?>" style="width:100px; max-height:70px;"><br>
                        _____________________<br>
                        <?php echo htmlspecialchars($c['nombre']) ?>
                    </td>

                    <td style="width:33%;">
                        <img src="<?php echo $f2 ?>" style="width:100px; max-height:70px;"><br>
                        _____________________<br>
                        <?php echo htmlspecialchars($cargo2, ENT_QUOTES, 'UTF-8') ?>
                    </td>
                </tr>
            </table>
        </div>

</page>