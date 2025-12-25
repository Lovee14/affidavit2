<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: index.php");
    exit();
}

include "db.php";

// Fetch records
$stmt = $conn->query("SELECT * FROM valuation ORDER BY id ASC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Excel headers
header("Content-Type: text/csv; charset=UTF-8");
header("Content-Disposition: attachment; filename=SDVO_Records.csv");

// UTF-8 BOM (Gujarati support in Excel)
echo "\xEF\xBB\xBF";

$output = fopen("php://output", "w");

// Header row (Sr.No instead of ID)
fputcsv($output, [
    'Sr.No',
    'સ.ર.કચેરી',
    'ઇ.નંબર',
    'ઇ.તારીખ',
    'એ./શે./પ./ક.',
    'એ./શે. તારીખ',
    'મિલકત વર્ણન',
    'બાંધકામ ક્ષેત્રફળ',
    'જમીન ક્ષેત્રફળ',
    'જંત્રી ભાવ',
    'બજાર કિંમત',
    'વા.પાત્ર',
    'વપરાયેલ ડ્યુટી',
    'ખૂટતી ડ્યુટી',
    '80% બાદ',
    '૩૯-૧(ખ) દંડ',
    'કુલ રકમ',
    'લેખ પ્રકાર',
    'અરજદાર નામ',
    'સરનામું',
    'એન્ટ્રી તારીખ'
]);

// Data rows
$sr = 1;
foreach ($rows as $row) {
    fputcsv($output, [
        $sr++,                         // Sr.No
        $row['sro_kacheri'],
        $row['inward_no'],
        $row['inward_date'],
        $row['aspk'],
        $row['aspk_date'],
        $row['avej'],
        $row['building_area'],
        $row['land_area'],
        $row['jantri_rate'],
        $row['market_value'],
        $row['va_patra'],
        $row['used_duty'],
        $row['deficit_duty'],
        $row['eighty_less'],
        $row['penalty_39b'],
        $row['total_amount'],
        $row['document_type'],
        $row['applicant_name'],
        $row['address'],
        $row['entry_date']
    ]);
}

fclose($output);
exit;
