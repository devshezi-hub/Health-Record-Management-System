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

    $stmt2 = mysqli_prepare ($conn, "SELECT appointments.appt_date, appointments.appt_time, appointments.status, doctors.full_name
    FROM appointments 
    JOIN doctors ON appointments.doctor_id = doctors.doctor_id
    WHERE appointments.patient_id = ?");
    mysqli_stmt_bind_param($stmt2, "i", $patient_id);
    mysqli_stmt_execute($stmt2);
    $appointments = mysqli_stmt_get_result($stmt2);

?>

<?php include "../includes/header.php"; ?>
<link rel="stylesheet" href="../assets/css/patient_appointments.css">
<?php include "../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="page-header-row">
        <div class="page-header">
            <h2>My Appointments</h2>
            <p>View your upcoming and previous appointments.</p>
        </div>
        <div class="appointment-count">
            <div class="count-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div>
                <span>Total Appointments</span>
                <h3><?php echo mysqli_num_rows($appointments); ?></h3>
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
                    <p>Your appointment history.</p>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="appointment-table">
                <thead>
                    <tr>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(mysqli_num_rows($appointments)>0){ ?>
                    <?php while($appt=mysqli_fetch_assoc($appointments)){ ?>
                    <tr>
                        <td><?php echo $appt['full_name']; ?></td>
                        <td>
                            <?php echo date("d M Y",strtotime($appt['appt_date'])); ?>
                        </td>
                        <td>
                            <?php echo date("h:i A",strtotime($appt['appt_time'])); ?>
                        </td>
                        <td>
                            <?php if($appt['status']=="Pending"){ ?>
                                <span class="badge pending">
                                    Pending
                                </span>
                            <?php }else{ ?>
                                <span class="badge completed">
                                    <?php echo $appt['status']; ?>
                                </span>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php } ?>
                <?php }else{ ?>
                    <tr>
                        <td colspan="4" class="no-data">
                            No appointments found.
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
