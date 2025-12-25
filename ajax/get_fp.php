<?php
require '../db.php';

$village = $_POST['village_name'] ?? '';
$tp      = $_POST['tp_no'] ?? '';

$stmt = $conn->prepare(
  "SELECT DISTINCT fp_no FROM jantri_master WHERE village_name=? AND tp_no=? ORDER BY fp_no"
);
$stmt->execute([$village,$tp]);

echo json_encode($stmt->fetchAll(PDO::FETCH_COLUMN));
