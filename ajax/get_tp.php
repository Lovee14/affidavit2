<?php
require '../db.php';

$village = $_POST['village_name'] ?? '';

$stmt = $conn->prepare("
    SELECT DISTINCT tp_no
    FROM jantri_master
    WHERE village_name = ?
      AND tp_no IS NOT NULL
      AND tp_no <> ''
    ORDER BY tp_no
");
$stmt->execute([$village]);

$data = [];
while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
    $data[] = $row['tp_no'];
}

echo json_encode($data);
