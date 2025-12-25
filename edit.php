<?php
session_start();
if(!isset($_SESSION['loggedin'])){
    header("Location:index.php");
    exit();
}
include "db.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($id <= 0) die("Invalid ID");

$stmt = $conn->prepare("SELECT * FROM valuation WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$data) die("Record not found");

?>
<!DOCTYPE html>
<html lang="gu">
<head>
<meta charset="utf-8">
<title>Edit Record - SDVO</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
label{font-weight:600;}
body{font-family:'Noto Sans Gujarati',sans-serif; background:#f8f9fa;}
h3{color:#0d6efd;}
/* GLOBAL FONT SIZE = 12px */
body,
label,
input,
select,
textarea,
button,
table,
th,
td,
.form-control,
.btn {
    font-size: 12px !important;
}

</style>
</head>
<body>
<div class="container py-4">
    <h3 class="text-center mb-4">✏️ SDVO-2 Valuation & Order - Edit Record</h3>

    <form action="update.php" method="POST" class="row g-3 needs-validation" novalidate>
        <input type="hidden" name="id" value="<?= $id ?>">

        <!-- Row 1 -->
        <div class="col-md-3">
            <label>સ.ર.કચેરી</label>
            <select name="sro_kacheri" class="form-control" required>
                <option value="">-- પસંદ કરો --</option>
                <?php
                $options = ["નરોડા","વાડજ","ઓઢવ","પાલડી","મેમનગર","નારોલ","સીટી-1","બાવળા","ધોળકા","ધોલેરા","ધોળકા","ધંધુકા","વસ્ત્રાલ","નિકોલ","અસલાલી","સોલા","બોપલ","વેજલપુર"];
                foreach($options as $opt){
                    $sel = ($data['sro_kacheri']==$opt)?'selected':'';
                    echo "<option value='$opt' $sel>$opt</option>";
                }
                ?>
            </select>
            <div class="invalid-feedback">કચેરી પસંદ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>ઇ.નંબર</label>
            <input type="text" name="inward_no" class="form-control" value="<?= htmlspecialchars($data['inward_no']) ?>" required>
            <div class="invalid-feedback">ઇ.નંબર દાખલ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>ઇ.તારીખ</label>
            <input type="date" name="inward_date" class="form-control" value="<?= $data['inward_date'] ?>" required>
            <div class="invalid-feedback">ઇ.તારીખ પસંદ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>એ./શે./પ./ક.</label>
            <select name="aspk" class="form-control" required>
                <option value="">-- પસંદ કરો --</option>
                <?php
                $aspkOptions = ["શેર સર્ટીફીકેટ","પ્રમાણપત્ર","એલોટમેંટ લેટર","વેચાણ કરાર","પઝેશન લેટર"];
                foreach($aspkOptions as $opt){
                    $sel = ($data['aspk']==$opt)?'selected':'';
                    echo "<option value='$opt' $sel>$opt</option>";
                }
                ?>
            </select>
            <div class="invalid-feedback">એ./શે./પ./ક. પસંદ કરો.</div>
        </div>

        <!-- Row 2 -->
        <div class="col-md-3">
            <label>એ./શે. તારીખ</label>
            <input type="date" name="aspk_date" class="form-control" value="<?= $data['aspk_date'] ?>" required>
            <div class="invalid-feedback">એ./શે. તારીખ પસંદ કરો.</div>
        </div>

         <div class="col-md-3">
            <label>મિલકત વર્ણન</label>
            <select name="property_type" class="form-control" required>
                <option value="">-- પસંદ કરો --</option>
                <?php
                $aspkOptions = ["ખુલ્લા પ્લોટ","મકાન","ફ્લેટ","દુકાન","ઓફીસ","શેડ"];
                foreach($aspkOptions as $opt){
                    $sel = ($data['property_type']==$opt)?'selected':'';
                    echo "<option value='$opt' $sel>$opt</option>";
                }
                ?>
            </select>
            <div class="invalid-feedback">એ./શે./પ./ક. પસંદ કરો.</div>
        </div>

        <div class="col-md-6">
            <label>અવેજ</label>
            <input type="text" name="avej" class="form-control" value="<?= htmlspecialchars($data['avej']) ?>" required>
            <div class="invalid-feedback">અવેજ દાખલ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>બાંધકામ ક્ષેત્રફળ</label>
            <input type="number" name="building_area" class="form-control" value="<?= htmlspecialchars($data['building_area']) ?>" required>
            <div class="invalid-feedback">બાંધકામ ક્ષેત્રફળ દાખલ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>જમીન ક્ષેત્રફળ</label>
            <input type="number" name="land_area" class="form-control" value="<?= htmlspecialchars($data['land_area']) ?>" required>
            <div class="invalid-feedback">જમીન ક્ષેત્રફળ દાખલ કરો.</div>
        </div>

   <!-- ===== JANTRI SECTION (SAME AS ADD) ===== -->

<div class="col-md-3">
<label>મોજે ગામ</label>
<select name="village_name" id="village" class="form-control" required>
<option value="">-- ગામ પસંદ કરો --</option>
</select>
</div>
<div class="col-md-3">
    <label>સ.નં./એનએ</label>
    <input type="text" name="na_name" id="na_name"  class="form-control" value="<?= htmlspecialchars($data['na_name']) ?>" >
</div>
<div class="col-md-3">
<label>TP નં</label>
<select name="tp_no" id="tp" class="form-control" disabled>
<option value="">-- TP પસંદ કરો --</option>
</select>
</div>

<div class="col-md-3">
<label>FP નં</label>
<select name="fp_no" id="fp" class="form-control" disabled>
<option value="">-- FP પસંદ કરો --</option>
</select>
</div>

<div class="col-md-3">
<label>જંત્રી ભાવ</label>
<input type="number" name="jantri_rate" id="jantri_rate"
       class="form-control" readonly required>
</div>
        <!-- Row 3 -->
        <div class="col-md-3">
            <label>બજાર કિંમત</label>
            <input type="number" name="market_value" class="form-control" value="<?= $data['market_value'] ?>" required>
            <div class="invalid-feedback">બજાર કિંમત દાખલ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>વા.પાત્ર</label>
            <input type="number" name="va_patra" class="form-control" value="<?= $data['va_patra'] ?>" required>
            <div class="invalid-feedback">વા.પાત્ર દાખલ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>વપરાયેલ ડ્યુટી</label>
            <input type="number" name="used_duty" class="form-control" value="<?= $data['used_duty'] ?>" required>
            <div class="invalid-feedback">વપરાયેલ ડ્યુટી દાખલ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>ખૂટતી ડ્યુટી</label>
            <input type="number" name="deficit_duty" class="form-control" value="<?= $data['deficit_duty'] ?>" required>
            <div class="invalid-feedback">ખૂટતી ડ્યુટી દાખલ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>80% બાદ</label>
            <input type="number" name="eighty_less" class="form-control" value="<?= $data['eighty_less'] ?>" required>
            <div class="invalid-feedback">80% બાદ રકમ દાખલ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>૩૯-૧(ખ) દંડ</label>
            <input type="number" name="penalty_39b" class="form-control" value="<?= $data['penalty_39b'] ?>" required>
            <div class="invalid-feedback">૩૯-૧(ખ) દંડ દાખલ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>કુલ રકમ</label>
            <input type="number" name="total_amount" class="form-control" value="<?= $data['total_amount'] ?>" required>
            <div class="invalid-feedback">કુલ રકમ દાખલ કરો.</div>
        </div>

        <!-- Row 4 -->
        <div class="col-md-3">
            <label>લેખ પ્રકાર</label>
            <select name="document_type" class="form-control" required>
                <option value="">-- પસંદ કરો --</option>
                <option value="એફીડેવીટ" <?= ($data['document_type']=='એફીડેવીટ')?'selected':'' ?>>એફીડેવીટ</option>
                <option value="ડેકલેરેશન" <?= ($data['document_type']=='ડેકલેરેશન')?'selected':'' ?>>ડેકલેરેશન</option>
            </select>
            <div class="invalid-feedback">લેખ પ્રકાર પસંદ કરો.</div>
        </div>

        <div class="col-md-6">
    <label>મિલકત વર્ણન(2)</label>
    <input type="text"
           name="property_desc2"
           class="form-control"
           value="<?= htmlspecialchars($data['property_desc2']) ?>">
</div>

        <div class="col-md-6">
            <label>અરજદાર નામ</label>
            <input type="text" name="applicant_name" class="form-control" value="<?= htmlspecialchars($data['applicant_name']) ?>" required>
            <div class="invalid-feedback">અરજદાર નામ દાખલ કરો.</div>
        </div>

        <div class="col-md-6">
            <label>સરનામું</label>
            <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($data['address']) ?>" required>
            <div class="invalid-feedback">સરનામું દાખલ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>એન્ટ્રી તારીખ</label>
            <input type="date" name="entry_date" class="form-control" value="<?= $data['entry_date'] ?>" required>
            <div class="invalid-feedback">એન્ટ્રી તારીખ પસંદ કરો.</div>
        </div>

        <!-- Buttons -->
        <div class="col-12 mt-3 d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-success"><i class="bi bi-pencil-square"></i> અપડેટ કરો</button>
            <a href="records.php" class="btn btn-primary"><i class="bi bi-card-list"></i> રેકોર્ડ જુઓ</a>
        </div>

    </form>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
let BASE_JANTRI = '';
let SAVED_VILLAGE = "<?= $data['village_name'] ?>";
let SAVED_TP      = "<?= $data['tp_no'] ?>";
let SAVED_FP      = "<?= $data['fp_no'] ?>";
let SAVED_RATE    = "<?= $data['jantri_rate'] ?>";

/* LOAD VILLAGES */
$.getJSON("ajax/get_villages.php", function(res){
    $.each(res,function(i,v){
        let sel = (v===SAVED_VILLAGE) ? 'selected' : '';
        $("#village").append(`<option value="${v}" ${sel}>${v}</option>`);
    });
    if(SAVED_VILLAGE){
        $("#village").trigger("change");
    }
});

/* VILLAGE CHANGE */
$("#village").change(function(){

    let village = $(this).val();
    BASE_JANTRI = '';
    $("#jantri_rate").val('');
    $("#tp").prop("disabled",true).html('<option>Loading...</option>');
    $("#fp").prop("disabled",true).html('<option></option>');

    if(!village) return;

    // get base jantri
    $.post("ajax/get_jantri_default.php",{village_name:village},function(res){
        let d = JSON.parse(res);
        if(d.jantri_rate){
            BASE_JANTRI = d.jantri_rate;
            $("#jantri_rate").val(BASE_JANTRI);
        }
        loadTP(village);
    });
});

/* LOAD TP */
function loadTP(village){
    $.post("ajax/get_tp.php",{village_name:village},function(res){
        $("#tp").html('<option value="">-- TP પસંદ કરો --</option>');
        $.each(JSON.parse(res),function(i,v){
            if(!v) return;
            let sel = (v==SAVED_TP) ? 'selected' : '';
            $("#tp").append(`<option value="${v}" ${sel}>${v}</option>`);
        });
        $("#tp").prop("disabled",false);

        if(SAVED_TP){
            $("#tp").trigger("change");
        }
    });
}

/* TP CHANGE */
$("#tp").change(function(){

    let tp = $(this).val();
    $("#jantri_rate").val(BASE_JANTRI);
    $("#fp").prop("disabled",true);

    if(!tp) return;

    $.post("ajax/get_fp.php",{
        village_name:$("#village").val(),
        tp_no:tp
    },function(res){
        $("#fp").html('<option value="">-- FP પસંદ કરો --</option>');
        $.each(JSON.parse(res),function(i,v){
            if(!v) return;
            let sel = (v==SAVED_FP) ? 'selected' : '';
            $("#fp").append(`<option value="${v}" ${sel}>${v}</option>`);
        });
        $("#fp").prop("disabled",false);

        if(SAVED_FP){
            $("#fp").trigger("change");
        }
    });
});

/* FP CHANGE */
$("#fp").change(function(){

    let fp = $(this).val();

    if(!fp){
        $("#jantri_rate").val(BASE_JANTRI);
        return;
    }

    $.post("ajax/get_jantri_rate.php",{
        village_name:$("#village").val(),
        tp_no:$("#tp").val(),
        fp_no:fp
    },function(rate){
        $("#jantri_rate").val(rate>0 ? rate : BASE_JANTRI);
    });
});

/* FINAL: set saved jantri if exists */
setTimeout(()=>{
    if(SAVED_RATE){
        $("#jantri_rate").val(SAVED_RATE);
    }
},1000);
</script>

