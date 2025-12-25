<?php
include "db.php"; // PDO connection
require_once __DIR__ . '/vendor/autoload.php';

use PhpOffice\PhpWord\TemplateProcessor;
use PhpOffice\PhpWord\Settings;
use PhpOffice\PhpWord\IOFactory;

if (!isset($_GET['id'])) die("ID missing");
$id = (int)$_GET['id'];

// Fetch record
$stmt = $conn->prepare("SELECT * FROM valuation WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$data) die("Record not found");

// Path to Word template
$templateFile = __DIR__ . '/GFIA_S_template.docx';
if (!file_exists($templateFile)) die("Template not found");

// Load Word template
$template = new TemplateProcessor($templateFile);

// Replace placeholders
$map = [
    'અરજદાર_નામ'   => $data['applicant_name'] ?? '',
    'લેખ_પ્રકાર'    => $data['document_type'] ?? '',
    'ઇનંબર'        => $data['inward_no'] ?? '',
    'સરકચેરી'      => $data['sro_kacheri'] ?? '',
    'એશેપક'        => $data['aspk'] ?? '',
    'એશે_તારીખ'    => $data['aspk_date'] ?? '',
    'મિલકત_વર્ણન'   => $data['avej'] ?? '',
    'જંત્રી_ભાવ'     => $data['jantri_rate'] ?? '',
    'બજાર_કિંમત'    => $data['market_value'] ?? '',
    'વાપાત્ર'        => $data['va_patra'] ?? '',
    'વાપરેલ_ડ્યુટી'  => $data['used_duty'] ?? '',
    'ખૂટતી_ડ્યુટી'   => $data['deficit_duty'] ?? '',
    'M_80_બાદ'       => $data['eighty_less'] ?? '',
    '૩૯૧ખ_દંડ'       => $data['penalty_39b'] ?? '',
    'કુલ_રકમ'        => $data['total_amount'] ?? '',
    'સરનામું'        => $data['address'] ?? '',
    'તા'             => $data['entry_date'] ?? ''
];

foreach($map as $key => $val){
    $template->setValue($key, $val);
}

// Save temporary Word file
$tmpWord = __DIR__ . "/tmp_GFIA_{$id}.docx";
$template->saveAs($tmpWord);

// Load Word file
$phpWord = IOFactory::load($tmpWord);

// ================= Set PDF renderer =================
// You must define DomPDF as PDF renderer
Settings::setPdfRendererName(Settings::PDF_RENDERER_DOMPDF);
Settings::setPdfRendererPath(__DIR__ . '/vendor/dompdf/dompdf'); // path to dompdf

$pdfFile = "GFIA_S_{$id}.pdf";

// Save as PDF
$writer = IOFactory::createWriter($phpWord, 'PDF');
$writer->save($pdfFile);

// Output PDF to browser
header("Content-Type: application/pdf");
header("Content-Disposition: attachment; filename=\"$pdfFile\"");
readfile($pdfFile);

// Cleanup
@unlink($tmpWord);
@unlink($pdfFile);
exit;
