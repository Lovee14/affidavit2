<?php
include "db.php";

function guj_to_eng($str){
    $guj = ['૦','૧','૨','૩','૪','૫','૬','૭','૮','૯'];
    $eng = ['0','1','2','3','4','5','6','7','8','9'];
    return str_replace($guj, $eng, $str);
}


if($_SERVER['REQUEST_METHOD']!=='POST'){ header("Location:records.php"); exit; }

$id=(int)$_POST['id'];
if($id<=0) die("Invalid ID");

// required validation
$required=['sro_kacheri','inward_no','aspk','document_type','applicant_name','entry_date'];
foreach($required as $f){
    if(empty($_POST[$f])) die("Missing field: $f");
}

$sql="UPDATE valuation SET
sro_kacheri=?, village_name=?,na_name=?,
tp_no=?,
fp_no=?,inward_no=?, inward_date=?, aspk=?, aspk_date=?,property_type=?,
avej=?,property_desc2=?, building_area=?, land_area=?, jantri_rate=?, market_value=?,
va_patra=?, used_duty=?, deficit_duty=?, eighty_less=?, penalty_39b=?,
total_amount=?, document_type=?, applicant_name=?, address=?, entry_date=?
WHERE id=?";

$stmt=$conn->prepare($sql);
$stmt->execute([
$_POST['sro_kacheri'],
$_POST['village_name'],
$_POST['na_name'],
$_POST['tp_no'],
$_POST['fp_no'],
$_POST['inward_no'],
$_POST['inward_date'] ?: null,
$_POST['aspk'],
$_POST['aspk_date'] ?: null,
$_POST['property_type'],
$_POST['avej'],
$_POST['property_desc2'],
$_POST['building_area'],
$_POST['land_area'],
$_POST['jantri_rate'],
$_POST['market_value'],
$_POST['va_patra'],
$_POST['used_duty'],
$_POST['deficit_duty'],
$_POST['eighty_less'],
$_POST['penalty_39b'],
$_POST['total_amount'],
$_POST['document_type'],
$_POST['applicant_name'],
$_POST['address'],
$_POST['entry_date'],
$id
]);

header("Location: records.php?updated=1");
exit;
