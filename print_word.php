<?php
// generate_gfia_doc.php - generate full Gujarati order Word document dynamically
include "db.php"; // PDO connection

function formatDateDMY($date){
    if(!$date || $date == '0000-00-00') return '';
    return date("d-m-Y", strtotime($date));
}


if (!isset($_GET['id'])) {
    die("ID missing");
}
$id = (int)$_GET['id'];

// Fetch record from database
$stmt = $conn->prepare("SELECT * FROM valuation WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$data) die("Record not found");

// Path to your Word template
$templateFile = __DIR__ . '/GFIA_S_template.docx';
if (!file_exists($templateFile)) die("Template file not found");

// Open template with ZipArchive
$zip = new ZipArchive;
if ($zip->open($templateFile) !== TRUE) die("Cannot open template");

// Read document.xml (main content)
$docXml = $zip->getFromName("word/document.xml");

// Replacement map - keys must match placeholders in Word template
$map = [
    'અરજદાર_નામ'   => $data['applicant_name'] ?? '',
    'લેખ_પ્રકાર'    => $data['document_type'] ?? '',
    'ઇનંબર'        => $data['inward_no'] ?? '',
    'સરકચેરી'      => $data['sro_kacheri'] ?? '',
    'એશેપક'        => $data['aspk'] ?? '',
    'એશે_તારીખ'    => formatDateDMY($data['aspk_date'] ?? ''),
    'મિલકત_વર્ણન'   => $data['avej'] ?? '',
     'મિલકત_વર્ણન1' => $data['property_desc2'] ?? '',
    'જંત્રી_ભાવ'     => $data['jantri_rate'] ?? '',
    'બજાર_કિંમત'    => $data['market_value'] ?? '',
    'વાપાત્ર'        => $data['va_patra'] ?? '',
    'વાપરેલ_ડ્યુટી'  => $data['used_duty'] ?? '',
    'ખૂટતી_ડ્યુટી'   => $data['deficit_duty'] ?? '',
    'M_80_બાદ'       => $data['eighty_less'] ?? '',
    '૩૯૧ખ_દંડ'       => $data['penalty_39b'] ?? '',
    'કુલ_રકમ'        => $data['total_amount'] ?? '',
    'સરનામું'        => $data['address'] ?? ''
];

// Replace placeholders in document.xml
foreach ($map as $key => $val) {
    // Ensure special characters are properly encoded for XML
    $docXml = str_replace("«{$key}»", htmlspecialchars($val, ENT_XML1 | ENT_COMPAT, 'UTF-8'), $docXml);
}

// Prepare output Word file
$outFile = "GFIA_S_{$id}.docx";
$zipOut = new ZipArchive();
if ($zipOut->open($outFile, ZipArchive::CREATE)!==TRUE) die("Cannot create output docx");

// Copy all original files except document.xml
for ($i=0; $i<$zip->numFiles; $i++) {
    $name = $zip->getNameIndex($i);
    if ($name != "word/document.xml") {
        $zipOut->addFromString($name, $zip->getFromIndex($i));
    }
}

// Add modified document.xml
$zipOut->addFromString("word/document.xml", $docXml);
$zipOut->close();
$zip->close();

// Send file to browser for download
header("Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document");
header("Content-Disposition: attachment; filename=\"$outFile\"");
header("Content-Length: " . filesize($outFile));
readfile($outFile);

// Delete temporary file after download
@unlink($outFile);
exit;
?>
