<?php
require '../db.php';

$village = $_POST['village_name'] ?? '';

$stmt = $conn->prepare("
    SELECT jantri_rate 
    FROM jantri_master 
    WHERE village_name = ?
      AND tp_no IS NULL
      AND fp_no IS NULL
    LIMIT 1
");
$stmt->execute([$village]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode([
    'jantri_rate' => $row['jantri_rate'] ?? ''
]);
