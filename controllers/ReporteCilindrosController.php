<?php
include("secure_area.php");
class ReporteCilindrosController extends secure_area {
    function __construct() {
        parent::__construct();
        $this->load->model("Jornada");
        $this->load->model("Cilindro");
        $this->load->model("User");
        $this->load->library("ExcelHelper");
    }

    function index() {
        if (!$this->session->userdata('search_data_cilindros')) {
            $params = [
                "empresa" => "",
                "tamano" => "",
                "jefe" => "",
                "calle" => "",
                "stock_bajo" => ""
            ];
            $this->session->set_userdata('search_data_cilindros', $params);
        }

        $params = $this->session->userdata('search_data_cilindros');
        $data = $params;
        $reporte = $this->Jornada->get_all_report($params);

        // Obtener tamaños ordenados
        $tamanos_raw = $this->Cilindro->get_tamanos();
        $tamanos_str = array();
        foreach ($tamanos_raw as $t) {
            $tamanos_str[] = trim($t->tamano);
        }
        $orden = ['Pequeña', 'Regular', 'Mediana', 'Grande'];
        $tamanos_ordenados = array();
        foreach ($orden as $o) {
            foreach ($tamanos_str as $t) {
                if (strcasecmp($t, $o) === 0) $tamanos_ordenados[] = $t;
            }
        }

        // Agrupar por jefe
        $jefes = array();
        foreach ($reporte as $c) {
            $key = $c->jefe_cedula;
            if (!isset($jefes[$key])) {
                $jefes[$key] = (object) array(
                    'jefe_nombre'   => $c->jefe_nombre,
                    'jefe_apellido' => $c->jefe_apellido,
                    'jefe_cedula'   => $c->jefe_cedula,
                    'nombre_calle'  => $c->nombre_calle,
                    'datos'         => array_fill_keys($tamanos_ordenados, 0),
                    'stock_total'   => 0,
                    'empresas'      => array(),
                );
            }
            $tam = trim($c->tamano);
            if (isset($jefes[$key]->datos[$tam])) {
                $jefes[$key]->datos[$tam] += (int)$c->stock_actual;
            }
            $jefes[$key]->stock_total += (int)$c->stock_actual;
            $jefes[$key]->empresas[$c->empresa] = true;
            if (!isset($jefes[$key]->cilindros_detalle)) {
                $jefes[$key]->cilindros_detalle = array();
            }
            $jefes[$key]->cilindros_detalle[] = (object) array(
                'empresa'  => $c->empresa,
                'tamano'   => trim($c->tamano),
                'cantidad' => $c->stock_actual,
            );
        }

        $jefes = array_values($jefes);

        // Paginación
        $por_pagina = 6;
        $pagina = max(1, (int)($_GET['pagina'] ?? 1));
        $total_jefes = count($jefes);
        $total_paginas = max(1, ceil($total_jefes / $por_pagina));
        $pagina = min($pagina, $total_paginas);
        $jefes = array_slice($jefes, ($pagina - 1) * $por_pagina, $por_pagina);

        $data["jefes"] = $jefes;
        $data["pagina"] = $pagina;
        $data["total_paginas"] = $total_paginas;
        $data["total_jefes"] = $total_jefes;
        $data["tamanos_str"] = $tamanos_ordenados;
        $data["empresas"] = $this->Cilindro->get_empresas();
        $data["tamanos"] = $this->Cilindro->get_tamanos();
        $data["calles"] = $this->Cilindro->get_calles();

        $this->load->view("report/form/reporte_cilindros", $data);
    }

    function filtrar() {
        $params = $this->session->userdata('search_data_cilindros');

        $params["empresa"] = trim($_POST["empresa"] ?? "");
        $params["tamano"] = trim($_POST["tamano"] ?? "");
        $params["jefe"] = trim($_POST["jefe"] ?? "");
        $params["calle"] = trim($_POST["calle"] ?? "");
        $params["stock_bajo"] = trim($_POST["stock_bajo"] ?? "");

        $this->session->set_userdata('search_data_cilindros', $params);
        redirect('reportecilindros');
    }

    function limpiar() {
        $this->session->unset_userdata('search_data_cilindros');
        redirect('reportecilindros');
    }

    function pdf() {
        set_time_limit(300);
        $params = $this->session->userdata('search_data_cilindros');
        $data = $params;
        $reporte = $this->Jornada->get_all_report_agrupado($params);
        $data["jefes"] = $reporte['jefes'];
        $data["columnas"] = $reporte['columnas'];
        $data["tamanos_str"] = $reporte['tamanos'];
        $data["empresas_str"] = $reporte['empresas'];

        $stock_total = 0;
        foreach ($reporte['jefes'] as $j) {
            $stock_total += $j->stock_total;
        }
        $data["stock_total"] = $stock_total;

        $this->load->library("ReportePdf");
        $this->reportepdf->set_parameters("L", "A3");
        $this->reportepdf->view("report/pdf/reporte_cilindros_pdf", $data);
        $this->reportepdf->generatePDF("Reporte_Cilindros_Gas.pdf", "D");
    }

    function excel() {
        require_once APPPATH . 'vendor/autoload.php';

        $params = $this->session->userdata('search_data_cilindros');
        $reporte = $this->Jornada->get_all_report_agrupado($params);
        $jefes = $reporte['jefes'];
        $columnas = $reporte['columnas'];
        $tamanos_str = $reporte['tamanos'];
        $empresas_str = $reporte['empresas'];

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $num_data_cols = count($columnas);
        $total_cols = 4 + $num_data_cols + 1;
        $last_col_letter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($total_cols);
        $cols = [];
        for ($i = 1; $i <= $total_cols; $i++) {
            $cols[] = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i);
        }

        $row_h1 = 3;
        $row_h2 = 4;

        // Título y subtítulo
        $end_col = $cols[$total_cols - 1];
        $sheet->mergeCells("A1:{$end_col}1");
        $sheet->setCellValue('A1', 'REPORTE DE CILINDROS — CONSEJO COMUNAL GUAIQUERIES II');
        ExcelHelper::set_title_style($sheet, 'A1', $end_col);
        $title_range = 'A1:' . $end_col . '1';
        $sheet->getStyle($title_range)->getBorders()->getAllBorders()->setBorderStyle('medium');
        $sheet->getStyle($title_range)->getBorders()->getAllBorders()->getColor()->setRGB('9B72AA');
        $sheet->getStyle($title_range)->getAlignment()->setHorizontal('center');
        $sheet->getStyle($title_range)->getAlignment()->setVertical('center');
        $sheet->getRowDimension(1)->setRowHeight(28);

        $sheet->mergeCells("A2:{$end_col}2");
        $sheet->setCellValue('A2', 'Generado: ' . date('d/m/Y H:i'));
        ExcelHelper::set_subtitle_style($sheet, 'A2');
        $subtitle_range = 'A2:' . $end_col . '2';
        $sheet->getStyle($subtitle_range)->getBorders()->getAllBorders()->setBorderStyle('thin');
        $sheet->getStyle($subtitle_range)->getBorders()->getAllBorders()->getColor()->setRGB('9B72AA');
        $sheet->getStyle($subtitle_range)->getAlignment()->setHorizontal('center');
        $sheet->getStyle($subtitle_range)->getAlignment()->setVertical('center');
        $sheet->getRowDimension(2)->setRowHeight(18);

        // Encabezados fila 3
        $sheet->setCellValue('A' . $row_h1, 'Nº');
        $sheet->mergeCells('A' . $row_h1 . ':A' . $row_h2);
        $sheet->setCellValue('B' . $row_h1, 'NOMBRE DEL JEFE DE FAMILIA');
        $sheet->mergeCells('B' . $row_h1 . ':B' . $row_h2);
        $sheet->setCellValue('C' . $row_h1, 'CÉDULA');
        $sheet->mergeCells('C' . $row_h1 . ':C' . $row_h2);
        $sheet->setCellValue('D' . $row_h1, 'DIRECCIÓN');
        $sheet->mergeCells('D' . $row_h1 . ':D' . $row_h2);

        $col_idx = 5;
        foreach ($tamanos_str as $tam) {
            $col_start = $cols[$col_idx - 1];
            $col_end = $cols[$col_idx - 1 + count($empresas_str) - 1];
            $sheet->mergeCells($col_start . $row_h1 . ':' . $col_end . $row_h1);
            $sheet->setCellValue($col_start . $row_h1, $tam);
            $col_idx += count($empresas_str);
        }

        $sheet->setCellValue($last_col_letter . $row_h1, 'TOTAL');
        $sheet->mergeCells($last_col_letter . $row_h1 . ':' . $last_col_letter . $row_h2);

        // Encabezados fila 4
        $col_idx = 5;
        foreach ($tamanos_str as $tam) {
            foreach ($empresas_str as $emp) {
                $sheet->setCellValue($cols[$col_idx - 1] . $row_h2, $emp);
                $col_idx++;
            }
        }

        // Estilos encabezados por rango
        $header_range = 'A' . $row_h1 . ':' . $last_col_letter . $row_h2;
        $sheet->getStyle($header_range)->getFont()->setBold(true);
        $sheet->getStyle($header_range)->getFont()->setSize(9);
        $sheet->getStyle($header_range)->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getStyle($header_range)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle($header_range)->getFill()->getStartColor()->setRGB('9B72AA');
        $sheet->getStyle($header_range)->getAlignment()->setHorizontal('center');
        $sheet->getStyle($header_range)->getAlignment()->setVertical('center');
        $sheet->getStyle($header_range)->getBorders()->getAllBorders()->setBorderStyle('thin');
        $sheet->getStyle($header_range)->getBorders()->getAllBorders()->getColor()->setRGB('9B72AA');
        $sheet->getRowDimension($row_h1)->setRowHeight(22);
        $sheet->getRowDimension($row_h2)->setRowHeight(20);

        // Datos
        $row = $row_h2 + 1;
        $totales_col = array_fill_keys($columnas, 0);
        $gran_total = 0;

        // Preparar rango de datos para estilo masivo
        $data_start_row = $row;
        $data_end_row = $row + count($jefes) - 1;

        foreach ($jefes as $j) {
            $sheet->setCellValue('A' . $row, $row - $row_h2);
            $sheet->setCellValue('B' . $row, mb_convert_case($j->jefe_nombre . ' ' . $j->jefe_apellido, MB_CASE_UPPER));
            $sheet->setCellValue('C' . $row, $j->jefe_cedula);
            $sheet->setCellValue('D' . $row, $j->nombre_calle);

            $col_idx = 5;
            foreach ($columnas as $col) {
                $val = $j->datos[$col] > 0 ? $j->datos[$col] : '';
                $sheet->setCellValue($cols[$col_idx - 1] . $row, $val);
                $col_idx++;
            }

            $sheet->setCellValue($last_col_letter . $row, $j->stock_total);

            foreach ($columnas as $col) {
                $totales_col[$col] += $j->datos[$col];
            }
            $gran_total += $j->stock_total;
            $row++;
        }

        // Aplicar estilos de datos por rango completo (una sola vez)
        if (count($jefes) > 0) {
            $data_range = 'A' . $data_start_row . ':' . $last_col_letter . $data_end_row;
            $sheet->getStyle($data_range)->getFont()->setSize(11);
            $sheet->getStyle($data_range)->getFont()->getColor()->setRGB('000000');
            $sheet->getStyle($data_range)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            $sheet->getStyle($data_range)->getFill()->getStartColor()->setRGB('FFFFFF');
            $sheet->getStyle($data_range)->getBorders()->getAllBorders()->setBorderStyle('thin');
            $sheet->getStyle($data_range)->getBorders()->getAllBorders()->getColor()->setRGB('D4BDE0');
            $sheet->getStyle($data_range)->getAlignment()->setVertical('center');

            // Centrar columnas numéricas por rango
            $center_range = 'A' . $data_start_row . ':A' . $data_end_row;
            $sheet->getStyle($center_range)->getAlignment()->setHorizontal('center');
            $center_range2 = 'C' . $data_start_row . ':C' . $data_end_row;
            $sheet->getStyle($center_range2)->getAlignment()->setHorizontal('center');
            $center_range3 = 'E' . $data_start_row . ':' . $cols[$total_cols - 2] . $data_end_row;
            $sheet->getStyle($center_range3)->getAlignment()->setHorizontal('center');
            $center_range4 = $last_col_letter . $data_start_row . ':' . $last_col_letter . $data_end_row;
            $sheet->getStyle($center_range4)->getAlignment()->setHorizontal('center');

            // Filas alternas por rango
            for ($r = $data_start_row; $r <= $data_end_row; $r += 2) {
                $alt_range = 'A' . $r . ':' . $last_col_letter . $r;
                $sheet->getStyle($alt_range)->getFill()->getStartColor()->setRGB('F9F6FC');
            }

            // Negrita total por rango
            $sheet->getStyle($center_range4)->getFont()->setBold(true);

            $sheet->getDefaultRowDimension()->setRowHeight(20);
        }

        // Fila de totales
        $sheet->mergeCells('A' . $row . ':D' . $row);
        $sheet->setCellValue('A' . $row, 'TOTALES POR TAMAÑO');

        $col_idx = 5;
        foreach ($columnas as $col) {
            $val = $totales_col[$col] > 0 ? $totales_col[$col] : '';
            $sheet->setCellValue($cols[$col_idx - 1] . $row, $val);
            $col_idx++;
        }
        $sheet->setCellValue($last_col_letter . $row, $gran_total);

        // Estilo fila totales por rango
        $total_range = 'A' . $row . ':' . $last_col_letter . $row;
        $sheet->getStyle($total_range)->getFont()->setBold(true);
        $sheet->getStyle($total_range)->getFont()->setSize(11);
        $sheet->getStyle($total_range)->getFont()->getColor()->setRGB('7B5A8A');
        $sheet->getStyle($total_range)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle($total_range)->getFill()->getStartColor()->setRGB('F5EFF8');
        $sheet->getStyle($total_range)->getBorders()->getTop()->setBorderStyle('medium');
        $sheet->getStyle($total_range)->getBorders()->getTop()->getColor()->setRGB('9B72AA');
        $sheet->getStyle($total_range)->getBorders()->getBottom()->setBorderStyle('double');
        $sheet->getStyle($total_range)->getBorders()->getBottom()->getColor()->setRGB('9B72AA');
        $sheet->getStyle($total_range)->getAlignment()->setHorizontal('center');
        $sheet->getRowDimension($row)->setRowHeight(24);

        // Última celda del total en morado
        $sheet->getStyle($last_col_letter . $row)->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getStyle($last_col_letter . $row)->getFill()->getStartColor()->setRGB('9B72AA');

        // Anchos de columna
        $widths = array_fill(0, $total_cols, 12);
        $widths[0] = 6;
        $widths[1] = 28;
        $widths[2] = 14;
        $widths[3] = 18;
        $widths[$total_cols - 1] = 10;
        ExcelHelper::set_column_widths($sheet, $widths, $cols);

        ExcelHelper::send_file($spreadsheet, "Reporte_Cilindros_" . date('Y-m-d') . ".xlsx");
    }
}
