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

$search = isset($_GET['search']) ? "%" . $_GET['search'] . "%" : "%";
$stmt3 = mysqli_prepare($conn, "SELECT * FROM patients WHERE full_name LIKE ? ORDER BY full_name ASC");
mysqli_stmt_bind_param($stmt3, "s", $search);
mysqli_stmt_execute($stmt3);
$patients = mysqli_stmt_get_result($stmt3);

if (isset($_POST['submit'])) {
    $patient_id = $_POST['patient_id'];
    $visit_date = $_POST['visit_date'];
    $symptoms = $_POST['symptoms'];
    $diagnosis = $_POST['diagnosis'];
    $blood_pressure = $_POST['blood_pressure'];
    $temperature = $_POST['temperature'];
    $weight = $_POST['weight'];
    $notes = $_POST['notes'];

    $stmt2 = mysqli_prepare($conn,
        "INSERT INTO medical_records
        (patient_id, doctor_id, diagnosis, symptoms, blood_pressure, temperature, weight, notes, visit_date)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt2,"iisssssss",
        $patient_id, $doctor_id, $diagnosis, $symptoms, $blood_pressure, $temperature, $weight, $notes, $visit_date);
    mysqli_stmt_execute($stmt2);
    header("Location: add_prescription.php");
    exit();
}
?>

<?php include "../includes/header.php"; ?>
<link rel="stylesheet" href="../assets/css/add_record.css">
<?php include "../includes/sidebar.php"; ?>

<div class="main-content">

    <div class="page-header">
        <h2>Add Medical Record</h2>
        <p>Fill in the details below to add a new medical record for the patient.</p>
    </div>

    <form action="add_record.php" method="POST">

        <div class="record-form-card">

            <div class="record-header">
                <div class="record-title">

                    <div class="record-icon">
                        <i class="fas fa-file-medical"></i>
                    </div>

                    <div>
                        <h3>Record Information</h3>
                        <p>Enter patient medical record details</p>
                    </div>

                </div>
            </div>

            <div class="record-body">

                <div class="form-grid">

                    <div class="form-group">
                        <label>Search Patient</label>

                        <div class="patient-search-form">
                            <input
                                type="text"
                                id="patientSearch"
                                placeholder="Search patient...">

                            <button type="button">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Patient Name</label>

                        <select name="patient_id" id="patientSelect" required>

                            <option value="">Select Patient</option>

                            <?php
                            mysqli_data_seek($patients,0);
                            while($p=mysqli_fetch_assoc($patients)){
                            ?>

                            <option value="<?php echo $p['patient_id']; ?>">
                                <?php echo $p['full_name']; ?>
                            </option>

                            <?php } ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label>Visit Date</label>
                        <input type="date" name="visit_date" required>
                    </div>

                    <div class="form-group">
                        <label>Symptoms</label>
                        <textarea name="symptoms" placeholder="Enter patient symptoms..." required></textarea>
                    </div>

                    <div class="form-group">
                        <label>Diagnosis</label>
                        <textarea name="diagnosis" placeholder="Enter patient diagnosis..." required></textarea>
                    </div>

                    <!--
                    <div class="form-group">
                        <label>Blood Pressure</label>
                        <input type="text" name="blood_pressure" placeholder="120/80">
                    </div>

                    <div class="form-group">
                        <label>Temperature</label>
                        <input type="text" name="temperature" placeholder="98.6 °F">
                    </div>

                    <div class="form-group">
                        <label>Weight</label>
                        <input type="text" name="weight" placeholder="70 kg">
                    </div>
                    -->

                    <div class="form-group">
                        <label>Additional Notes</label>
                        <textarea name="notes" placeholder="Write additional notes..."></textarea>
                    </div>

                </div>

            </div>

            <div class="form-actions">
                <button class="save-btn" type="submit" name="submit">
                    <i class="fas fa-save"></i>
                    Save Medical Record
                </button>
            </div>

        </div>

    </form>

</div>

<script>
const patientSearch = document.getElementById("patientSearch");
const patientSelect = document.getElementById("patientSelect");

patientSearch.addEventListener("keyup", function () {

    let filter = this.value.toLowerCase();

    for (let option of patientSelect.options) {

        if (option.text.toLowerCase().includes(filter) || option.value == "") {
            option.style.display = "";
        } else {
            option.style.display = "none";
        }

    }

});
</script>

<?php include "../includes/footer.php"; ?>