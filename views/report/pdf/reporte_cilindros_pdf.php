<page backtop="12mm" backbottom="15mm" backleft="5mm" backright="5mm">
    <page_footer>
        <table style="width: 100%; font-size: 8px; text-align: center;" align="center" cellpadding="0" cellspacing="0">
            <tr><td style="color: #9B72AA;">SIGECO - Sistema de Gestión Comunal</td></tr>
            <tr><td style="color: #9B72AA;">página [[page_cu]]/[[page_nb]]</td></tr>
        </table>
    </page_footer>

    <!-- ENCABEZADO: SIGECO + BADGE -->
    <table cellpadding="0" cellspacing="0" style="width: 100%; margin-top: 6px; margin-bottom: 6px;">
        <tr>
            <td style="border: none; width: 60%; padding: 0; vertical-align: middle;">
                <b style="font-size: 20px; color: #4A285D;">SIGECO</b><br>
                <br>
                <span style="font-size: 10px; color: #9B72AA;">SISTEMA DE GESTIÓN COMUNITARIA - CONSEJO COMUNAL GUAIQUERIES II</span>
            </td>
            <td style="border: none; width: 40%; padding: 0; text-align: right; vertical-align: middle;">
                <table cellpadding="6" cellspacing="0" style="border: solid 1px #D4BDE0; background: #F5EFF8; border-radius: 6px;" align="right">
                    <tr>
                        <td style="border: none; padding: 10px; text-align: center;">
                            <b style="font-size: 10px; color: #7B5A8A; font-weight: bold;">REPORTE DE CILINDROS</b>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- LÍNEA INFERIOR GRUESA -->
    <table cellpadding="0" cellspacing="0" style="width: 100%; margin-top: 4px; margin-bottom: 12px;">
        <tr>
            <td style="width: 100%; height: 2px; background-color: #9B72AA; border: none; padding: 0; font-size: 1px; line-height: 1px;">&nbsp;</td>
        </tr>
    </table>

    <!-- TÍTULO SECCIÓN -->
    <table cellpadding="0" cellspacing="0" style="width: 100%; margin-bottom: 6px;">
        <tr>
            <td style="border: none; border-left: solid 4px #9B72AA; padding-left: 6px; font-size: 11px; font-weight: bold; color: #7B5A8A;">Censo del Gas Completo - Guaiqueries II</td>
        </tr>
    </table>

    <!-- TABLA DATOS -->
    <?php
    $total_cols = 4 + (count($tamanos_str) * count($empresas_str)) + 1;
    $num_data_cols = count($tamanos_str) * count($empresas_str);
    
    // REDISTRIBUCIÓN DE PORCENTAJES
    $w_num = 3;        // % para Nº
    $w_nombre = 24;    // % para Nombre
    $w_ci = 10;        // % para Cédula
    $w_dir = 15;       // % para Dirección
    $w_total = 5;      // % para Total
    
    $resto_pct = 100 - ($w_num + $w_nombre + $w_ci + $w_dir + $w_total);
    $w_dinamica = ($num_data_cols > 0) ? ($resto_pct / $num_data_cols) : 0;
    ?>
    <table cellpadding="0" cellspacing="0" style="width: 100%; border-collapse: collapse; font-size: 11px;">
        <thead>
            <tr>
                <th rowspan="2" style="width: <?php echo $w_num ?>%; background: #9B72AA; color: #FFFFFF; padding: 6px 2px; text-align: center; border: solid 1px #9B72AA;">Nº</th>
                <th rowspan="2" style="width: <?php echo $w_nombre ?>%; background: #9B72AA; color: #FFFFFF; padding: 6px 4px; text-align: left; border: solid 1px #9B72AA;">NOMBRE DEL JEFE DE FAMILIA</th>
                <th rowspan="2" style="width: <?php echo $w_ci ?>%; background: #9B72AA; color: #FFFFFF; padding: 6px 3px; text-align: left; border: solid 1px #9B72AA;">CÉDULA</th>
                <th rowspan="2" style="width: <?php echo $w_dir ?>%; background: #9B72AA; color: #FFFFFF; padding: 6px 4px; text-align: left; border: solid 1px #9B72AA;">DIRECCIÓN</th>
                <?php foreach ($tamanos_str as $tam): ?>
                    <th colspan="<?php echo count($empresas_str); ?>" style="width: <?php echo ($w_dinamica * count($empresas_str)) ?>%; background: #9B72AA; color: #FFFFFF; padding: 6px 2px; text-align: center; border: solid 1px #9B72AA;"><?php echo htmlspecialchars($tam) ?></th>
                <?php endforeach; ?>
                <th rowspan="2" style="width: <?php echo $w_total ?>%; background: #9B72AA; color: #FFFFFF; padding: 6px 2px; text-align: center; border: solid 1px #9B72AA;">TOTAL</th>
            </tr>
            <tr>
                <?php foreach ($tamanos_str as $tam): ?>
                    <?php foreach ($empresas_str as $emp): ?>
                        <th style="width: <?php echo $w_dinamica ?>%; background: #C4A6D1; color: #333; padding: 4px 2px; text-align: center; border: solid 1px #C4A6D1; font-size: 10px;"><?php echo htmlspecialchars($emp) ?></th>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($jefes)): ?>
            <?php $n = 1; foreach ($jefes as $j): ?>
            <tr>
                <td style="width: <?php echo $w_num ?>%; border: solid 1px #D4BDE0; padding: 5px 2px; text-align: center; vertical-align: middle;"><?php echo $n++; ?></td>
                <td style="width: <?php echo $w_nombre ?>%; border: solid 1px #D4BDE0; padding: 5px 4px; vertical-align: middle;">
                    <b style="color: #222222;"><?php echo htmlspecialchars(mb_convert_case($j->jefe_nombre . ' ' . $j->jefe_apellido, MB_CASE_UPPER)) ?></b>
                </td>
                <td style="width: <?php echo $w_ci ?>%; border: solid 1px #D4BDE0; padding: 5px 3px; vertical-align: middle;">
                    <b style="color: #222222;"><?php echo htmlspecialchars($j->jefe_cedula) ?></b>
                </td>
                <td style="width: <?php echo $w_dir ?>%; border: solid 1px #D4BDE0; padding: 5px 4px; vertical-align: middle;"><?php echo htmlspecialchars($j->nombre_calle) ?></td>
                <?php foreach ($columnas as $col): ?>
                    <td style="width: <?php echo $w_dinamica ?>%; border: solid 1px #D4BDE0; padding: 5px 2px; text-align: center; vertical-align: middle; font-size: 11px;"><?php echo $j->datos[$col] > 0 ? $j->datos[$col] : ''; ?></td>
                <?php endforeach; ?>
                <td style="width: <?php echo $w_total ?>%; border: solid 1px #D4BDE0; padding: 5px 2px; text-align: center; vertical-align: middle; font-size: 11px;"><b><?php echo $j->stock_total ?></b></td>
            </tr>
            <?php endforeach; ?>
            <?php else: ?>
            <tr>
                <td colspan="<?php echo $total_cols ?>" style="border: solid 1px #D4BDE0; padding: 10px; text-align: center; color: #9B72AA; font-size: 11px;">No se encontraron cilindros</td>
            </tr>
            <?php endif; ?>
        </tbody>
        <?php if (!empty($jefes)): ?>
        <tfoot>
            <tr>
                <td colspan="4" style="width: <?php echo ($w_num + $w_nombre + $w_ci + $w_dir) ?>%; background: #F5EFF8; border: solid 1px #D4BDE0; padding: 6px 4px; text-align: right; font-weight: bold; color: #7B5A8A; font-size: 11px;">TOTALES POR TAMAÑO</td>
                <?php
                $totales_col = array_fill_keys($columnas, 0);
                $gran_total = 0;
                foreach ($jefes as $j) {
                    foreach ($columnas as $col) {
                        $totales_col[$col] += $j->datos[$col];
                        $gran_total += $j->datos[$col];
                    }
                }
                foreach ($columnas as $col): ?>
                    <td style="width: <?php echo $w_dinamica ?>%; background: #F5EFF8; border: solid 1px #D4BDE0; padding: 6px 2px; text-align: center; font-weight: bold; color: #7B5A8A; font-size: 11px;"><?php echo $totales_col[$col] > 0 ? $totales_col[$col] : ''; ?></td>
                <?php endforeach; ?>
                <td style="width: <?php echo $w_total ?>%; background: #9B72AA; border: solid 1px #9B72AA; padding: 6px 2px; text-align: center; font-weight: bold; color: #FFF; font-size: 11px;"><?php echo $gran_total ?></td>
            </tr>
        </tfoot>
        <?php endif; ?>
    </table>
</page>