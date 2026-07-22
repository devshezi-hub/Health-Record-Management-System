<?php
session_start();
include "../config/db_connect.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor'){
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$getDoctor = mysqli_query($conn,"SELECT doctor_id FROM doctors WHERE user_id='$user_id'");
$doctor = mysqli_fetch_assoc($getDoctor);
$doctor_id = $doctor['doctor_id'];

$search = isset($_GET['search']) ? "%" . trim($_GET['search']) . "%" : "%";

$stmt = mysqli_prepare($conn," SELECT patients.full_name, patients.contact, medical_records.diagnosis, medical_records.visit_date,
prescriptions.medicine_name, prescriptions.dosage, prescriptions.instructions
FROM prescriptions JOIN medical_records ON prescriptions.record_id = medical_records.record_id
JOIN patients ON medical_records.patient_id = patients.patient_id WHERE medical_records.doctor_id = ?
AND(patients.full_name LIKE ? OR patients.contact LIKE ? OR medical_records.diagnosis LIKE ? 
OR prescriptions.medicine_name LIKE ?) ORDER BY medical_records.visit_date DESC");

mysqli_stmt_bind_param($stmt, "issss", $doctor_id, $search, $search, $search, $search);
mysqli_stmt_execute($stmt);
$query=mysqli_stmt_get_result($stmt);
$total_records=mysqli_num_rows($query);


?>

<?php include "../includes/header.php"; ?>
<link rel="stylesheet" href="../assets/css/view_prescriptions.css">
<?php include "../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="header-row">
        <div>
            <h2>Prescription History</h2>
            <p>All prescriptions issued by you.</p>
        </div>
        <div class="total-box">
            <span>Total Records</span>
            <h3><?php echo $total_records; ?></h3>
        </div>
    </div>

    <div class="list-card">
        <form method="GET" class="search-form">
            <input type="text" name="search" placeholder="Search patient, contact, diagnosis or medicine..."
                value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <button type="submit">
                <i class="fas fa-search"></i>
                Search
            </button>
        </form>
        <table>
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Diagnosis</th>
                    <th>Medicine</th>
                    <th>Dosage</th>
                    <th>Instructions</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php if(mysqli_num_rows($query)>0){ ?>
                <?php while($row=mysqli_fetch_assoc($query)){ ?>
                <tr>
                    <td>
                        <strong><?php echo $row['full_name']; ?></strong><br>
                        <small><?php echo $row['contact']; ?></small>
                    </td>
                    <td><?php echo $row['diagnosis']; ?></td>
                    <td><?php echo $row['medicine_name']; ?></td>
                    <td><?php echo $row['dosage']; ?></td>
                    <td><?php echo $row['instructions']; ?></td>
                    <td>
                        <?php echo date("d M Y",strtotime($row['visit_date'])); ?>
                    </td>
                    <td>
                        <span class="status issued">
                            <i class="fas fa-check-circle"></i>
                            Issued
                        </span>
                    </td>
                </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="7" class="no-data">
                        <i class="fas fa-folder-open"></i><br><br>
                        No Prescription Found.
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<?php include "../includes/footer.php"; ?>