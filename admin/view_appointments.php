<?php 
    session_start();
    include "../config/db_connect.php";

    if(!isset($_SESSION['user_id']) || ($_SESSION['role']) != 'admin') {
        header("Location: ../index.php");
        exit();
    }

   $appointments = mysqli_query($conn, "SELECT appointments.appointment_id, appointments.appt_date,
     appointments.appt_time, appointments.status, patients.full_name
      AS patient_name, doctors.full_name AS doctor_name
    FROM appointments
    JOIN patients ON appointments.patient_id = patients.patient_id
    JOIN doctors ON appointments.doctor_id = doctors.doctor_id");

    $search = isset($_GET['search']) ? "%" . $_GET['search'] . "%" : "%";
    $stmt = mysqli_prepare($conn, "SELECT appointments.appointment_id, appointments.appt_date, appointments.appt_time, appointments.status, patients.full_name 
AS patient_name, doctors.full_name AS doctor_name
FROM appointments
JOIN patients ON appointments.patient_id = patients.patient_id
JOIN doctors ON appointments.doctor_id = doctors.doctor_id
WHERE patients.full_name LIKE ?
OR doctors.full_name LIKE ?
OR appointments.appt_date LIKE ?
OR appointments.status LIKE ?");
mysqli_stmt_bind_param($stmt, "ssss", $search, $search, $search, $search);
mysqli_stmt_execute($stmt);
$appointments = mysqli_stmt_get_result($stmt);



?>

<?php include "../includes/header.php"; ?>
<link rel="stylesheet" href="../assets/css/admin_view_appointments.css">
<?php include "../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="page-header-row">
        <div class="page-header">
            <h2>All Appointments</h2>
            <p>View all appointments booked in the system.</p>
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
                    <p>All patient appointments are listed below.</p>
                </div>
            </div>
        </div>
        <div class="search-bar">
    <form method="GET" class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Search by patient, doctor, date or status..."
            value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">

        <button type="submit">
            <i class="fas fa-search"></i>
            Search
        </button>
    </form>
</div>
        <div class="table-responsive">
            <table class="appointment-table">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(mysqli_num_rows($appointments) > 0){ ?>
                    <?php while($a = mysqli_fetch_assoc($appointments)){ ?>
                    <tr>
                        <td><?php echo $a['patient_name']; ?></td>
                        <td><?php echo $a['doctor_name']; ?></td>
                        <td>
                            <?php echo date("d M Y", strtotime($a['appt_date'])); ?>
                        </td>
                        <td>
                            <?php echo date("h:i A", strtotime($a['appt_time'])); ?>
                        </td>
                        <td>
                            <?php if($a['status']=="Pending"){ ?>
                                <span class="badge pending">
                                    Pending
                                </span>
                            <?php } else { ?>
                                <span class="badge completed">
                                    <?php echo $a['status']; ?>
                                </span>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="5" class="no-data">
                            No appointments found.
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="pagination">
            <button disabled>Previous</button>
            <button class="active">1</button>
            <button disabled>Next</button>
        </div>
    </div>
</div>
<?php include "../includes/footer.php"; ?>