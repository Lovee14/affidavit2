<?php
require '../db.php';

$village = $_POST['village_name'] ?? '';
$tp      = $_POST['tp_no'] ?? '';
$fp      = $_POST['fp_no'] ?? '';

$stmt = $conn->prepare(
  "SELECT jantri_rate FROM jantri_master 
   WHERE village_name=? AND tp_no=? AND fp_no=? LIMIT 1"
);
$stmt->execute([$village,$tp,$fp]);

echo $stmt->fetchColumn() ?: 0;
