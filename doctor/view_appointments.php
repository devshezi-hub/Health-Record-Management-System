<?php
    session_start();
    include "../config/db_connect.php";

    if(!isset($_SESSION['user_id']) || ($_SESSION['role']) != 'doctor') {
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

    if(isset($_GET['complete'])) {
        $appt_id = $_GET['complete'];
        $update = mysqli_prepare($conn, "UPDATE appointments SET status = 'Completed' WHERE appointment_id = ? AND doctor_id = ?");
        mysqli_stmt_bind_param($update, "ii", $appt_id, $doctor_id);
        mysqli_stmt_execute($update);
        header("Location: view_appointments.php");
        exit();
    }

   $stmt2 = mysqli_prepare($conn, "SELECT appointments.appointment_id, appointments.appt_date, appointments.appt_time, appointments.status, patients.full_name
   FROM appointments
   JOIN patients ON appointments.patient_id = patients.patient_id
   WHERE appointments.doctor_id = ?");
   mysqli_stmt_bind_param($stmt2, "i", $doctor_id);
   mysqli_stmt_execute($stmt2);
   $appointments = mysqli_stmt_get_result($stmt2);

   $total_appointments = mysqli_num_rows($appointments);
    mysqli_data_seek($appointments, 0);
    $pending = 0;
    $completed = 0;

    while($row = mysqli_fetch_assoc($appointments)){
        if($row['status'] == "Pending"){
            $pending++;
        }else{
            $completed++;
        }
    }
    mysqli_data_seek($appointments, 0);

?>

<?php include "../includes/header.php"; ?>
<link rel="stylesheet" href="../assets/css/view_appointments.css">
<?php include "../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="page-header-row">
        <div class="page-header">
            <h2>My Appointments</h2>
            <p>View all appointments assigned to you.</p>
        </div>
        <div class="summary-row">
            <div class="summary-box">
                <h3><?php echo $total_appointments; ?></h3>
                <span>Total</span>
            </div>
            <div class="summary-box pending">
                <h3><?php echo $pending; ?></h3>
                <span>Pending</span>
            </div>
            <div class="summary-box completed">
                <h3><?php echo $completed; ?></h3>
                <span>Completed</span>
            </div>
        </div>
    </div>
    <div class="appointment-card">
        <div class="card-header">
            <div class="card-title">
                <div class="card-icon">
                    <i class="fas fa-calendar-days"></i>
                </div>
                <div>
                    <h3>Appointment List</h3>
                    <p>All patient appointments assigned to you.</p>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="appointment-table">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
<?php if(mysqli_num_rows($appointments) > 0){ ?>
    <?php while($appt = mysqli_fetch_assoc($appointments)){ ?>
    <tr>
        <td><?php echo $appt['full_name']; ?></td>
        <td><?php echo date("d M Y", strtotime($appt['appt_date'])); ?></td>
        <td><?php echo date("h:i A", strtotime($appt['appt_time'])); ?></td>
        <td>
            <?php if($appt['status']=="Pending"){ ?>
                <span class="badge pending">Pending</span>
            <?php } else { ?>
                <span class="badge completed"><?php echo $appt['status']; ?></span>
            <?php } ?>
        </td>
        <td>
            <?php if($appt['status']=="Pending"){ ?>
                <a href="view_appointments.php?complete=<?php echo $appt['appointment_id']; ?>" style="font-size:12px;color:#073B47;text-decoration:underline;">Mark Completed</a>
            <?php } else { ?>
                <span style="font-size:12px;color:#999;">—</span>
            <?php } ?>
        </td>
    </tr>
    <?php } ?>
<?php } else { ?>
<tr>
    <td colspan="5" class="no-data">No appointments found.</td>
</tr>
<?php } ?>
</tbody>
            </table>
        </div>
    </div>
</div>
<?php include "../includes/footer.php"; ?>