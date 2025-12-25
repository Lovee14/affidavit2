<?php
include "db.php"; // PDO connection

function formatDateDMY($date){
    if(!$date || $date == '0000-00-00') return '';
    return date("d-m-Y", strtotime($date));
}

// Fetch all records
$stmt = $conn->query("SELECT * FROM valuation ORDER BY id ASC");
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
if (!$records) die("No records found");

// Template file
$templateFile = __DIR__ . '/GFIA_S_template.docx';
if (!file_exists($templateFile)) die("Template file not found");

// Helper: replace placeholders in document.xml content
function replacePlaceholders($xml, $data) {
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

    foreach ($map as $key => $val) {
        $xml = str_replace("«{$key}»", htmlspecialchars($val, ENT_XML1 | ENT_COMPAT, 'UTF-8'), $xml);
    }

    return $xml;
}

// Open template zip once and read document.xml
$zip = new ZipArchive();
if ($zip->open($templateFile) !== TRUE) die("Cannot open template");

// Load main content from template
$originalDocXml = $zip->getFromName("word/document.xml");
$zip->close();

// Split original XML into parts: before body content, body start, body end
$posBodyStart = strpos($originalDocXml, '<w:body>') + strlen('<w:body>');
$posBodyEnd = strpos($originalDocXml, '</w:body>');

$docXmlStart = substr($originalDocXml, 0, $posBodyStart);
$docXmlEnd = substr($originalDocXml, $posBodyEnd);

// Build combined document.xml
$combinedBody = '';
foreach ($records as $i => $data) {
    $recordXml = replacePlaceholders($originalDocXml, $data);

    // Extract only content inside <w:body>...</w:body>
    preg_match('/<w:body>(.*)<\/w:body>/s', $recordXml, $matches);
    $bodyContent = $matches[1] ?? '';

    // Add page break between records
    if ($i > 0) {
        $combinedBody .= '<w:p><w:r><w:br w:type="page"/></w:r></w:p>';
    }

    $combinedBody .= $bodyContent;
}

// Final combined document.xml
$finalDocXml = $docXmlStart . $combinedBody . $docXmlEnd;

// Create new Word file
$outFile = "GFIA_All_Records.docx";
$zipOut = new ZipArchive();
if ($zipOut->open($outFile, ZipArchive::CREATE)!==TRUE) die("Cannot create output docx");

// Copy all template files except document.xml
$zipTemplate = new ZipArchive();
$zipTemplate->open($templateFile);
for ($i=0; $i<$zipTemplate->numFiles; $i++) {
    $name = $zipTemplate->getNameIndex($i);
    if ($name != "word/document.xml") {
        $zipOut->addFromString($name, $zipTemplate->getFromIndex($i));
    }
}
$zipTemplate->close();

// Add modified document.xml
$zipOut->addFromString("word/document.xml", $finalDocXml);
$zipOut->close();

// Download file
header("Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document");
header("Content-Disposition: attachment; filename=\"$outFile\"");
header("Content-Length: " . filesize($outFile));
readfile($outFile);
@unlink($outFile);
exit;
