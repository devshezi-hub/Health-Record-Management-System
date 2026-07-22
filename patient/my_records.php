<?php
    session_start();
    include "../config/db_connect.php";

    if(!isset($_SESSION['user_id']) || ($_SESSION['role']) != 'patient') {
        header("Location: ../index.php");
        exit();
    }

    $user_id = $_SESSION['user_id'];
    $stmt = mysqli_prepare($conn, "SELECT patient_id FROM patients WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    $patient_id = $row['patient_id'];

    $stmt2 = mysqli_prepare($conn, "SELECT medical_records.record_id, medical_records.diagnosis, medical_records.symptoms, medical_records.notes, medical_records.visit_date, doctors.full_name
        FROM medical_records
        JOIN doctors ON medical_records.doctor_id = doctors.doctor_id
        WHERE medical_records.patient_id = ?
        ORDER BY medical_records.record_id DESC");
    mysqli_stmt_bind_param($stmt2, "i", $patient_id);
    mysqli_stmt_execute($stmt2);
    $records = mysqli_stmt_get_result($stmt2);
?>
<?php include "../includes/header.php"; ?>
<link rel="stylesheet" href="../assets/css/patient_dashboard.css">
<link rel="stylesheet" href="../assets/css/my_medical_records.css">
<?php include "../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="page-header-row">
        <div class="page-header">
            <h2>My Medical Records</h2>
            <p>View your complete medical history and diagnosis details.</p>
        </div>
        <a href="javascript:window.print()" class="download-btn">
            <i class="fas fa-print"></i>
            Download / Print
        </a>
    </div>

    <?php while($record = mysqli_fetch_assoc($records)) { ?>
    <div class="record-card">
        <div class="record-card-header">
            <div class="record-title">
                <div class="record-icon">
                    <i class="fas fa-file-medical"></i>
                </div>
                <div>
                    <h3>Medical Record</h3>
                    <p>Your healthcare information</p>
                </div>
            </div>
            <span class="record-badge">
                <i class="fas fa-circle-check"></i>
                Verified
            </span>
        </div>
        <div class="record-body">
            <div class="record-field">
                <label>
                    <i class="fas fa-user-doctor"></i>
                    Doctor Name
                </label>
                <div class="field-box">
                    <?php echo $record['full_name']; ?>
                </div>
            </div>
            <div class="record-field">
                <label>
                    <i class="fas fa-calendar-days"></i>
                    Visit Date
                </label>
                <div class="field-box">
                    <?php echo date("d M Y", strtotime($record['visit_date'])); ?>
                </div>
            </div>
            <div class="record-field full-width">
                <label>
                    <i class="fas fa-notes-medical"></i>
                    Symptoms
                </label>
                <div class="field-box">
                    <?php echo $record['symptoms']; ?>
                </div>
            </div>
            <div class="record-field full-width">
                <label>
                    <i class="fas fa-stethoscope"></i>
                    Diagnosis
                </label>
                <div class="field-box">
                    <?php echo $record['diagnosis']; ?>
                </div>
            </div>
            <?php if(!empty($record['notes'])) { ?>
            <div class="record-field full-width">
                <label>
                    <i class="fas fa-clipboard"></i>
                    Additional Notes
                </label>
                <div class="field-box">
                    <?php echo $record['notes']; ?>
                </div>
            </div>
            <?php } ?>

            <?php
                $stmt3 = mysqli_prepare($conn, "SELECT medicine_name, dosage, instructions FROM prescriptions WHERE record_id = ?");
                mysqli_stmt_bind_param($stmt3, "i", $record['record_id']);
                mysqli_stmt_execute($stmt3);
                $prescriptions = mysqli_stmt_get_result($stmt3);

                if(mysqli_num_rows($prescriptions) > 0) {
            ?>
            <div class="record-field full-width">
                <label>
                    <i class="fas fa-prescription-bottle-medical"></i>
                    Prescribed Medicines
                </label>
                <div class="field-box">
                    <?php while($p = mysqli_fetch_assoc($prescriptions)) { ?>
                        <div class="medicine-item">
                            <strong><?php echo $p['medicine_name']; ?></strong> — <?php echo $p['dosage']; ?>
                            <?php if(!empty($p['instructions'])) { ?>
                                <br><small><?php echo $p['instructions']; ?></small>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
    <?php } ?>

</div>

<?php include "../includes/footer.php"; ?>