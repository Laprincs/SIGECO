<?php
include("secure_area.php");
class ReporteJornadaController extends secure_area {
    function __construct() {
        parent::__construct();
        $this->load->model("Jornada");
        $this->load->model("Configuracion");
        $this->load->library("ExcelHelper");
    }

    function index() {
        if (!$this->session->userdata('search_data_jornada')) {
            $params = [
                "fecha_in" => "",
                "fecha_out" => "",
                "nombre" => "",
                "cedula" => ""
            ];
            $this->session->set_userdata('search_data_jornada', $params);
        }

        $params = $this->session->userdata('search_data_jornada');
        $data = $params;
        $data["lista"] = $this->Jornada->get_lista_jornadas($params);

        $this->load->view("jornada/lista", $data);
    }

    function search() {
        $params = $this->session->userdata('search_data_jornada');
        $params["fecha_in"] = $_POST["fecha_in"];
        $params["fecha_out"] = $_POST["fecha_out"];
        $params["nombre"] = $_POST["nombre"];
        $params["cedula"] = $_POST["cedula"];

        $this->session->set_userdata('search_data_jornada', $params);
        redirect('reportejornada');
    }

    function limpiar_search() {
        $this->session->unset_userdata('search_data_jornada');
        redirect('reportejornada');
    }

    function compras() {
        if (!$this->session->userdata('search_compras')) {
            $params = [
                "jornada_id" => "",
                "jefe" => "",
                "fecha_in" => "",
                "fecha_out" => "",
                "metodo_pago" => ""
            ];
            $this->session->set_userdata('search_compras', $params);
        }

        $params = $this->session->userdata('search_compras');
        $data = $params;
        $data["jornadas"] = $this->Jornada->get_all_jornadas();
        $data["metodos_pago"] = $this->Configuracion->get_metodos_pago();
        $data["reporte"] = $this->Jornada->get_reporte_unificado($params);

        $this->load->view("report/form/reporte_compras", $data);
    }

    function filtrar() {
        $params = $this->session->userdata('search_compras');
        $params["jornada_id"] = trim($_POST["jornada_id"] ?? "");
        $params["jefe"] = trim($_POST["jefe"] ?? "");
        $params["fecha_in"] = trim($_POST["fecha_in"] ?? "");
        $params["fecha_out"] = trim($_POST["fecha_out"] ?? "");
        $params["metodo_pago"] = trim($_POST["metodo_pago"] ?? "");
        $this->session->set_userdata('search_compras', $params);
        redirect('reportejornada/compras');
    }

    function limpiar() {
        $this->session->unset_userdata('search_compras');
        redirect('reportejornada/compras');
    }

    function pdf() {
        set_time_limit(300);
        $this->load->library("ReportePdf");
        $params = $this->session->userdata('search_compras');
        $reporte = $this->Jornada->get_reporte_unificado($params);

        $jornadas = [];
        foreach ($reporte as $r) {
            $jid = $r->jornada_id;
            if (!isset($jornadas[$jid])) {
                $jornadas[$jid] = [
                    'numero' => $r->numero_jornada,
                    'fecha_apertura' => $r->fecha_apertura,
                    'fecha_cierre' => $r->fecha_cierre,
                    'estado' => $r->estado,
                    'registros' => [],
                    'total_registros' => 0,
                    'total_cilindros' => 0,
                    'monto_total' => 0,
                ];
            }
            $jornadas[$jid]['registros'][] = $r;
            $jornadas[$jid]['total_registros']++;
            $jornadas[$jid]['total_cilindros'] += (int)$r->cantidad_compra;
            $jornadas[$jid]['monto_total'] += (float)$r->precio;
        }

        $data['jornadas'] = $jornadas;

        $this->reportepdf->set_parameters("P", "A4");
        $this->reportepdf->view("report/pdf/reporte_compras_pdf", $data);
        $this->reportepdf->generatePDF("Reporte_Compras.pdf", "D");
    }

    function excel() {
        require_once APPPATH . 'vendor/autoload.php';

        $params = $this->session->userdata('search_compras');
        $reporte = $this->Jornada->get_reporte_unificado($params);

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $cols = ['A','B','C','D','E','F','G','H','I'];

        $sheet->mergeCells('A1:I1');
        $sheet->setCellValue('A1', 'Listado de Jornada de Cilindros de Gas — Consejo Comunal Guaiqueries II');
        $title_r = 'A1:I1';
        $sheet->getStyle($title_r)->getFont()->setBold(true)->setSize(14)->getColor()->setRGB('4A2E75');
        $sheet->getStyle($title_r)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('F2EBF9');
        $sheet->getStyle($title_r)->getAlignment()->setHorizontal('center')->setVertical('center');
        $sheet->getStyle($title_r)->getBorders()->getTop()->setBorderStyle('medium')->getColor()->setRGB('7C5CA5');
        $sheet->getStyle($title_r)->getBorders()->getBottom()->setBorderStyle('medium')->getColor()->setRGB('7C5CA5');
        $sheet->getRowDimension(1)->setRowHeight(26);

        $sheet->mergeCells('A2:I2');
        $sheet->setCellValue('A2', 'Generado: ' . date('d/m/Y H:i'));
        $sub_r = 'A2:I2';
        $sheet->getStyle($sub_r)->getFont()->setSize(10)->getColor()->setRGB('6B4C9A');
        $sheet->getStyle($sub_r)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('F2EBF9');
        $sheet->getStyle($sub_r)->getAlignment()->setHorizontal('center')->setVertical('center');
        $sheet->getRowDimension(2)->setRowHeight(19);

        $headers = ['N° Jornada', 'Jefe de Familia', 'Cédula', 'Calle', 'Cilindros', 'Unidades', 'Método Pago', 'Referencia', 'Total (Bs.)'];
        foreach ($headers as $i => $h) {
            $sheet->setCellValue($cols[$i] . '3', $h);
        }
        $hdr_r = 'A3:I3';
        $sheet->getStyle($hdr_r)->getFont()->setBold(true)->setSize(11)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle($hdr_r)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('7C5CA5');
        $sheet->getStyle($hdr_r)->getAlignment()->setHorizontal('center')->setVertical('center');
        $sheet->getStyle($hdr_r)->getBorders()->getAllBorders()->setBorderStyle('thin')->getColor()->setRGB('7C5CA5');
        $sheet->getRowDimension(3)->setRowHeight(26);

        $row = 4;
        $granTotal = 0;
        $totalUnidades = 0;
        $data_start = $row;

        foreach ($reporte as $r) {
            $det = json_decode($r->detalle_json, true);
            $cilindros = '';
            if ($det) {
                $parts = [];
                foreach ($det as $item) {
                    $parts[] = $item['cantidad'] . ' ' . $item['tamano'];
                }
                $cilindros = implode(', ', $parts);
            }

            $sheet->setCellValue('A' . $row, '#' . $r->numero_jornada);
            $sheet->setCellValue('B' . $row, $r->nombre . ' ' . $r->apellido);
            $sheet->setCellValue('C' . $row, $r->cedula);
            $sheet->setCellValue('D' . $row, $r->nombre_calle ?? '');
            $sheet->setCellValue('E' . $row, $cilindros);
            $sheet->setCellValue('F' . $row, (int)$r->cantidad_compra);
            $sheet->setCellValue('G' . $row, $r->metodo_pago ?? '-');
            $sheet->setCellValue('H' . $row, $r->referencia ?? '');
            $sheet->setCellValue('I' . $row, (float)$r->precio);

            $granTotal += $r->precio;
            $totalUnidades += (int)$r->cantidad_compra;
            $row++;
        }
        $data_end = $row - 1;

        if (count($reporte) > 0) {
            $data_r = 'A' . $data_start . ':I' . $data_end;
            $sheet->getStyle($data_r)->getFont()->setSize(11)->getColor()->setRGB('000000');
            $sheet->getStyle($data_r)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('FFFFFF');
            $sheet->getStyle($data_r)->getBorders()->getAllBorders()->setBorderStyle('thin')->getColor()->setRGB('D6E4F0');
            $sheet->getStyle($data_r)->getAlignment()->setVertical('center');

            $sheet->getStyle('A' . $data_start . ':A' . $data_end)->getAlignment()->setHorizontal('center');
            $sheet->getStyle('C' . $data_start . ':C' . $data_end)->getAlignment()->setHorizontal('center');
            $sheet->getStyle('F' . $data_start . ':F' . $data_end)->getAlignment()->setHorizontal('center');
            $sheet->getStyle('G' . $data_start . ':G' . $data_end)->getAlignment()->setHorizontal('center');
            $sheet->getStyle('H' . $data_start . ':H' . $data_end)->getAlignment()->setHorizontal('center');
            $sheet->getStyle('I' . $data_start . ':I' . $data_end)->getAlignment()->setHorizontal('right');

            for ($r = $data_start; $r <= $data_end; $r += 2) {
                $sheet->getStyle('A' . $r . ':I' . $r)->getFill()->getStartColor()->setRGB('F9F6FC');
            }
            $sheet->getDefaultRowDimension()->setRowHeight(20);
        }

        $sheet->mergeCells('A' . $row . ':E' . $row);
        $sheet->setCellValue('A' . $row, 'TOTALES (' . count($reporte) . ' registros)');
        $sheet->setCellValue('F' . $row, $totalUnidades);
        $sheet->setCellValue('I' . $row, $granTotal);

        $tot_r = 'A' . $row . ':I' . $row;
        $sheet->getStyle($tot_r)->getFont()->setBold(true)->setSize(11)->getColor()->setRGB('7B5A8A');
        $sheet->getStyle($tot_r)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('E8DEF5');
        $sheet->getStyle($tot_r)->getBorders()->getTop()->setBorderStyle('medium')->getColor()->setRGB('7C5CA5');
        $sheet->getStyle($tot_r)->getBorders()->getBottom()->setBorderStyle('double')->getColor()->setRGB('7C5CA5');
        $sheet->getStyle($tot_r)->getAlignment()->setVertical('center');
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal('right');
        $sheet->getStyle('F' . $row)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('I' . $row)->getAlignment()->setHorizontal('right');
        $sheet->getRowDimension($row)->setRowHeight(24);

        $sheet->getColumnDimension('A')->setWidth(12);
        $sheet->getColumnDimension('B')->setWidth(28);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(20);
        $sheet->getColumnDimension('E')->setWidth(28);
        $sheet->getColumnDimension('F')->setWidth(10);
        $sheet->getColumnDimension('G')->setWidth(15);
        $sheet->getColumnDimension('H')->setWidth(15);
        $sheet->getColumnDimension('I')->setWidth(16);

        ExcelHelper::send_file($spreadsheet, "Listado_Jornada_Cilindros_" . date('Y-m-d') . ".xlsx");
    }
}
