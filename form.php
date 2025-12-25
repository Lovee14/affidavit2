<?php
session_start();
if(!isset($_SESSION['loggedin'])){ 
    header("Location:index.php"); 
    exit; 
}
?>
<!DOCTYPE html>
<html lang="gu">
<head>
<meta charset="utf-8">
<title>SDVO Form</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
label{font-weight:600;}
body{font-family:'Noto Sans Gujarati', sans-serif; background:#f8f9fa;}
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
    <h3 class="text-center mb-4">📋 SDVO-2 Valuation & Order - Form</h3>

    <form action="save.php" method="POST" class="row g-3 needs-validation" id="sdvoForm" novalidate>

        <!-- Row 1 -->
        <div class="col-md-3">
            <label>સ.ર.કચેરી</label>
            <select name="sro_kacheri" class="form-control" required>
                <option value="">-- પસંદ કરો --</option>
                <option value="નરોડા">નરોડા</option>
                <option value="વાડજ">વાડજ</option>
                <option value="ઓઢવ">ઓઢવ</option>
                <option value="પાલડી">પાલડી</option>
                <option value="મેમનગર">મેમનગર</option>
                <option value="નારોલ">નારોલ</option>
                <option value="સીટી-1">સીટી-1</option>
                <option value="બાવળા">બાવળા</option>
                <option value="ધોળકા">ધોળકા </option>
                <option value="ધોલેરા">ધોલેરા</option>
                <option value="ધોળકા">ધોળકા </option>
                <option value="ધંધુકા">ધંધુકા </option>
                <option value="વસ્ત્રાલ">વસ્ત્રાલ</option>
                <option value="નિકોલ">નિકોલ</option>
                <option value="અસલાલી">અસલાલી</option>
                <option value="સોલા">સોલા</option>
                <option value="બોપલ">બોપલ</option>
                <option value="વેજલપુર">વેજલપુર</option>

            </select>
            <div class="invalid-feedback">કચેરી પસંદ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>ઇ.નંબર</label>
            <input type="text" name="inward_no" class="form-control" required>
            <div class="invalid-feedback">ઇ.નંબર દાખલ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>ઇ.તારીખ</label>
            <input type="date" name="inward_date" class="form-control" required>
            <div class="invalid-feedback">ઇ.તારીખ પસંદ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>એ./શે./પ./ક.</label>
             <select name="aspk" class="form-control" required>
                <option value="">-- પસંદ કરો --</option>
                <option value="શેર સર્ટીફીકેટ">શેર સર્ટીફીકેટ</option>
                <option value="પ્રમાણપત્ર">પ્રમાણપત્ર</option>
                <option value="એલોટમેંટ લેટર">એલોટમેંટ લેટર</option>
                <option value="વેચાણ કરાર">વેચાણ કરાર</option>
                <option value="પઝેશન લેટર">પઝેશન લેટર</option>
            </select>
            <div class="invalid-feedback">એ./શે./પ./ક. પસંદ કરો.</div>
        </div>

        <!-- Row 2 -->
        <div class="col-md-3">
            <label>એ./શે. તારીખ</label>
            <input type="date" name="aspk_date" class="form-control" required>
            <div class="invalid-feedback">એ./શે. તારીખ પસંદ કરો.</div>
        </div>

  <div class="col-md-3">
            <label>મિલકત વર્ણન </label>
           
             <select name="property_type" class="form-control" required>
                <option value="">-- પસંદ કરો --</option>
                <option value="ખુલ્લા પ્લોટ">ખુલ્લા પ્લોટ</option>
                <option value="મકાન">મકાન</option>
                <option value="ફ્લેટ">ફ્લેટ</option>
                <option value="દુકાન">દુકાન</option>
                <option value="ઓફીસ">ઓફીસ</option>
                <option value="શેડ">શેડ</option>
            </select>
            <div class="invalid-feedback">મિલકત વર્ણન દાખલ કરો.</div>
        </div>
        <div class="col-md-6">
            <label>અવેજ </label>
            <input type="text" name="avej" class="form-control" required>
            <div class="invalid-feedback">મિલકત વિગત દાખલ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>બાંધકામ ક્ષેત્રફળ</label>
            <input type="number" name="building_area" class="form-control" step="0.0001" required>
            <div class="invalid-feedback">બાંધકામ ક્ષેત્રફળ દાખલ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>જમીન ક્ષેત્રફળ</label>
            <input type="number" name="land_area" class="form-control" step="0.0001" required>
            <div class="invalid-feedback">જમીન ક્ષેત્રફળ દાખલ કરો.</div>
        </div>
    <!-- ================= JANTRI DROPDOWNS ================= -->

<div class="col-md-3">
    <label>મોજે ગામ</label>
    <select name="village_name" id="village" class="form-control" required>
        <option value="">-- ગામ પસંદ કરો --</option>
    </select>
</div>
<div class="col-md-3">
    <label>સ.નં./એનએ</label>
    <input type="text" name="na_name" id="na_name"  class="form-control" required>
</div>
<div class="col-md-3">
    <label>TP નં</label>
    <select name="tp_no" id="tp" class="form-control" required disabled>
        <option value="">-- TP પસંદ કરો --</option>
    </select>
</div>

<div class="col-md-3">
    <label>FP નં</label>
    <select name="fp_no" id="fp" class="form-control" required disabled>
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
            <input type="number" name="market_value" class="form-control" required>
            <div class="invalid-feedback">બજાર કિંમત દાખલ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>વા.પાત્ર</label>
            <input type="number" name="va_patra" class="form-control" required>
            <div class="invalid-feedback">વા.પાત્ર દાખલ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>વપરાયેલ ડ્યુટી</label>
            <input type="number" name="used_duty" class="form-control" required>
            <div class="invalid-feedback">વપરાયેલ ડ્યુટી દાખલ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>ખૂટતી ડ્યુટી</label>
            <input type="number" name="deficit_duty" class="form-control" required>
            <div class="invalid-feedback">ખૂટતી ડ્યુટી દાખલ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>80% બાદ</label>
            <input type="number" name="eighty_less" class="form-control" required>
            <div class="invalid-feedback">80% બાદ રકમ દાખલ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>૩૯-૧(ખ) દંડ</label>
            <input type="number" name="penalty_39b" class="form-control" required>
            <div class="invalid-feedback">૩૯-૧(ખ) દંડ દાખલ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>કુલ રકમ</label>
            <input type="number" name="total_amount" class="form-control" required>
            <div class="invalid-feedback">કુલ રકમ દાખલ કરો.</div>
        </div>

        <!-- Row 4 -->
        <div class="col-md-3">
            <label>લેખ પ્રકાર</label>
            <select name="document_type" class="form-control" required>
                <option value="">-- પસંદ કરો --</option>
                <option value="એફીડેવીટ">એફીડેવીટ</option>
                <option value="ડેકલેરેશન">ડેકલેરેશન</option>
            </select>
            <div class="invalid-feedback">લેખ પ્રકાર પસંદ કરો.</div>
        </div>

           <div class="col-md-6">
            <label>મિલકત વર્ણન(2)</label>
            <input type="text" name="property_desc2" class="form-control" required>
            <div class="invalid-feedback">મિલકત વર્ણન દાખલ કરો.</div>
        </div>

        <div class="col-md-6">
            <label>અરજદાર નામ</label>
            <input type="text" name="applicant_name" class="form-control" required>
            <div class="invalid-feedback">અરજદાર નામ દાખલ કરો.</div>
        </div>

        <div class="col-md-6">
            <label>સરનામું</label>
            <input type="text" name="address" class="form-control" required>
            <div class="invalid-feedback">સરનામું દાખલ કરો.</div>
        </div>

        <div class="col-md-3">
            <label>એન્ટ્રી તારીખ</label>
            <input type="date" name="entry_date" class="form-control" required>
            <div class="invalid-feedback">એન્ટ્રી તારીખ પસંદ કરો.</div>
        </div>

        <!-- Buttons -->
        <div class="col-12 mt-3 d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-success"><i class="bi bi-check-circle"></i> સેવ કરો</button>
            <a href="records.php" class="btn btn-primary"><i class="bi bi-card-list"></i> રેકોર્ડ જુઓ</a>
            <a href="logout.php" class="btn btn-danger"><i class="bi bi-box-arrow-right"></i> લોગ આઉટ</a>
        </div>

    </form>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    // Bootstrap client-side validation
    (function () {
        'use strict'
        const forms = document.querySelectorAll('.needs-validation')
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
    })();
</script>
<script>
$(function(){

let BASE_JANTRI = '';   // 🔹 store base jantri rate

/* LOAD VILLAGES */
$.getJSON("ajax/get_villages.php", function(data){
    $.each(data, function(i, v){
        $("#village").append(`<option value="${v}">${v}</option>`);
    });
});

/* VILLAGE CHANGE */
$("#village").change(function(){

    let village = $(this).val();

    BASE_JANTRI = '';
    $("#tp").prop("disabled", true).html('<option>Loading...</option>');
    $("#fp").prop("disabled", true).html('<option>-- FP પસંદ કરો --</option>');
    $("#jantri_rate").val('');

    if(!village) return;

    // 🔹 get BASE jantri (TP=NULL, FP=NULL)
    $.post("ajax/get_jantri_default.php",{village_name:village},function(res){

        let data = JSON.parse(res);

        if(data.jantri_rate){
            BASE_JANTRI = data.jantri_rate;
            $("#jantri_rate").val(BASE_JANTRI);   // ✅ SET BASE
        }

        // 🔹 always allow TP selection
        loadTP(village);
    });
});

/* LOAD TP */
function loadTP(village){
    $.post("ajax/get_tp.php",{village_name:village},function(data){
        $("#tp").html('<option value="">-- TP પસંદ કરો --</option>');
        $.each(JSON.parse(data),function(i,v){
            $("#tp").append(`<option value="${v}">${v}</option>`);
        });
        $("#tp").prop("disabled", false);
    });
}

/* TP CHANGE */
$("#tp").change(function(){

    let village = $("#village").val();
    let tp = $(this).val();

    $("#fp").prop("disabled", true).html('<option>Loading...</option>');
    $("#jantri_rate").val(BASE_JANTRI); // ✅ RESET TO BASE

    if(!tp) return;

    $.post("ajax/get_fp.php",{village_name:village,tp_no:tp},function(data){
        $("#fp").html('<option value="">-- FP પસંદ કરો --</option>');
        $.each(JSON.parse(data),function(i,v){
            $("#fp").append(`<option value="${v}">${v}</option>`);
        });
        $("#fp").prop("disabled", false);
    });
});

/* FP CHANGE */
$("#fp").change(function(){

    let village = $("#village").val();
    let tp = $("#tp").val();
    let fp = $(this).val();

    if(!fp){
        $("#jantri_rate").val(BASE_JANTRI);
        return;
    }

    $.post("ajax/get_jantri_rate.php",{
        village_name:village,
        tp_no:tp,
        fp_no:fp
    },function(rate){

        if(rate && rate > 0){
            $("#jantri_rate").val(rate);        // ✅ override
        }else{
            $("#jantri_rate").val(BASE_JANTRI); // ✅ fallback
        }
    });
});

});
</script>



</body>
</html>
