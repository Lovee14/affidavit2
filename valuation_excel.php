<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

/* ================= INPUT ================= */
if (empty($_GET['inward_no'])) {
    die('Inward No missing');
}
$inward_no = $_GET['inward_no'];

/* ================= FETCH DATA ================= */
$stmt = $conn->prepare("SELECT * FROM valuation WHERE inward_no=? LIMIT 1");
$stmt->execute([$inward_no]);
$d = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$d) die("Record not found");

/* ================= SAFE VALUE ================= */
function val($k, $arr){
    return (isset($arr[$k]) && is_numeric($arr[$k])) ? (float)$arr[$k] : 0;
}

/* DATE FORMAT FUNCTION */
function formatDateDMY($date){
    if(!$date || $date == '0000-00-00') return '';
    return date("d-m-Y", strtotime($date));
}

/* ================= JANTRI RATE CALCULATOR ================= */
/**
 * Function to calculate Jantri Rate based on property type, area, and date
 * 
 * @param string $property_type - Property type from dropdown
 * @param float $area - Building/plot area
 * @param string $date - Date in format 'Y-m-d'
 * @return int - Calculated jantri rate
 */
function calculateJantriRate($property_type, $area, $date) {
    
    // Step 1: Determine Category based on property type
    $category = '';
    $residential = ['મકાન', 'ફ્લેટ'];
    $commercial = ['દુકાન', 'ઓફીસ'];
    $industrial = ['ખુલ્લા પ્લોટ', 'શેડ'];
    
    if (in_array($property_type, $residential)) {
        $category = 'residential';
    } elseif (in_array($property_type, $commercial)) {
        $category = 'commercial';
    } elseif (in_array($property_type, $industrial)) {
        $category = 'industrial';
    } else {
        return 0; // Unknown property type
    }
    
    // Step 2: Rate Table - [from_date, to_date, ranges with rates]
    $rateTable = [
        'residential' => [
            ['from' => '1960-04-01', 'to' => '1995-03-31', 'ranges' => [
                ['min' => 0, 'max' => 75, 'rate' => 1650],
                ['min' => 75, 'max' => 125, 'rate' => 1970],
                ['min' => 125, 'max' => 999999, 'rate' => 2930]
            ]],
            ['from' => '1995-04-01', 'to' => '1996-03-31', 'ranges' => [
                ['min' => 0, 'max' => 75, 'rate' => 1947],
                ['min' => 75, 'max' => 125, 'rate' => 2325],
                ['min' => 125, 'max' => 999999, 'rate' => 3457]
            ]],
            ['from' => '1996-04-01', 'to' => '1997-03-31', 'ranges' => [
                ['min' => 0, 'max' => 75, 'rate' => 2278],
                ['min' => 75, 'max' => 125, 'rate' => 2720],
                ['min' => 125, 'max' => 999999, 'rate' => 4245]
            ]],
            ['from' => '1997-04-01', 'to' => '1998-03-31', 'ranges' => [
                ['min' => 0, 'max' => 75, 'rate' => 2278],
                ['min' => 75, 'max' => 125, 'rate' => 2720],
                ['min' => 125, 'max' => 999999, 'rate' => 4245]
            ]],
            ['from' => '1998-04-01', 'to' => '1999-03-31', 'ranges' => [
                ['min' => 0, 'max' => 75, 'rate' => 2483],
                ['min' => 75, 'max' => 125, 'rate' => 2965],
                ['min' => 125, 'max' => 999999, 'rate' => 4460]
            ]],
            ['from' => '1999-04-01', 'to' => '2000-03-31', 'ranges' => [
                ['min' => 0, 'max' => 75, 'rate' => 2780],
                ['min' => 75, 'max' => 125, 'rate' => 3320],
                ['min' => 125, 'max' => 999999, 'rate' => 4938]
            ]],
            ['from' => '2000-04-01', 'to' => '2008-03-31', 'ranges' => [
                ['min' => 0, 'max' => 75, 'rate' => 3115],
                ['min' => 75, 'max' => 125, 'rate' => 3710],
                ['min' => 125, 'max' => 999999, 'rate' => 5531]
            ]]
        ],
        'commercial' => [
            ['from' => '1960-04-01', 'to' => '1995-03-31', 'ranges' => [
                ['min' => 0, 'max' => 10, 'rate' => 1040],
                ['min' => 10, 'max' => 999999, 'rate' => 2210]
            ]],
            ['from' => '1995-04-01', 'to' => '1996-03-31', 'ranges' => [
                ['min' => 0, 'max' => 10, 'rate' => 1227],
                ['min' => 10, 'max' => 999999, 'rate' => 2608]
            ]],
            ['from' => '1996-04-01', 'to' => '1997-03-31', 'ranges' => [
                ['min' => 0, 'max' => 10, 'rate' => 1435],
                ['min' => 10, 'max' => 999999, 'rate' => 3051]
            ]],
            ['from' => '1997-04-01', 'to' => '1998-03-31', 'ranges' => [
                ['min' => 0, 'max' => 10, 'rate' => 1435],
                ['min' => 10, 'max' => 999999, 'rate' => 3051]
            ]],
            ['from' => '1998-04-01', 'to' => '1999-03-31', 'ranges' => [
                ['min' => 0, 'max' => 10, 'rate' => 1515],
                ['min' => 10, 'max' => 999999, 'rate' => 3326]
            ]],
            ['from' => '1999-04-01', 'to' => '2000-03-31', 'ranges' => [
                ['min' => 0, 'max' => 10, 'rate' => 1753],
                ['min' => 10, 'max' => 999999, 'rate' => 3725]
            ]],
            ['from' => '2000-04-01', 'to' => '2008-03-31', 'ranges' => [
                ['min' => 0, 'max' => 10, 'rate' => 1963],
                ['min' => 10, 'max' => 999999, 'rate' => 4172]
            ]]
        ],
        'industrial' => [
            ['from' => '1960-04-01', 'to' => '1995-03-31', 'ranges' => [
                ['min' => 0, 'max' => 100, 'rate' => 1350],
                ['min' => 100, 'max' => 200, 'rate' => 1520],
                ['min' => 200, 'max' => 999999, 'rate' => 2860]
            ]],
            ['from' => '1995-04-01', 'to' => '1996-03-31', 'ranges' => [
                ['min' => 0, 'max' => 100, 'rate' => 1593],
                ['min' => 100, 'max' => 200, 'rate' => 1794],
                ['min' => 200, 'max' => 999999, 'rate' => 3375]
            ]],
            ['from' => '1996-04-01', 'to' => '1997-03-31', 'ranges' => [
                ['min' => 0, 'max' => 100, 'rate' => 1864],
                ['min' => 100, 'max' => 200, 'rate' => 2098],
                ['min' => 200, 'max' => 999999, 'rate' => 3948]
            ]],
            ['from' => '1997-04-01', 'to' => '1998-03-31', 'ranges' => [
                ['min' => 0, 'max' => 100, 'rate' => 1864],
                ['min' => 100, 'max' => 200, 'rate' => 2098],
                ['min' => 200, 'max' => 999999, 'rate' => 3948]
            ]],
            ['from' => '1998-04-01', 'to' => '1999-03-31', 'ranges' => [
                ['min' => 0, 'max' => 100, 'rate' => 2232],
                ['min' => 100, 'max' => 200, 'rate' => 2287],
                ['min' => 200, 'max' => 999999, 'rate' => 4304]
            ]],
            ['from' => '1999-04-01', 'to' => '2000-03-31', 'ranges' => [
                ['min' => 0, 'max' => 100, 'rate' => 2275],
                ['min' => 100, 'max' => 200, 'rate' => 2562],
                ['min' => 200, 'max' => 999999, 'rate' => 4820]
            ]],
            ['from' => '2000-04-01', 'to' => '2008-03-31', 'ranges' => [
                ['min' => 0, 'max' => 100, 'rate' => 2548],
                ['min' => 100, 'max' => 200, 'rate' => 2872],
                ['min' => 200, 'max' => 999999, 'rate' => 5399]
            ]]
        ]
    ];
    
    // Step 3: Find matching date period
    $matchedPeriod = null;
    foreach ($rateTable[$category] as $period) {
        if ($date >= $period['from'] && $date <= $period['to']) {
            $matchedPeriod = $period;
            break;
        }
    }
    
    if (!$matchedPeriod) {
        return 0; // Date out of range
    }
    
    // Step 4: Find matching area range
    foreach ($matchedPeriod['ranges'] as $range) {
        if ($area > $range['min'] && $area <= $range['max']) {
            return $range['rate'];
        }
    }
    
    return 0; // No matching range found
}


/* ================= STAMP DUTY RATE CALCULATOR ================= */
function getStampDutyRate($property_type, $date) {
    // Step 1: Determine Category
    $category = '';
    $open_plot = ['ખુલ્લા પ્લોટ', 'શેડ'];
    $construction = ['મકાન', 'ફ્લેટ'];
    $development = ['દુકાન', 'ઓફીસ'];
    
    if (in_array($property_type, $open_plot)) {
        $category = 'open_plot';
    } elseif (in_array($property_type, $construction)) {
        $category = 'construction';
    } elseif (in_array($property_type, $development)) {
        $category = 'development';
    } else {
        return 8.4; // Default rate if property type not recognized
    }
    
    // Step 2: Rate Table based on date ranges
    $rateTable = [
        'open_plot' => [
            ['from' => '1960-04-01', 'to' => '1992-08-04', 'rate' => 5],
            ['from' => '1992-08-05', 'to' => '2000-01-04', 'rate' => 7.5],
            ['from' => '2000-01-05', 'to' => '2003-04-01', 'rate' => 10],
            ['from' => '2003-04-02', 'to' => '2004-11-06', 'rate' => 11.2],
            ['from' => '2004-11-07', 'to' => '2006-04-01', 'rate' => 8.4],
            ['from' => '2006-04-02', 'to' => '2007-04-01', 'rate' => 5.95],
            ['from' => '2007-04-02', 'to' => '2025-12-31', 'rate' => 4.9]
        ],
        'construction' => [
            ['from' => '1960-04-01', 'to' => '1992-08-04', 'rate' => 5],
            ['from' => '1992-08-05', 'to' => '2000-01-04', 'rate' => 7.5],
            ['from' => '2000-01-05', 'to' => '2003-04-01', 'rate' => 10],
            ['from' => '2003-04-02', 'to' => '2004-11-06', 'rate' => 11.2],
            ['from' => '2004-11-07', 'to' => '2006-04-01', 'rate' => 8.4],
            ['from' => '2006-04-02', 'to' => '2007-04-01', 'rate' => 5.95],
            ['from' => '2007-04-02', 'to' => '2025-12-31', 'rate' => 4.9]
        ],
        'development' => [
            ['from' => '1960-04-01', 'to' => '1992-08-04', 'rate' => 5],
            ['from' => '1992-08-05', 'to' => '2000-01-04', 'rate' => 12.8],
            ['from' => '2000-01-05', 'to' => '2003-04-01', 'rate' => 17.28],
            ['from' => '2003-04-02', 'to' => '2004-11-06', 'rate' => 11.2],
            ['from' => '2004-11-07', 'to' => '2006-04-01', 'rate' => 8.4],
            ['from' => '2006-04-02', 'to' => '2007-04-01', 'rate' => 5.95],
            ['from' => '2007-04-02', 'to' => '2025-12-31', 'rate' => 4.9]
        ]
    ];
    
    // Step 3: Find matching date period
    foreach ($rateTable[$category] as $period) {
        if ($date >= $period['from'] && $date <= $period['to']) {
            return $period['rate'];
        }
    }
    
    return 8.4; // Default rate if date out of range
}
/* ================= CALCULATIONS ================= */
$building_area  = val('building_area', $d);
$land_area      = val('land_area', $d);

// AUTO-CALCULATE JANTRI RATE based on property type, building area, and aspk_date
$jantri_rate = calculateJantriRate($d['property_type'], $building_area, $d['aspk_date']);
$jantri_rate1    = val('jantri_rate', $d);
$market_value1    = val('market_value', $d);

$used_duty      = val('used_duty', $d);
$avej           = val('avej_value', $d);

$va_patra       = val('va_patra', $d);

$building_value = $building_area * $jantri_rate;
/* 35% construction cost */
$const_cost = round($building_value * 0.35, 2);
$total_building = $building_value + $const_cost;
$land_value     = $land_area * $jantri_rate1;
$market_value   = $total_building + $land_value;

//$higher_value   = max($market_value, $market_value1);
$higher_value = ceil(max($market_value, $market_value1) / 100) * 100;

//$stamp_duty     = round($higher_value * 0.084);
$stamp_duty_rate = getStampDutyRate($d['property_type'], $d['aspk_date']);
$stamp_duty = round($higher_value * ($stamp_duty_rate/100));
$deficit_duty   = max(0, $stamp_duty - $used_duty);
$penalty        = round($deficit_duty * 0.20);
$total_payable  = $deficit_duty + $penalty;

/* ================= CREATE EXCEL ================= */
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Valuation');

/* COLUMN WIDTH */
$sheet->getColumnDimension('A')->setWidth(5);
$sheet->getColumnDimension('B')->setWidth(55);
$sheet->getColumnDimension('C')->setWidth(18);
$sheet->getColumnDimension('D')->setWidth(18);
$sheet->getColumnDimension('E')->setWidth(15);

/* TITLE */
$sheet->mergeCells('A1:E1');
$sheet->setCellValue('A1','સ્થાવર મિલકતના મૂલ્યાંકન માટેનુ ગણત્રી પત્રક');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
$sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

/* ================= DATA ================= */
$rows = [
 ['1','ઇનવર્ડ નંબર',$d['inward_no'],$d['aspk'],$d['sro_kacheri']],
 ['','',formatDateDMY($d['inward_date']) ,formatDateDMY($d['aspk_date']), ''],
 ['2','મિલકત વિગત',$d['avej'],'',''],
 ['','મિલકત વર્ણન',$d['property_type'],'',''],

 ['3','ઉપરદળનો પ્લીન્થ એરીયા (અ)','',$building_area,''],
 ['4','ઉપરદળ બાંધકામનો અંદાજીત દર (બ)','',$jantri_rate,''],
 ['5','ઉપરદળ બાંધકામ અંગેનો અંદાજીત કિંમત (ક)','',$building_value,''],
 ['6','ઉપરદળ બાંધકામ અંગે અંદાજીત ખર્ચ (ડ)','',$const_cost,''],
 ['7','ઉપરદળ બાંધકામનો કુલ અંદાજીત કિંમત (ઇ)','',$total_building,''],
 ['8','ઉપરદળ ઉપયોગી આયુષ્ય વર્ષ','',0,''],
 ['9','ઉપરદળનું વર્ષ','',70,''],
 ['','ઉપરદળના આજ સુધી પસાર કરેલ વર્ષ','',0,''],
 ['10','ઘસારો','',0,''],
 ['11','નક્કી કરવા પાત્ર બાંધકામની કિંમત','',$total_building,''],

 ['12','ક્ષેત્રફળ','',$land_area,''],
 ['','જંત્રી ભાવ','',$jantri_rate1,''],
 ['','જમીનની કિંમત','',$land_value,''],
 ['','જમીન + બાંધકામની કિંમત','',$market_value,''],

 ['13','અવેજ (લેખમાં જણાવ્યા મુજબ)','',$market_value1,''],
 ['','અવેજ અથવા બજારકિંમત જે વધુ હોય તે','',$higher_value,''],
 ['','વાપરવા પાત્ર સ્ટેમ્પ ડ્યુટી','',$stamp_duty,''],
 ['','દસ્તાવેજમાં વાપરેલ સ્ટેમ્પ ડ્યુટી','',$used_duty,''],
 ['','ખૂટતી સ્ટેમ્પ ડ્યુટી','',$deficit_duty,''],
 ['','As Per Revenue Department Notification','', '', ''],
 ['','Dt.30/06/2025 20%','',$penalty,''],
 ['','દંડ','',$penalty * 4,''],
 ['','કુલ','',($penalty * 4 )+$penalty,''],

 ['તા.',date('d-m-Y'),'','',''],
 ['(૧.v)','જમીનની કિંમત (જંત્રી સને-1999 મુજબ)','',$jantri_rate,''],
 ['','ટકા ઘટાડો / વધારો','',0,''],
 ['','ઘટાડા / વધારા બાદની કિંમત','',$jantri_rate,''],
];

/* WRITE */
$rowNo = 2;
foreach ($rows as $r) {
    $sheet->fromArray($r, null, "A{$rowNo}");
    $rowNo++;
}

/* ================= FULL BORDERS ================= */
$sheet->getStyle("A2:E".($rowNo-1))
    ->getBorders()->getAllBorders()
    ->setBorderStyle(Border::BORDER_THIN);

/* ALIGN */
$sheet->getStyle("A2:A".($rowNo-1))->getAlignment()
    ->setHorizontal(Alignment::HORIZONTAL_CENTER);
$sheet->getStyle("C2:E".($rowNo-1))->getAlignment()
    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

/* FOOTER */
$sheet->setCellValue("D".($rowNo+1),"નાયબ કલેક્ટર");
$sheet->setCellValue("B".($rowNo+2),"સ્ટે. નિરીક્ષક / કચેરી અધિક્ષક");
$sheet->setCellValue("D".($rowNo+2),"સ્ટેમ્પ ડ્યુટી મૂલ્યાંકન તંત્ર વિ-1");
$sheet->setCellValue("D".($rowNo+3),"અમદાવાદ");

/* ================= DOWNLOAD ================= */
$file = "Valuation_Report_{$inward_no}.xlsx";
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$file\"");
header('Cache-Control: max-age=0');

IOFactory::createWriter($spreadsheet, 'Xlsx')->save('php://output');
exit;
?>