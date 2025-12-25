<?php
require '../db.php';

$stmt = $conn->query("SELECT DISTINCT village_name FROM jantri_master ORDER BY village_name");
echo json_encode($stmt->fetchAll(PDO::FETCH_COLUMN));
