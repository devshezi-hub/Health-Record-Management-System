<?php
session_start();
include "../config/db_connect.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = mysqli_prepare($conn, "SELECT doctor_id FROM doctors WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
$doctor_id = $row['doctor_id'];

/* ===========================
   SAVE PRESCRIPTION
=========================== */

if(isset($_POST['submit'])){

    $record_id = $_POST['record_id'];

    $medicine_names = $_POST['medicine_name'];
    $dosages = $_POST['dosage'];
    $durations = $_POST['duration'];
    $general_instructions = $_POST['instructions'];

    // Get Appointment ID
    $getAppt = mysqli_prepare($conn,
    "SELECT appointment_id
     FROM medical_records
     WHERE record_id=?");

    mysqli_stmt_bind_param($getAppt,"i",$record_id);
    mysqli_stmt_execute($getAppt);

    $apptResult = mysqli_stmt_get_result($getAppt);
    $apptRow = mysqli_fetch_assoc($apptResult);

    $appointment_id = $apptRow['appointment_id'];

    // Save Medicines
    for($i=0;$i<count($medicine_names);$i++){

        if(trim($medicine_names[$i])==""){
            continue;
        }

        $stmt2 = mysqli_prepare($conn,
        "INSERT INTO prescriptions
        (record_id, medicine_name, dosage, duration, instructions)
        VALUES (?,?,?,?,?)");

        mysqli_stmt_bind_param(
            $stmt2,
            "issss",
            $record_id,
            $medicine_names[$i],
            $dosages[$i],
            $durations[$i],
            $general_instructions
        );

        mysqli_stmt_execute($stmt2);
    }

    // Update Appointment Status
    if(!empty($appointment_id)){
        $update = mysqli_prepare($conn,
        "UPDATE appointments
         SET status='Completed'
         WHERE appointment_id=?");
        mysqli_stmt_bind_param($update,"i",$appointment_id);
        mysqli_stmt_execute($update);
    }
    header("Location: dashboard.php");
    exit();
}

$search = isset($_GET['search']) ? "%" . $_GET['search'] . "%" : "%";
$stmt3 = mysqli_prepare($conn,
"SELECT
medical_records.record_id,
medical_records.diagnosis,
medical_records.symptoms,
medical_records.visit_date,
patients.full_name
FROM medical_records
JOIN patients
ON medical_records.patient_id=patients.patient_id
WHERE medical_records.doctor_id=?
AND
(
patients.full_name LIKE ?
OR medical_records.diagnosis LIKE ?
)
ORDER BY medical_records.record_id DESC");
mysqli_stmt_bind_param(
$stmt3,
"iss",
$doctor_id,
$search,
$search
);
mysqli_stmt_execute($stmt3);
$records_result = mysqli_stmt_get_result($stmt3);

$selected_record = null;
if(isset($_GET['record_id'])){
    $rid = $_GET['record_id'];
    $stmt4 = mysqli_prepare($conn,
    "SELECT
    medical_records.record_id,
    medical_records.diagnosis,
    medical_records.symptoms,
    medical_records.visit_date,
    patients.full_name
    FROM medical_records
    JOIN patients
    ON medical_records.patient_id=patients.patient_id
    WHERE medical_records.record_id=?
    AND medical_records.doctor_id=?");
    mysqli_stmt_bind_param(
    $stmt4,
    "ii",
    $rid,
    $doctor_id
    );
    mysqli_stmt_execute($stmt4);
    $res4 = mysqli_stmt_get_result($stmt4);
   $selected_record = mysqli_fetch_assoc($res4);
}
?>
<?php include "../includes/header.php"; ?>
<link rel="stylesheet" href="../assets/css/add_prescription.css">
<?php include "../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="page-header">
        <h2>Add Prescription</h2>
        <p>Select a patient's medical record below, then add the prescription.</p>
    </div>

    <div class="record-select-card">
        <div class="card-header"><h3><i class="fas fa-file-medical"></i> Select Medical Record</h3></div>
        <form method="GET" class="search-bar">
            <input type="text" name="search" placeholder="Search by patient name or diagnosis..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <button type="submit"><i class="fas fa-search"></i> Search</button>
        </form>
        <div class="table-responsive">
            <table class="record-table">
                <thead>
                    <tr><th>Patient</th><th>Visit Date</th><th>Diagnosis</th><th>Symptoms</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($records_result) > 0) { ?>
                        <?php while($r = mysqli_fetch_assoc($records_result)) { ?>
                        <tr <?php if($selected_record && $selected_record['record_id'] == $r['record_id']) echo 'class="row-selected"'; ?>>
                            <td><?php echo $r['full_name']; ?></td>
                            <td><?php echo date("d M Y", strtotime($r['visit_date'])); ?></td>
                            <td><?php echo $r['diagnosis']; ?></td>
                            <td><?php echo $r['symptoms']; ?></td>
                            <td><a href="add_prescription.php?record_id=<?php echo $r['record_id']; ?>" class="select-btn"><i class="fas fa-check"></i> Select</a></td>
                        </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr><td colspan="5" class="no-data">No records found.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if($selected_record) { ?>
    <div class="prescription-layout">
        <div class="prescription-card">
            <div class="prescription-header">
                <div class="prescription-title">
                    <div class="prescription-icon"><i class="fas fa-prescription-bottle-medical"></i></div>
                    <div>
                        <h3>Prescription for <?php echo $selected_record['full_name']; ?></h3>
                        <p>Diagnosis: <?php echo $selected_record['diagnosis']; ?> | Symptoms: <?php echo $selected_record['symptoms']; ?> | Visit Date: <?php echo date("d M Y", strtotime($selected_record['visit_date'])); ?></p>
                    </div>
                </div>
            </div>
            <form action="add_prescription.php" method="POST" id="prescriptionForm">
                <input type="hidden" name="record_id" value="<?php echo $selected_record['record_id']; ?>">
                <div class="prescription-body">
                    <h4>Medicines</h4>
                    <div id="medicineRows">
                        <div class="medicine-row">
                            <input type="text" name="medicine_name[]" placeholder="Medicine Name" class="med-name" required>
                            <input type="text" name="dosage[]" placeholder="Dosage (e.g. 1 tablet twice daily)" required>
                            <input type="text" name="duration[]" placeholder="Duration (e.g. 5 Days)" required>
                            <button type="button" class="remove-row" onclick="removeMedicineRow(this)"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    <button type="button" class="add-med-btn" onclick="addMedicineRow()"><i class="fas fa-plus"></i> Add Medicine</button>

                    <h4>General Instructions (For All Medicines)</h4>
                    <textarea name="instructions" id="generalInstructions" placeholder="e.g. Drink plenty of water. Take medicines after meals. Rest well."></textarea>

                    <div class="form-actions">
                        <button class="save-btn" type="submit" name="submit"><i class="fas fa-save"></i> Save Prescription</button>
                        <button class="clear-btn" type="reset"><i class="fas fa-rotate"></i> Clear</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="preview-card">
            <div class="preview-header"><i class="fas fa-eye"></i> <div><h3>How Patient Will See</h3><p>Prescription Preview</p></div></div>
            <p><strong>Patient:</strong> <?php echo $selected_record['full_name']; ?></p>
            <p><strong>Visit Date:</strong> <?php echo date("d M Y", strtotime($selected_record['visit_date'])); ?></p>
            <p><strong>Diagnosis:</strong> <?php echo $selected_record['diagnosis']; ?></p>
            <p><strong>Medicines:</strong></p>
            <table id="previewTable">
                <tr><th>Medicine</th><th>Dosage</th><th>Duration</th></tr>
                <tr class="preview-placeholder"><td colspan="3">Fill the form to see preview</td></tr>
            </table>
            <p style="margin-top:14px;"><strong>Instructions:</strong></p>
            <p id="previewInstructions" class="preview-instructions">—</p>
        </div>
    </div>
    <?php } ?>
</div>

<script>
function addMedicineRow() {
    const container = document.getElementById('medicineRows');
    const row = document.createElement('div');
    row.className = 'medicine-row';
    row.innerHTML = `
        <input type="text" name="medicine_name[]" placeholder="Medicine Name" class="med-name" required>
        <input type="text" name="dosage[]" placeholder="Dosage" required>
        <input type="text" name="duration[]" placeholder="Duration" required>
        <button type="button" class="remove-row" onclick="removeMedicineRow(this)"><i class="fas fa-trash"></i></button>`;
    container.appendChild(row);
    attachPreviewListeners();
}

function removeMedicineRow(btn) {
    btn.parentElement.remove();
    updatePreview();
}

function updatePreview() {
    const rows = document.querySelectorAll('.medicine-row');
    const table = document.getElementById('previewTable');
    table.innerHTML = '<tr><th>Medicine</th><th>Dosage</th><th>Duration</th></tr>';
    let hasData = false;

    rows.forEach(row => {
        const inputs = row.querySelectorAll('input');
        const name = inputs[0].value;
        const dosage = inputs[1].value;
        const duration = inputs[2].value;
        if (name.trim() !== '') {
            hasData = true;
            const tr = document.createElement('tr');
            tr.innerHTML = `<td>${name}</td><td>${dosage}</td><td>${duration}</td>`;
            table.appendChild(tr);
        }
    });

    if (!hasData) {
        table.innerHTML += '<tr class="preview-placeholder"><td colspan="3">Fill the form to see preview</td></tr>';
    }

    const instr = document.getElementById('generalInstructions').value;
    document.getElementById('previewInstructions').innerText = instr.trim() !== '' ? instr : '—';
}

function attachPreviewListeners() {
    document.querySelectorAll('#medicineRows input').forEach(input => {
        input.removeEventListener('input', updatePreview);
        input.addEventListener('input', updatePreview);
    });
}

document.addEventListener('DOMContentLoaded', function() {
    attachPreviewListeners();
    const instrBox = document.getElementById('generalInstructions');
    if (instrBox) instrBox.addEventListener('input', updatePreview);
});
</script>

<?php include "../includes/footer.php"; ?>