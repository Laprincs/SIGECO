<?php
include("secure_area.php");
class ReporteJefeController extends secure_area {

    function __construct() {
        parent::__construct();
        $this->load->model("Jefe");
        $this->load->library("ExcelHelper");
    }

    function index() {
        $params = $this->session->userdata('search_data_jefes') ?? [
            "cedula" => "", "calle" => "", "genero" => "", "discapacidad" => "",
            "estudia" => "", "trabaja" => "", "edad_min" => "", "edad_max" => "", "tipo_persona" => ""
        ];

        $data = $params;
        $data["jefes"] = $this->Jefe->get_filtered_jefes($params);
        $data["calles"] = $this->Jefe->get_calles();

        $this->load->view("report/form/reporte_jefes", $data);
    }

    function search() {
        $params = $this->session->userdata('search_data_jefes');
        $params["cedula"]       = $_POST["cedula"] ?? "";
        $params["calle"]        = $_POST["calle"] ?? "";
        $params["genero"]       = $_POST["genero"] ?? "";
        $params["discapacidad"] = $_POST["discapacidad"] ?? "";
        $params["estudia"]      = $_POST["estudia"] ?? "";
        $params["trabaja"]      = $_POST["trabaja"] ?? "";
        $params["edad_min"]     = $_POST["edad_min"] ?? "";
        $params["edad_max"]     = $_POST["edad_max"] ?? "";
        $params["tipo_persona"] = $_POST["tipo_persona"] ?? "";

        $this->session->set_userdata('search_data_jefes', $params);
        redirect('reportejefe');
    }

    function limpiar_search() {
        $this->session->unset_userdata('search_data_jefes');
        redirect('reportejefe');
    }

    function pdf() {
        $this->load->library("ReportePdf");
        set_time_limit(300);
        $params = $this->session->userdata('search_data_jefes') ?? [
            "cedula" => "", "calle" => "", "genero" => "", "discapacidad" => "",
            "estudia" => "", "trabaja" => "", "edad_min" => "", "edad_max" => "", "tipo_persona" => ""
        ];
        $data["jefes"] = $this->Jefe->get_filtered_jefes($params);

        $this->reportepdf->set_parameters("L", "A4", "es", true, "UTF-8", array(3, 3, 3, 5));
        $this->reportepdf->view("report/pdf/reporte_jefes_pdf", $data);
        $this->reportepdf->generatePDF("Listado_Jefes.pdf", "D");
    }

    function excel() {
        require_once APPPATH . 'vendor/autoload.php';

        $params = $this->session->userdata('search_data_jefes') ?? [
            "cedula" => "", "calle" => "", "genero" => "", "discapacidad" => "",
            "estudia" => "", "trabaja" => "", "edad_min" => "", "edad_max" => "", "tipo_persona" => ""
        ];
        $jefes = $this->Jefe->get_filtered_jefes($params);

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $cols = ['A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z','AA'];
        $total_cols = 27;

        // Título
        $sheet->mergeCells('A1:AA1');
        $sheet->setCellValue('A1', 'Listado de Jefes de Familia — Consejo Comunal Guaiqueries II');
        $r_title = 'A1:AA1';
        $sheet->getStyle($r_title)->getFont()->setBold(true)->setSize(14)->getColor()->setRGB('4A2E75');
        $sheet->getStyle($r_title)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('F2EBF9');
        $sheet->getStyle($r_title)->getAlignment()->setHorizontal('center')->setVertical('center');
        $sheet->getStyle($r_title)->getBorders()->getTop()->setBorderStyle('medium')->getColor()->setRGB('9B72AA');
        $sheet->getStyle($r_title)->getBorders()->getBottom()->setBorderStyle('medium')->getColor()->setRGB('9B72AA');
        $sheet->getRowDimension(1)->setRowHeight(28);

        // Subtítulo
        $sheet->mergeCells('A2:AA2');
        $sheet->setCellValue('A2', 'Generado: ' . date('d/m/Y H:i'));
        $r_sub = 'A2:AA2';
        $sheet->getStyle($r_sub)->getFont()->setSize(10)->getColor()->setRGB('9B72AA');
        $sheet->getStyle($r_sub)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('F2EBF9');
        $sheet->getStyle($r_sub)->getAlignment()->setHorizontal('center')->setVertical('center');
        $sheet->getRowDimension(2)->setRowHeight(18);

        // Headers por rango
        $headers = ['Nº','Cédula','Nombre','Apellido','Género','Edad','Fecha Nac.','Teléfono','Correo','Estado','Municipio','Parroquia','Calle','Cód. Carnet','Ser. Carnet','Líder','Discap.','Niv. Estudio','Estudia','Qué estudia','Trabaja','Ocupación','Sabe Leer','Sabe Escribir','Parentesco','Total Carga','Tipo Persona'];
        foreach ($headers as $i => $h) {
            $sheet->setCellValue($cols[$i] . '3', $h);
        }
        $r_hdr = 'A3:AA3';
        $sheet->getStyle($r_hdr)->getFont()->setBold(true)->setSize(9)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle($r_hdr)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('9B72AA');
        $sheet->getStyle($r_hdr)->getAlignment()->setHorizontal('center')->setVertical('center');
        $sheet->getStyle($r_hdr)->getBorders()->getAllBorders()->setBorderStyle('thin')->getColor()->setRGB('9B72AA');
        $sheet->getRowDimension(3)->setRowHeight(26);

        // Datos — solo setCellValue, sin estilos por celda
        $row = 4;
        $n = 1;
        $data_start = $row;

        foreach ($jefes as $j) {
            $fecha = (!empty($j->fecha_de_nacimiento) && strtotime($j->fecha_de_nacimiento)) ? date('d/m/Y', strtotime($j->fecha_de_nacimiento)) : '-';
            $lider = isset($j->lider_de_calle) ? ($j->lider_de_calle == 1 ? 'Sí' : 'No') : '';

            $sheet->setCellValue('A' . $row, $n++);
            $sheet->setCellValue('B' . $row, $j->cedula ?? '');
            $sheet->setCellValue('C' . $row, mb_convert_case($j->nombre, MB_CASE_UPPER));
            $sheet->setCellValue('D' . $row, mb_convert_case($j->apellido, MB_CASE_UPPER));
            $sheet->setCellValue('E' . $row, $j->genero ?? '');
            $sheet->setCellValue('F' . $row, (int)$j->edad);
            $sheet->setCellValue('G' . $row, $fecha);
            $sheet->setCellValue('H' . $row, $j->telefono ?? '');
            $sheet->setCellValue('I' . $row, $j->correo ?? '');
            $sheet->setCellValue('J' . $row, $j->estado ?? '');
            $sheet->setCellValue('K' . $row, $j->municipio ?? '');
            $sheet->setCellValue('L' . $row, $j->parroquia ?? '');
            $sheet->setCellValue('M' . $row, $j->nombre_calle ?? '');
            $sheet->setCellValue('N' . $row, $j->codigo_carnet ?? '');
            $sheet->setCellValue('O' . $row, $j->serial_carnet ?? '');
            $sheet->setCellValue('P' . $row, $lider);
            $sheet->setCellValue('Q' . $row, $j->discapacidad ?? '');
            $sheet->setCellValue('R' . $row, $j->nivel_de_estudio ?? '');
            $sheet->setCellValue('S' . $row, $j->estudia ?? '');
            $sheet->setCellValue('T' . $row, $j->que_estudia ?? '');
            $sheet->setCellValue('U' . $row, $j->trabaja ?? '');
            $sheet->setCellValue('V' . $row, $j->ocupacion ?? '');
            $sheet->setCellValue('W' . $row, $j->sabe_leer ?? '');
            $sheet->setCellValue('X' . $row, $j->sabe_escribir ?? '');
            $sheet->setCellValue('Y' . $row, $j->parentesco ?? '');
            $sheet->setCellValue('Z' . $row, (int)$j->total_carga);
            $sheet->setCellValue('AA' . $row, ($j->tipo_persona ?? '') == 'Jefe' ? 'Jefe' : 'Carga');

            $row++;
        }
        $data_end = $row - 1;

        // Estilos por rango para TODOS los datos
        if (count($jefes) > 0) {
            $r_data = 'A' . $data_start . ':AA' . $data_end;
            $sheet->getStyle($r_data)->getFont()->setSize(9)->getColor()->setRGB('000000');
            $sheet->getStyle($r_data)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('FFFFFF');
            $sheet->getStyle($r_data)->getBorders()->getAllBorders()->setBorderStyle('thin')->getColor()->setRGB('D4BDE0');
            $sheet->getStyle($r_data)->getAlignment()->setVertical('center');

            // Centrar columnas por rango
            foreach (['A','B','E','F','G','P','S','U','W','X','Z','AA'] as $c) {
                $sheet->getStyle($c . $data_start . ':' . $c . $data_end)->getAlignment()->setHorizontal('center');
            }

            // Filas alternas
            for ($r = $data_start; $r <= $data_end; $r += 2) {
                $sheet->getStyle('A' . $r . ':AA' . $r)->getFill()->getStartColor()->setRGB('F9F6FC');
            }
            $sheet->getDefaultRowDimension()->setRowHeight(18);
        }

        // Fila total
        $total_jefes = 0;
        $total_cargas = 0;
        foreach ($jefes as $j) {
            if (($j->tipo_persona ?? '') == 'Jefe') {
                $total_jefes++;
            } else {
                $total_cargas++;
            }
        }

        $sheet->mergeCells('A' . $row . ':AA' . $row);
        $sheet->setCellValue('A' . $row, 'Total Jefes: ' . $total_jefes . '  |  Total Cargas Familiares: ' . $total_cargas . '  |  Total Registros: ' . count($jefes));

        $r_tot = 'A' . $row . ':AA' . $row;
        $sheet->getStyle($r_tot)->getFont()->setBold(true)->setSize(10)->getColor()->setRGB('7B5A8A');
        $sheet->getStyle($r_tot)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('F5EFF8');
        $sheet->getStyle($r_tot)->getBorders()->getAllBorders()->setBorderStyle('thin')->getColor()->setRGB('9B72AA');
        $sheet->getStyle($r_tot)->getBorders()->getTop()->setBorderStyle('medium')->getColor()->setRGB('9B72AA');
        $sheet->getStyle($r_tot)->getBorders()->getBottom()->setBorderStyle('double')->getColor()->setRGB('9B72AA');
        $sheet->getStyle($r_tot)->getAlignment()->setHorizontal('right')->setVertical('center');
        $sheet->getRowDimension($row)->setRowHeight(24);

        // Anchos de columna
        $widths = [5,12,15,15,10,6,12,12,22,14,18,18,14,12,12,6,10,12,8,14,8,14,8,8,12,8,10];
        foreach ($widths as $i => $w) {
            $sheet->getColumnDimension($cols[$i])->setWidth($w);
        }

        ExcelHelper::send_file($spreadsheet, "Listado_Jefes_" . date('Y-m-d') . ".xlsx");
    }
}
