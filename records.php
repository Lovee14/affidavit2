<?php
session_start();
if(!isset($_SESSION['loggedin'])){
    header("Location:index.php");
    exit;
}

include "db.php";

/* DATE FORMAT FUNCTION */
function formatDateDMY($date){
    if(!$date || $date == '0000-00-00') return '';
    return date("d-m-Y", strtotime($date));
}

/* ---------- BULK DELETE ---------- */
if(isset($_POST['bulk_delete']) && !empty($_POST['delete_ids'])){
    $ids = $_POST['delete_ids'];
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $conn->prepare("DELETE FROM valuation WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    header("Location: records.php?deleted=1");
    exit;
}

/* ---------- SINGLE DELETE ---------- */
if(isset($_GET['delete_id'])){
    $del_id = (int)$_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM valuation WHERE id=?");
    $stmt->execute([$del_id]);
    header("Location: records.php?deleted=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Records List - SDVO</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
/* GLOBAL FONT SIZE 12px */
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

body{padding:15px;}
.table th,.table td{white-space:nowrap;}
.dataTables_info{display:none;}
</style>
</head>
<body>

<h4 class="text-center mb-4 fw-bold">📑 Stamp Duty Valuation Records</h4>

<!-- TOP BUTTONS -->
<div class="d-flex justify-content-between mb-3">
    <div>
        <a href="form.php" class="btn btn-primary btn-sm me-2">
            <i class="bi bi-plus-circle"></i> New Entry
        </a>
        <a href="generate_all_gfia_doc.php" class="btn btn-warning btn-sm me-2">
            <i class="bi bi-file-earmark-word"></i> Download All Word
        </a>
        <a href="export_excel.php" class="btn btn-success btn-sm">
            <i class="bi bi-file-earmark-spreadsheet"></i> Excel
        </a>
    </div>
    <div>
        <a href="logout.php" class="btn btn-danger btn-sm">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</div>

<?php if(isset($_GET['deleted'])): ?>
<div id="successAlert" class="alert alert-success">
    Record(s) deleted successfully.
</div>
<script>
setTimeout(() => {
    document.getElementById('successAlert').style.display = 'none';
}, 2500);
</script>
<?php endif; ?>

<form method="POST" onsubmit="return confirm('Are you sure you want to delete selected records?');">

<button type="submit" name="bulk_delete" class="btn btn-danger btn-sm mb-3">
    <i class="bi bi-trash"></i> Delete Selected
</button>

<!-- SEARCH INWARD NO -->
<div class="row mb-3">
    <div class="col-md-3">
        <label class="fw-bold">Search Inward No</label>
        <input type="text" id="searchInward" class="form-control form-control-sm"
               placeholder="Enter Inward Number">
    </div>
</div>

<table id="sdvotable" class="table table-bordered table-hover display" width="100%">
<thead class="table-dark text-center">
<tr>
    <th><input type="checkbox" id="checkAll"></th>
    <th>Sr.No</th>
    <th>SRO Office</th>
    <th>Inward No</th>
    <th>Inward Date</th>
    <th>ASPK</th>
    <th>ASPK Date</th>
    <th>Property Type</th>
    <th>avej</th>
    <th>Building Area</th>
    <th>Land Area</th>
    <th>Jantri Rate</th>
    <th>Market Value</th>
    <th>Va Patra</th>
    <th>Used Duty</th>
    <th>Deficit Duty</th>
    <th>80% Less</th>
    <th>Penalty 39(1)(B)</th>
    <th>Total Amount</th>
    <th>Document Type</th>
    <th>Property Desc 2</th>
    <th>Applicant Name</th>
    <th>Address</th>
    <th>Entry Date</th>
    <th>Action</th>
</tr>
</thead>
<tbody>
<?php
$stmt = $conn->query("SELECT * FROM valuation ORDER BY id DESC");
while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
?>
<tr>
    <td class="text-center">
        <input type="checkbox" name="delete_ids[]" value="<?= $row['id'] ?>">
    </td>
    <td></td>
    <td><?= $row['sro_kacheri'] ?></td>
    <td><?= $row['inward_no'] ?></td>
    <td><?= formatDateDMY($row['inward_date']) ?></td>
    <td><?= $row['aspk'] ?></td>
    <td><?= formatDateDMY($row['aspk_date']) ?></td>
    <td><?= $row['property_type'] ?></td>
    <td><?= $row['avej'] ?></td>
    <td><?= $row['building_area'] ?></td>
    <td><?= $row['land_area'] ?></td>
    <td><?= $row['jantri_rate'] ?></td>
    <td><?= $row['market_value'] ?></td>
    <td><?= $row['va_patra'] ?></td>
    <td><?= $row['used_duty'] ?></td>
    <td><?= $row['deficit_duty'] ?></td>
    <td><?= $row['eighty_less'] ?></td>
    <td><?= $row['penalty_39b'] ?></td>
    <td><?= $row['total_amount'] ?></td>
    <td><?= $row['document_type'] ?></td>
    <td><?= $row['property_desc2'] ?></td>
    <td><?= $row['applicant_name'] ?></td>
    <td><?= $row['address'] ?></td>
    <td><?= formatDateDMY($row['entry_date']) ?></td>
    <td class="text-center">
        <a href="print_word.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-file-earmark-word"></i>
        </a>
        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil"></i>
        </a>
        <a href="valuation_excel.php?inward_no=<?= urlencode($row['inward_no']) ?>"
   class="btn btn-success btn-sm"
   title="Valuation Excel">
   <i class="bi bi-file-earmark-spreadsheet"></i>
</a>

        <a href="records.php?delete_id=<?= $row['id'] ?>"
           onclick="return confirm('Delete this record?');"
           class="btn btn-dark btn-sm">
            <i class="bi bi-trash"></i>
        </a>
    </td>
</tr>
<?php } ?>
</tbody>
</table>
</form>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {

    var table = $('#sdvotable').DataTable({
        scrollX: true,
        pageLength: 5,
        searching: true,
        dom: 'rtip', // hide global search UI
        ordering: true,
        columnDefs: [
            { orderable: false, targets: [0,1,-1] }
        ]
    });

    /* SEARCH ONLY INWARD NO (COLUMN INDEX 3) */
    $('#searchInward').on('keyup change', function () {
        table.column(3).search(this.value, true, false).draw();
    });

    /* PREVENT ENTER SUBMIT */
    $('#searchInward').on('keydown', function(e){
        if(e.key === 'Enter'){ e.preventDefault(); }
    });

    /* FIX SR NO */
    table.on('draw.dt', function () {
        let i = 1;
        table.cells(null, 1, { search: 'applied' }).every(function () {
            this.data(i++);
        });
    }).draw();

    /* SELECT ALL */
    $('#checkAll').on('click', function () {
        $('#sdvotable tbody input[type="checkbox"]').prop('checked', this.checked);
    });

});
</script>

</body>
</html>
