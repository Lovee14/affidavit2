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
<title>Valuation Excel Report</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<style>
body, label, input, select, button {
    font-size: 12px;
}
</style>
</head>
<body>

<div class="container mt-4">
    <h4 class="mb-3">📊 Valuation Report (Excel Download)</h4>

    <form method="get" action="export_valuation_excel.php" class="row g-3">

        <div class="col-md-3">
            <label>From Date</label>
            <input type="date" name="from_date" class="form-control">
        </div>

        <div class="col-md-3">
            <label>To Date</label>
            <input type="date" name="to_date" class="form-control">
        </div>

        <div class="col-md-3">
            <label>SRO Office</label>
            <select name="sro_kacheri" class="form-control">
                <option value="">ALL</option>
                <option>નરોડા</option>
                <option>વાડજ</option>
                <option>ઓઢવ</option>
                <option>પાલડી</option>
                <option>મેમનગર</option>
                <option>નારોલ</option>
                <option>સીટી-1</option>
                <option>બાવળા</option>
                <option>ધોલેરા</option>
                <option>ધંધુકા </option>
                <option>ધોળકા </option>
                <option>વસ્ત્રાલ</option>
                <option>નિકોલ</option>
                <option>અસલાલી</option>
                <option>સોલા</option>
                <option>બોપલ</option>
                <option>વેજલપુર</option>

            </select>
        </div>

        <div class="col-md-3 align-self-end">
            <button class="btn btn-success w-100">
                📥 Download Excel
            </button>
        </div>

    </form>

    <div class="mt-3">
        <a href="records.php" class="btn btn-secondary btn-sm">⬅ Back</a>
    </div>
</div>

</body>
</html>
