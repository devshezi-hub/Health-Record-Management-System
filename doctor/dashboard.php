<?php
    session_start();
    include "../config/db_connect.php";

    if(!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'doctor')) {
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

    $stmt1 = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM appointments WHERE doctor_id = ? AND status='Pending'");
    mysqli_stmt_bind_param($stmt1, "i", $doctor_id);
    mysqli_stmt_execute($stmt1);
    $result1 = mysqli_stmt_get_result($stmt1);
    $pending_count = mysqli_fetch_assoc($result1)['total'];

    $stmt2 = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM appointments WHERE doctor_id = ? AND status = 'Completed'");
    mysqli_stmt_bind_param($stmt2, "i", $doctor_id);
    mysqli_stmt_execute($stmt2);
    $result2 = mysqli_stmt_get_result($stmt2);
    $completed_count = mysqli_fetch_assoc($result2)['total'];

    $total_count = $pending_count + $completed_count;

    $stmt3 = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM appointments WHERE doctor_id = ? AND status = 'Completed' AND appt_date = CURDATE()");
    mysqli_stmt_bind_param($stmt3, "i", $doctor_id);
    mysqli_stmt_execute($stmt3);
    $result3 = mysqli_stmt_get_result($stmt3);
    $today_completed = mysqli_fetch_assoc($result3)['total'];

    $stmt4 = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM medical_records WHERE doctor_id = ?");
    mysqli_stmt_bind_param($stmt4, "i", $doctor_id);
    mysqli_stmt_execute($stmt4);
    $result4 = mysqli_stmt_get_result($stmt4);
    $total_records = mysqli_fetch_assoc($result4)['total'];

    $stmt5 = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM prescriptions
        JOIN medical_records ON prescriptions.record_id = medical_records.record_id
        WHERE medical_records.doctor_id = ?");
    mysqli_stmt_bind_param($stmt5, "i", $doctor_id);
    mysqli_stmt_execute($stmt5);
    $result5 = mysqli_stmt_get_result($stmt5);
    $total_prescriptions = mysqli_fetch_assoc($result5)['total'];

    $stmt6 = mysqli_prepare($conn, "SELECT appointments.appt_time, appointments.status, patients.full_name AS patient_name
        FROM appointments
        JOIN patients ON appointments.patient_id = patients.patient_id
        WHERE appointments.doctor_id = ? AND appointments.appt_date = CURDATE()
        ORDER BY appointments.appt_time ASC
        LIMIT 5");
    mysqli_stmt_bind_param($stmt6, "i", $doctor_id);
    mysqli_stmt_execute($stmt6);
    $todays_appts = mysqli_stmt_get_result($stmt6);
?>
<?php include "../includes/header.php"; ?>
<link rel="stylesheet" href="../assets/css/doctor_dashboard.css">
<?php include "../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="dashboard-header">
        <div class="header-left">
            <h2>Welcome, <?php echo $_SESSION['username']; ?> 👋</h2>
            <p>Here's your appointment overview</p>
        </div>
        <div class="date-widget">
            <i class="fas fa-calendar-days"></i>
            <div>
                <span class="date-day"><?php echo date("d M Y"); ?></span><br>
                <small><?php echo date("l"); ?></small>
            </div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card border-blue">
            <div class="stat-icon icon-blue"><i class="fas fa-calendar-check"></i></div>
            <div class="stat-content"><span>Total Appointments</span><h2><?php echo $total_count; ?></h2><small>All Appointments</small></div>
        </div>
        <div class="stat-card border-orange">
            <div class="stat-icon icon-orange"><i class="fas fa-clock"></i></div>
            <div class="stat-content"><span>Pending</span><h2><?php echo $pending_count; ?></h2><small>Awaiting Patients</small></div>
        </div>
        <div class="stat-card border-green">
            <div class="stat-icon icon-green"><i class="fas fa-circle-check"></i></div>
            <div class="stat-content"><span>Completed</span><h2><?php echo $completed_count; ?></h2><small>Completed Appointments</small></div>
        </div>
    </div>

    <div class="dashboard-grid">
        <div class="chart-card">
            <h3>My Appointment Status</h3>
            <canvas id="doctorChart"></canvas>
        </div>

        <div class="list-card">
            <h3>Quick Overview</h3>
            <p class="overview-sub">A summary of your current appointment load.</p>
            <div class="quick-row"><div class="quick-icon icon-orange"><i class="fas fa-clock"></i></div><p><?php echo $pending_count; ?> appointments pending</p></div>
            <div class="quick-row"><div class="quick-icon icon-green"><i class="fas fa-circle-check"></i></div><p><?php echo $completed_count; ?> appointments completed</p></div>
            <div class="quick-row"><div class="quick-icon icon-blue"><i class="fas fa-users"></i></div><p><?php echo $today_completed; ?> patients seen today</p></div>
        </div>
    </div>

    <div class="dashboard-grid">
        <div class="list-card">
            <div class="card-header"><h3><i class="fas fa-calendar-check"></i> Today's Appointments</h3></div>
            <table>
                <tr><th>Patient Name</th><th>Time</th><th>Status</th></tr>
                <?php while($t = mysqli_fetch_assoc($todays_appts)) { ?>
                <tr>
                    <td><?php echo $t['patient_name']; ?></td>
                    <td><?php echo date("h:i A", strtotime($t['appt_time'])); ?></td>
                    <td>
                        <?php if($t['status'] == 'Pending') { ?>
                            <span class="badge-pending">Pending</span>
                        <?php } else { ?>
                            <span class="badge-active"><?php echo $t['status']; ?></span>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </table>
            <a href="view_appointments.php" class="view-all-link">View all appointments →</a>
        </div>

        <div class="list-card">
            <h3><i class="fas fa-chart-bar"></i> Patient Statistics</h3>
            <div class="overview-grid">
                <div class="overview-item">
                    <div class="overview-icon icon-blue"><i class="fas fa-users"></i></div>
                    <div><span>Patients Seen Today</span><h3><?php echo $today_completed; ?></h3></div>
                </div>
                <div class="overview-item">
                    <div class="overview-icon icon-orange"><i class="fas fa-clock"></i></div>
                    <div><span>Pending Appointments</span><h3><?php echo $pending_count; ?></h3></div>
                </div>
                <div class="overview-item">
                    <div class="overview-icon icon-green"><i class="fas fa-prescription"></i></div>
                    <div><span>Prescriptions Added</span><h3><?php echo $total_prescriptions; ?></h3></div>
                </div>
                <div class="overview-item">
                    <div class="overview-icon icon-purple"><i class="fas fa-folder"></i></div>
                    <div><span>Medical Records</span><h3><?php echo $total_records; ?></h3></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById('doctorChart'), {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Completed'],
            datasets: [{ data: [<?php echo $pending_count; ?>, <?php echo $completed_count; ?>], backgroundColor: ['#F59E0B', '#10B981'], borderWidth: 0 }]
        },
        options: { plugins: { legend: { position: 'right' } }, cutout: '65%' }
    });
</script>

<?php include "../includes/footer.php"; ?>