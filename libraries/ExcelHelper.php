<?php
class ExcelHelper {

    /**
     * Aplicar estilo de título a celda
     */
    public static function set_title_style($sheet, $cell, $colspan_end) {
        $sheet->getStyle($cell)->getFont()->setBold(true);
        $sheet->getStyle($cell)->getFont()->setSize(14);
        $sheet->getStyle($cell)->getFont()->getColor()->setRGB('4A2E75');
        $sheet->getStyle($cell)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle($cell)->getFill()->getStartColor()->setRGB('F2EBF9');
        $sheet->getStyle($cell)->getAlignment()->setHorizontal('center');
        $sheet->getStyle($cell)->getAlignment()->setVertical('center');
        $sheet->getStyle($cell)->getBorders()->getTop()->setBorderStyle('medium');
        $sheet->getStyle($cell)->getBorders()->getTop()->getColor()->setRGB('9B72AA');
        $sheet->getStyle($cell)->getBorders()->getBottom()->setBorderStyle('medium');
        $sheet->getStyle($cell)->getBorders()->getBottom()->getColor()->setRGB('9B72AA');
    }

    /**
     * Aplicar estilo de subtítulo a celda
     */
    public static function set_subtitle_style($sheet, $cell) {
        $sheet->getStyle($cell)->getFont()->setSize(10);
        $sheet->getStyle($cell)->getFont()->getColor()->setRGB('9B72AA');
        $sheet->getStyle($cell)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle($cell)->getFill()->getStartColor()->setRGB('F2EBF9');
        $sheet->getStyle($cell)->getAlignment()->setHorizontal('center');
        $sheet->getStyle($cell)->getAlignment()->setVertical('center');
    }

    /**
     * Aplicar estilo de header a celda
     */
    public static function set_header_style($sheet, $cell) {
        $sheet->getStyle($cell)->getFont()->setBold(true);
        $sheet->getStyle($cell)->getFont()->setSize(9);
        $sheet->getStyle($cell)->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getStyle($cell)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle($cell)->getFill()->getStartColor()->setRGB('9B72AA');
        $sheet->getStyle($cell)->getAlignment()->setHorizontal('center');
        $sheet->getStyle($cell)->getAlignment()->setVertical('center');
        self::set_cell_borders($sheet, $cell, 'thin', '9B72AA');
    }

    /**
     * Aplicar bordes a celda
     */
    public static function set_cell_borders($sheet, $cell, $style = 'thin', $color = 'D4BDE0') {
        $sheet->getStyle($cell)->getBorders()->getLeft()->setBorderStyle($style);
        $sheet->getStyle($cell)->getBorders()->getLeft()->getColor()->setRGB($color);
        $sheet->getStyle($cell)->getBorders()->getRight()->setBorderStyle($style);
        $sheet->getStyle($cell)->getBorders()->getRight()->getColor()->setRGB($color);
        $sheet->getStyle($cell)->getBorders()->getTop()->setBorderStyle($style);
        $sheet->getStyle($cell)->getBorders()->getTop()->getColor()->setRGB($color);
        $sheet->getStyle($cell)->getBorders()->getBottom()->setBorderStyle($style);
        $sheet->getStyle($cell)->getBorders()->getBottom()->getColor()->setRGB($color);
    }

    /**
     * Aplicar estilo de fila de datos
     */
    public static function set_row_style($sheet, $row, $is_odd = true) {
        $bg = $is_odd ? 'FAF5FC' : 'FFFFFF';
        $range = 'A' . $row . ':Z' . $row;
        $sheet->getStyle($range)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle($range)->getFill()->getStartColor()->setRGB($bg);
        $sheet->getStyle($range)->getFont()->setSize(9);
        $sheet->getStyle($range)->getAlignment()->setVertical('center');
        self::set_cell_borders($sheet, $range, 'thin', 'D4BDE0');
        $sheet->getRowDimension($row)->setRowHeight(24);
    }

    /**
     * Aplicar estilos de columna
     */
    public static function set_column_widths($sheet, $widths, $cols) {
        foreach ($widths as $i => $w) {
            $sheet->getColumnDimension($cols[$i])->setWidth($w);
        }
    }

    /**
     * Generar header de Excel con título y subtítulo
     */
    public static function generate_header($sheet, $title, $total_cols, $cols) {
        $end_col = $cols[$total_cols - 1];

        // Título
        $sheet->mergeCells("A1:{$end_col}1");
        $sheet->setCellValue('A1', $title);
        self::set_title_style($sheet, 'A1', $end_col);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // Subtítulo
        $sheet->mergeCells("A2:{$end_col}2");
        $sheet->setCellValue('A2', 'Generado: ' . date('d/m/Y H:i'));
        self::set_subtitle_style($sheet, 'A2');
        $sheet->getRowDimension(2)->setRowHeight(18);
    }

    /**
     * Generar headers de columna
     */
    public static function generate_column_headers($sheet, $headers, $cols, $start_row = 3) {
        foreach ($headers as $i => $h) {
            $cell = $cols[$i] . $start_row;
            $sheet->setCellValue($cell, $h);
            self::set_header_style($sheet, $cell);
        }
        $sheet->getRowDimension($start_row)->setRowHeight(26);
    }

    /**
     * Estilo para celdas de sub-header (fila inferior, color lila claro)
     */
    public static function set_subheader_style($sheet, $cell, $color_bg = 'C4A6D1', $color_text = '333333') {
        self::set_header_style($sheet, $cell);
        $sheet->getStyle($cell)->getFill()->getStartColor()->setRGB($color_bg);
        $sheet->getStyle($cell)->getFont()->getColor()->setRGB($color_text);
    }

    /**
     * Estilo para fila de datos con colores alternados (optimizado por rango)
     */
    public static function set_data_row_style($sheet, $row, $total_cols, $cols, $is_even = false) {
        $bg = $is_even ? 'F9F6FC' : 'FFFFFF';
        $start = $cols[0] . $row;
        $end = $cols[$total_cols - 1] . $row;
        $range = $start . ':' . $end;

        $sheet->getStyle($range)->getFont()->setSize(11);
        $sheet->getStyle($range)->getFont()->getColor()->setRGB('000000');
        $sheet->getStyle($range)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle($range)->getFill()->getStartColor()->setRGB($bg);
        $sheet->getStyle($range)->getBorders()->getLeft()->setBorderStyle('thin');
        $sheet->getStyle($range)->getBorders()->getLeft()->getColor()->setRGB('D4BDE0');
        $sheet->getStyle($range)->getBorders()->getRight()->setBorderStyle('thin');
        $sheet->getStyle($range)->getBorders()->getRight()->getColor()->setRGB('D4BDE0');
        $sheet->getStyle($range)->getBorders()->getTop()->setBorderStyle('thin');
        $sheet->getStyle($range)->getBorders()->getTop()->getColor()->setRGB('D4BDE0');
        $sheet->getStyle($range)->getBorders()->getBottom()->setBorderStyle('thin');
        $sheet->getStyle($range)->getBorders()->getBottom()->getColor()->setRGB('D4BDE0');
        $sheet->getStyle($range)->getAlignment()->setVertical('center');
        $sheet->getRowDimension($row)->setRowHeight(20);
    }

    /**
     * Estilo para celda de totales
     */
    public static function set_total_cell_style($sheet, $cell, $font_color = '7B5A8A', $bg = 'F5EFF8') {
        $sheet->getStyle($cell)->getFont()->setBold(true);
        $sheet->getStyle($cell)->getFont()->setSize(11);
        $sheet->getStyle($cell)->getFont()->getColor()->setRGB($font_color);
        $sheet->getStyle($cell)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle($cell)->getFill()->getStartColor()->setRGB($bg);
        $sheet->getStyle($cell)->getAlignment()->setVertical('center');
    }

    /**
     * Enviar archivo Excel al navegador
     */
    public static function send_file($spreadsheet, $filename) {
        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
        header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
        header("Content-Disposition: attachment; filename=$filename");
        header("Cache-Control: max-age=0");
        $writer->save("php://output");
        exit;
    }
}
