<?php foreach ($jornadas as $jid => $j): ?>
<page backtop="12mm" backbottom="15mm" backleft="12mm" backright="12mm">
    <page_footer>
        <table style="width: 100%; font-size: 6px; text-align: center; color: #715B80;" align="center" cellpadding="0" cellspacing="0">
            <tr><td>SIGECO - Sistema de Gestión Comunal</td></tr>
            <tr><td>página [[page_cu]]/[[page_nb]]</td></tr>
        </table>
    </page_footer>

    
    <!-- ENCABEZADO: SIGECO + BADGE (CORREGIDO ALINEACIÓN) -->
    <table cellpadding="0" cellspacing="0" style="width: 100%; margin-top: 6px; margin-bottom: 6px;">
        <tr>
            <td style="border: none; width: 60%; padding: 0; vertical-align: middle;">
                <b style="font-size: 20px; color: #4A285D;">SIGECO</b><br>
                <br>
                <span style="font-size: 10px; color: #715B80;">SISTEMA DE GESTIÓN COMUNITARIA - CONSEJO COMUNAL GUAIQUERIES II</span>
            </td>
            <td style="border: none; width: 40%; padding: 0; text-align: right; vertical-align: middle;">
                <table cellpadding="6" cellspacing="0" style="border: solid 1px #D8BBE5; background: #F3E8F7; border-radius: 6px;" align="right">
                    <tr>
                        <td style="border: none; padding: 10px; text-align: center;">
                            <b style="font-size: 10px; color: #5B3A70; font-weight: bold;">REPORTE DE COMPRAS</b>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- LÍNEA INFERIOR GRUESA -->
<table cellpadding="0" cellspacing="0" style="width: 100%; margin-top: 4px; margin-bottom: 12px;">
    <tr>
        <td style="width: 100%; height: 2px; background-color: #5B3A70; border: none; padding: 0; font-size: 1px; line-height: 1px;">&nbsp;</td>
    </tr>
</table>

    <!-- TARJETA JORNADA -->
    <table cellpadding="0" cellspacing="0" style="width: 100%; border: solid 1px #E9D8F0; background: #FAF5FC; margin-bottom: 12px;">
        <tr>
            <td style="width: 33.33%; border-right: solid 1px #E9D8F0; padding: 6px 12px; vertical-align: middle;">
                <span style="font-size: 7px; color: #8A6D9B; font-weight: bold;">N° JORNADA</span><br>
                <b style="font-size: 14px; color: #333333;">#<?php echo (int)$j['numero'] ?></b>
            </td>
            <td style="width: 33.33%; border-right: solid 1px #E9D8F0; padding: 6px 12px; vertical-align: middle;">
                <span style="font-size: 7px; color: #8A6D9B; font-weight: bold;">FECHA DE INICIO</span><br>
                <b style="font-size: 14px; color: #333333;"><?php echo date('d/m/Y', strtotime($j['fecha_apertura'])) ?></b>
            </td>
            <td style="width: 33.33%; padding: 6px 12px; vertical-align: middle;">
                <span style="font-size: 7px; color: #8A6D9B; font-weight: bold;">ESTADO DE CIERRE</span><br>
                <?php if ($j['estado'] == 'abierta'): ?>
                    <table cellpadding="2" cellspacing="0" style="background: #FFF3C4; border: solid 1px #FFE680; margin-top: 2px;">
                        <tr><td style="border: none; padding: 1px 6px;"><b style="font-size: 8px; color: #8A6D00;">Sin cierre</b></td></tr>
                    </table>
                <?php else: ?>
                    <table cellpadding="2" cellspacing="0" style="background: #E8F5E9; border: solid 1px #A5D6A7; margin-top: 2px;">
                        <tr><td style="border: none; padding: 1px 6px;"><b style="font-size: 8px; color: #2E7D32;"><?php echo date('d/m/Y', strtotime($j['fecha_cierre'])) ?></b></td></tr>
                    </table>
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <!-- TÍTULO SECCIÓN -->
    <table cellpadding="0" cellspacing="0" style="width: 100%; margin-bottom: 6px;">
        <tr>
            <td style="border: none; border-left: solid 4px #8E5DAA; padding-left: 6px; font-size: 11px; font-weight: bold; color: #5B3A70;">Detalle de Registros de Compra</td>
        </tr>
    </table>

    <!-- TABLA DATOS -->
    <table cellpadding="0" cellspacing="0" style="width: 100%; border-collapse: collapse; font-size: 8px;">
        <thead>
            <tr>
                <th style="width: 5%; background: #5B3A70; color: #FFFFFF; padding: 5px 2px; text-align: center; border: solid 1px #5B3A70;">#</th>
                <th style="width: 32%; background: #5B3A70; color: #FFFFFF; padding: 5px 4px; text-align: left; border: solid 1px #5B3A70;">JEFE DE FAMILIA</th>
                <th style="width: 25%; background: #5B3A70; color: #FFFFFF; padding: 5px 4px; text-align: left; border: solid 1px #5B3A70;">TIPO CILINDRO</th>
                <th style="width: 8%; background: #5B3A70; color: #FFFFFF; padding: 5px 2px; text-align: center; border: solid 1px #5B3A70;">CANT.</th>
                <th style="width: 15%; background: #5B3A70; color: #FFFFFF; padding: 5px 2px; text-align: center; border: solid 1px #5B3A70;">MÉTODO PAGO</th>
                <th style="width: 15%; background: #5B3A70; color: #FFFFFF; padding: 5px 4px; text-align: right; border: solid 1px #5B3A70;">TOTAL (BS.)</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; foreach ($j['registros'] as $r): ?>
            <tr>
                <td style="border: solid 1px #E9D8F0; padding: 5px 2px; text-align: center; vertical-align: middle;"><?php echo $i ?></td>
                <td style="border: solid 1px #E9D8F0; padding: 5px 4px; vertical-align: middle;">
                    <b style="color: #222222;"><?php echo htmlspecialchars(mb_convert_case($r->nombre . ' ' . $r->apellido, MB_CASE_UPPER)) ?></b><br>
                    <span style="font-size: 7px; color: #8A6D9B;">C.I. <?php echo htmlspecialchars($r->cedula) ?></span>
                </td>
                <td style="border: solid 1px #E9D8F0; padding: 5px 4px; vertical-align: middle;">
                    <?php
                    $det = json_decode($r->detalle_json, true);
                    if ($det) {
                        $parts = [];
                        foreach ($det as $idx => $item) {
                            $parts[] = ($idx + 1) . '. ' . $item['tamano'];
                        }
                        echo implode('<br>', $parts);
                    } else {
                        echo '-';
                    }
                    ?>
                </td>
                <td style="border: solid 1px #E9D8F0; padding: 5px 2px; text-align: center; vertical-align: middle;"><?php echo (int)$r->cantidad_compra ?></td>
                <td style="border: solid 1px #E9D8F0; padding: 5px 2px; text-align: center; vertical-align: middle;"><?php echo htmlspecialchars($r->metodo_pago ?? '-') ?></td>
                <td style="border: solid 1px #E9D8F0; padding: 5px 4px; text-align: right; vertical-align: middle;"><b><?php echo number_format($r->precio, 2, ',', '.') ?></b></td>
            </tr>
            <?php $i++; endforeach; ?>
        </tbody>
    </table>

    <!-- RESUMEN CORREGIDO (ALINEADO A LA DERECHA SIN ERRORES DE MARGEN) -->
    <table cellpadding="0" cellspacing="0" style="width: 220px; border: solid 1px #D8BBE5; background: #F3E8F7; border-radius: 6px; margin-top: 10px;" align="right">
        <tr>
            <td style="width: 50%; border: none; padding: 4px 8px; font-size: 8px; color: #333333;">Total Registros:</td>
            <td style="width: 50%; border: none; padding: 4px 8px; font-size: 8px; text-align: right; color: #333333;"><b><?php echo $j['total_registros'] ?></b></td>
        </tr>
        <tr>
            <td style="border: none; border-bottom: solid 1px #D8BBE5; padding: 4px 8px; font-size: 8px; color: #333333;">Total Cilindros:</td>
            <td style="border: none; border-bottom: solid 1px #D8BBE5; padding: 4px 8px; font-size: 8px; text-align: right; color: #333333;"><b><?php echo $j['total_cilindros'] ?> unid.</b></td>
        </tr>
        <tr>
            <td style="border: none; padding: 5px 8px; font-size: 9.5px; font-weight: bold; color: #5B3A70;">Monto Total:</td>
            <td style="border: none; padding: 5px 8px; font-size: 9.5px; font-weight: bold; color: #5B3A70; text-align: right;">Bs. <?php echo number_format($j['monto_total'], 2, ',', '.') ?></td>
        </tr>
    </table>

    
</page>
<?php endforeach; ?>