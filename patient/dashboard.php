<?php
    session_start();
    include "../config/db_connect.php";

    if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient') {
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

    $stmt1 = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM appointments WHERE patient_id = ?");
    mysqli_stmt_bind_param($stmt1, "i", $patient_id);
    mysqli_stmt_execute($stmt1);
    $result1 = mysqli_stmt_get_result($stmt1);
    $row1 = mysqli_fetch_assoc($result1);
    $total_appointments = $row1['total'];

    $stmt2 = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM medical_records WHERE patient_id = ?");
    mysqli_stmt_bind_param($stmt2, "i", $patient_id);
    mysqli_stmt_execute($stmt2);
    $result2 = mysqli_stmt_get_result($stmt2);
    $row2 = mysqli_fetch_assoc($result2);
    $total_records = $row2['total'];

    $stmt3 = mysqli_prepare($conn, "SELECT appointments.appt_date, appointments.appt_time, appointments.status, doctors.full_name AS doctor_name
        FROM appointments
        JOIN doctors ON appointments.doctor_id = doctors.doctor_id
        WHERE appointments.patient_id = ?
        ORDER BY appointments.appointment_id DESC
        LIMIT 5");
    mysqli_stmt_bind_param($stmt3, "i", $patient_id);
    mysqli_stmt_execute($stmt3);
    $recent_appts = mysqli_stmt_get_result($stmt3);

    $stmt4 = mysqli_prepare($conn, "SELECT medical_records.diagnosis, medical_records.visit_date, doctors.full_name AS doctor_name
        FROM medical_records
        JOIN doctors ON medical_records.doctor_id = doctors.doctor_id
        WHERE medical_records.patient_id = ?
        ORDER BY medical_records.record_id DESC
        LIMIT 5");
    mysqli_stmt_bind_param($stmt4, "i", $patient_id);
    mysqli_stmt_execute($stmt4);
    $recent_records = mysqli_stmt_get_result($stmt4);

?>

<?php include "../includes/header.php"; ?>
<link rel="stylesheet" href="../assets/css/patient_dashboard.css">
<?php include "../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="page-header">
        <h2>Welcome, <?php echo $_SESSION['username']; ?></h2>
        <p>Here's your health summary</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card border-blue">
            <div class="stat-icon icon-blue"><i class="fas fa-calendar-check"></i></div>
            <div>
                <p class="label">Total Appointments</p>
                <p class="value"><?php echo $total_appointments; ?></p>
            </div>
        </div>
        <div class="stat-card border-green">
            <div class="stat-icon icon-green"><i class="fas fa-file-medical"></i></div>
            <div>
                <p class="label">Medical Records</p>
                <p class="value"><?php echo $total_records; ?></p>
            </div>
        </div>
    </div>

    <div class="list-card">
        <h3>Recent Appointments</h3>
        <table>
            <tr><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th></tr>
            <?php while($a = mysqli_fetch_assoc($recent_appts)) { ?>
            <tr>
                <td><?php echo $a['doctor_name']; ?></td>
                <td><?php echo $a['appt_date']; ?></td>
                <td><?php echo $a['appt_time']; ?></td>
                <td><?php echo $a['status']; ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
    <div class="list-card" style="margin-top:16px;">
        <h3>My Medical Records</h3>
        <table>
            <tr><th>Doctor</th><th>Diagnosis</th><th>Visit Date</th></tr>
            <?php while($r = mysqli_fetch_assoc($recent_records)) { ?>
            <tr>
                <td><?php echo $r['doctor_name']; ?></td>
                <td><?php echo $r['diagnosis']; ?></td>
                <td><?php echo $r['visit_date']; ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

<?php include "../includes/footer.php"; ?>