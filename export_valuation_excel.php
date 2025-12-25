<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if(!isset($_SESSION['loggedin'])){
    die("Unauthorized");
}

include "db.php";

/* ===============================
   MANUAL PHPSPREADSHEET LOAD
   =============================== */
$base = __DIR__ . '/PhpSpreadsheet/src/PhpOffice/PhpSpreadsheet/';

require_once $base . 'Spreadsheet.php';
require_once $base . 'Worksheet/Worksheet.php';

require_once $base . 'Writer/IWriter.php';
require_once $base . 'Writer/BaseWriter.php';
require_once $base . 'Writer/Xlsx.php';

require_once $base . 'Style/Style.php';
require_once $base . 'Style/Alignment.php';
require_once $base . 'Style/Border.php';

require_once $base . 'Cell/Coordinate.php';

/* ===============================
   USE NAMESPACES
   =============================== */
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

/* ===============================
   GET INWARD NO
   =============================== */
$inward_no = $_GET['inward_no'] ?? '';

if ($inward_no == '') {
    die("Inward number required");
}

/* ===============================
   FETCH DATA
   =============================== */
$stmt = $conn->prepare("SELECT * FROM valuation WHERE inward_no = ?");
$stmt->execute([$inward_no]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$rows) {
    die("No records found");
}

/* ===============================
   CREATE EXCEL
   =============================== */
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Valuation Report');

/* ===============================
   STYLES
   =============================== */
$headerStyle = [
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical'   => Alignment::VERTICAL_CENTER
    ],
    'font' => [
        'bold' => true
    ],
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN
        ]
    ]
];

$dataStyle = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN
        ]
    ]
];

/* ===============================
   TITLE
   =============================== */
$sheet->mergeCells('A1:U1');
$sheet->setCellValue('A1', 'વેલ્યુએશન રિપોર્ટ');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
$sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

/* ===============================
   HEADERS
   =============================== */
$headers = [
    'Sr',
    'SRO કચેરી',
    'ઇનવર્ડ નં',
    'ઇનવર્ડ તારીખ',
    'ASPK',
    'ASPK તારીખ',
    'મિલકત વર્ણન',
    'બાંધકામ ક્ષેત્રફળ',
    'જમીન ક્ષેત્રફળ',
    'જંત્રી ભાવ',
    'બજાર કિંમત',
    'વા.પાત્ર',
    'વપરાયેલ ડ્યુટી',
    'ખૂટતી ડ્યુટી',
    '80% બાદ',
    '39-1(ખ) દંડ',
    'કુલ રકમ',
    'લેખ પ્રકાર',
    'મિલકત વર્ણન 2',
    'અરજદાર નામ',
    'સરનામું'
];

$rowNum = 3;
$col = 'A';

foreach ($headers as $head) {
    $sheet->setCellValue($col.$rowNum, $head);
    $col++;
}

$sheet->getStyle("A$rowNum:U$rowNum")->applyFromArray($headerStyle);

/* ===============================
   DATA ROWS
   =============================== */
$rowNum++;
$sr = 1;

foreach ($rows as $r) {

    /* CALCULATIONS (if needed) */
    $deficit = $r['market_value'] - $r['used_duty'];
    $eighty = round($deficit * 0.80);
    $total  = $eighty + $r['penalty_39b'];

    $sheet->fromArray([
        $sr++,
        $r['sro_kacheri'],
        $r['inward_no'],
        date('d-m-Y', strtotime($r['inward_date'])),
        $r['aspk'],
        date('d-m-Y', strtotime($r['aspk_date'])),
        $r['avej'],
        $r['building_area'],
        $r['land_area'],
        $r['jantri_rate'],
        $r['market_value'],
        $r['va_patra'],
        $r['used_duty'],
        $deficit,
        $eighty,
        $r['penalty_39b'],
        $total,
        $r['document_type'],
        $r['property_desc2'],
        $r['applicant_name'],
        $r['address']
    ], null, 'A'.$rowNum);

    $sheet->getStyle("A$rowNum:U$rowNum")->applyFromArray($dataStyle);
    $rowNum++;
}

/* AUTO WIDTH */
foreach (range('A','U') as $c) {
    $sheet->getColumnDimension($c)->setAutoSize(true);
}

/* ===============================
   DOWNLOAD
   =============================== */
$filename = "valuation_report_inward_".$inward_no.".xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
