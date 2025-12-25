<?php
require 'db.php';
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$msg = '';

/* ================= FORM SUBMIT ================= */
if (isset($_POST['upload'])) {

    if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] != 0) {
        $msg = "Please select Excel file";
    } else {

        $ext = pathinfo($_FILES['excel_file']['name'], PATHINFO_EXTENSION);
        if (!in_array($ext, ['xlsx','xls'])) {
            $msg = "Only Excel files allowed";
        } else {

            try {
                $spreadsheet = IOFactory::load($_FILES['excel_file']['tmp_name']);
                $sheetData   = $spreadsheet->getActiveSheet()->toArray();

                /* REQUIRED FORMAT */
                $requiredHeader = ['village_name','tp_no','fp_no','jantri_rate'];
                $excelHeader = array_map(fn($v)=>strtolower(trim($v)), $sheetData[0]);

                if ($excelHeader !== $requiredHeader) {
                    $msg = "Excel format invalid! Required: village_name, tp_no, fp_no, jantri_rate";
                } else {

                    unset($sheetData[0]); // remove header
                    $conn->beginTransaction();

                    // Insert or update
                    $stmt = $conn->prepare("
                        INSERT INTO jantri_master (village_name, tp_no, fp_no, jantri_rate)
                        VALUES (?, ?, ?, ?)
                        ON DUPLICATE KEY UPDATE
                            tp_no = VALUES(tp_no),
                            fp_no = VALUES(fp_no),
                            jantri_rate = VALUES(jantri_rate)
                    ");

                    $affected = 0;

                    foreach ($sheetData as $row) {

                        $village = trim($row[0] ?? '');
                        $tp      = trim($row[1] ?? '');
                        $fp      = trim($row[2] ?? '');
                        $rate    = trim($row[3] ?? '');

                        // Required fields check
                        if ($village == '' || !is_numeric($rate)) {
                            continue; // skip only if required fields missing
                        }

                        // Allow blank optional fields
                        $tp = $tp ?: null;
                        $fp = $fp ?: null;

                        $stmt->execute([$village, $tp, $fp, $rate]);
                        $affected += $stmt->rowCount();
                    }

                    $conn->commit();
                    $msg = "Import successful. Rows affected (insert/update): {$affected}";
                }

            } catch (Exception $e) {
                if ($conn->inTransaction()) {
                    $conn->rollBack();
                }
                $msg = "Excel read error: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Import Jantri Excel</title>
    <style>
        body{font-family:Arial}
        .box{width:500px;margin:60px auto;border:1px solid #ccc;padding:20px}
        .msg{margin-bottom:10px;color:#c00}
    </style>
</head>
<body>

<div class="box">
    <h3>Upload Jantri Excel</h3>

    <?php if($msg): ?>
        <div class="msg"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <label>Select Excel File</label><br>
        <input type="file" name="excel_file" accept=".xlsx,.xls" required>
        <br><br>
        <button type="submit" name="upload">Upload & Import</button>
    </form>

    <hr>
    <b>Required Excel Format</b>
    <pre>
village_name | tp_no | fp_no | jantri_rate
    </pre>
    <small>
        - <b>village_name</b> and <b>jantri_rate</b> are required.<br>
        - <b>tp_no</b> and <b>fp_no</b> can be blank.<br>
        - Existing records (village_name + tp_no + fp_no) will be updated automatically.<br>
        - New records will be inserted.
    </small>
</div>

</body>
</html>
