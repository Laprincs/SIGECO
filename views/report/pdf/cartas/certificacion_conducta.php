<?php
// Array con los meses en español
$meses = [
    1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
    5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
    9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
];
$mes = $meses[date('n')];
$f1 = isset($firma1) ? $firma1 : './assets/img/firma1.jpg';
$f2 = isset($firma2) ? $firma2 : './assets/img/firma2.jpg';
$sl = isset($sello_img) ? $sello_img : './assets/img/sello.jpg';
$cargo1 = isset($cargo1) ? $cargo1 : 'Vocera Educación y Formación';
$cargo2 = isset($cargo2) ? $cargo2 : 'Vocero Administración Financiera';
$c = isset($consejo) ? $consejo : ['nombre'=>'Consejo Comunal Guaiqueries II','rif'=>'C-29930301-1','parroquia'=>'Altagracia de Orituco','municipio'=>'José Tadeo Monagas','estado'=>'Guárico'];

?>

<page backtop="30mm" backbottom="20mm" backleft="20mm" backright="20mm">

    <!-- Encabezado -->
    <page_header>
        <div
            style="width:100%; text-align:center; font-family:times; font-style:italic; font-size:14pt; margin-top:20px; margin-bottom:15px;">
            República Bolivariana de Venezuela <br>
            <?php echo htmlspecialchars($c['nombre']) ?> Rif. <?php echo htmlspecialchars($c['rif']) ?> <br>
            <?php echo htmlspecialchars($c['parroquia']) ?><br>
            Municipio <?php echo htmlspecialchars($c['municipio']) ?><br>
            Estado <?php echo htmlspecialchars($c['estado']) ?>.
        </div>
    </page_header>

    <!-- Pie de página -->
    <page_footer>
        <div
            style="width:100%; text-align:center; font-family:times; font-style:italic; font-size:10pt; margin-top:5px;">
            &copy; <?php echo htmlspecialchars($c['nombre']) ?>
        </div>
    </page_footer>

    <!-- Cuerpo del documento -->
    <div
        style="font-family:times; font-style:italic; font-size:12pt; line-height:1.7; margin-top:60px; text-align:justify;">

        <h2 style="text-align:center; margin-bottom:35px; font-family:times; font-weight:bold; font-size:24pt;">
            CERTIFICACIÓN DE CONDUCTA
        </h2>

        <p>
            Quien suscribe, el <?php echo htmlspecialchars($c['nombre']) ?>, <?php echo htmlspecialchars($c['parroquia']) ?>, Municipio <?php echo htmlspecialchars($c['municipio']) ?>,
            Estado <?php echo htmlspecialchars($c['estado']) ?>, hace constar por medio de la presente que el/la ciudadano(a):
            <strong><?= $persona->nombre . ' ' . $persona->apellido; ?></strong>, Venezolano(a), de
            <strong><?= $persona->edad ?? 'N/A'; ?></strong> años de edad, titular de la Cédula de Identidad Nº
            <strong><?= $persona->cedula ?? 'N/A'; ?></strong>, residente de esta Comunidad de Guaiqueries II en:
            <strong><?= $persona->calle ?? '________'; ?></strong><?php
                $casaTxt = trim($persona->numero_de_casa ?? '');
                if ($casaTxt !== '') {
                    $esDepto = preg_match('/^(apto|apartamento|departamento|casa)/i', $casaTxt);
                    echo ', ' . ($esDepto ? $casaTxt : 'casa Nº ' . $casaTxt);
                }
            ?>, teléfono
            <strong><?= $persona->telefono ?? '________'; ?></strong>, ha demostrado una conducta
            <strong><?= !empty($persona->conducta) ? $persona->conducta : '________'; ?></strong>,
            según lo observado hasta el momento.
        </p>

        <p>
            Expedida a petición de la parte interesada para trámites de:
            <strong><?= !empty($persona->para_tramites) ? $persona->para_tramites : '________'; ?></strong>, en
            <?php echo htmlspecialchars($c['parroquia']) ?>, a los <strong><?= date('d'); ?></strong> días del mes de
            <strong><?= $mes; ?></strong> del año <strong><?= date('Y'); ?></strong>.
        </p>

    </div>

        <!-- FIRMAS -->
        <div style="position: absolute; left: 0mm; width: 160mm; bottom: 10mm; height: 45mm; vertical-align: bottom; font-family: times; font-style: italic; font-size: 12pt; line-height: 1.7; page-break-inside: avoid;">

            <table style="width:100%; text-align:center; border:0;">

                <tr>

                    <!-- FIRMA 1 -->
                    <td style="width:33%; vertical-align:top;">
                        <img src="<?php echo $f1 ?>" style="width:100px; max-height:70px;"><br>
                        _____________________<br>
                        <?php echo htmlspecialchars($cargo1, ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <!-- SELLO -->
                    <td style="width:33%; vertical-align:top;">
                        <img src="<?php echo $sl ?>" style="width:100px; max-height:70px;"><br>
                        _____________________<br>
                        <?php echo htmlspecialchars($c['nombre']) ?>
                    </td>

                    <!-- FIRMA 2 -->
                    <td style="width:33%; vertical-align:top;">
                        <img src="<?php echo $f2 ?>" style="width:100px; max-height:70px;"><br>
                        _____________________<br>
                        <?php echo htmlspecialchars($cargo2, ENT_QUOTES, 'UTF-8') ?>
                    </td>

                </tr>

            </table>

        </div>

</page>