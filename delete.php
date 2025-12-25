<?php
include "db.php";
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($id > 0){
    $stmt = $conn->prepare("DELETE FROM valuation WHERE id=?");
    $stmt->execute([$id]);
}
header("Location: records.php?deleted=1");
exit;
?>
