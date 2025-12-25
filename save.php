<?php
include "db.php";




if($_SERVER['REQUEST_METHOD']!=='POST'){ header("Location:form.php"); exit; }

$required=['sro_kacheri','inward_no','aspk','document_type','applicant_name','entry_date'];
foreach($required as $f){
    if(empty($_POST[$f])){
        die("Required field missing: ".$f);
    }
}

$sql="INSERT INTO valuation SET
sro_kacheri=?, village_name =?, na_name=?, tp_no=?, fp_no=?,inward_no=?, inward_date=?, aspk=?, aspk_date=?,property_type=?,
avej=?, property_desc2=?, building_area=?, land_area=?, jantri_rate=?, market_value=?,
va_patra=?, used_duty=?, deficit_duty=?, eighty_less=?, penalty_39b=?,
total_amount=?, document_type=?, applicant_name=?, address=?, entry_date=?";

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
$_POST['entry_date']
]);

header("Location: records.php?saved=1");
exit;
