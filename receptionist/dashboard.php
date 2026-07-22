<?php
session_start();
include "../config/db_connect.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'receptionist') {
    header("Location: ../index.php");
    exit();
}

$result1 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM patients");
$row1 = mysqli_fetch_assoc($result1);
$total_patients = $row1['total'];

$result2 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM appointments WHERE appt_date = CURDATE()");
$row2 = mysqli_fetch_assoc($result2);
$today_appointments = $row2['total'];

$result3 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM appointments WHERE status = 'Pending'");
$row3 = mysqli_fetch_assoc($result3);
$pending_count = $row3['total'];

$result4 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM appointments WHERE status = 'Completed'");
$row4 = mysqli_fetch_assoc($result4);
$completed_count = $row4['total'];

$result5 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM doctors");
$row5 = mysqli_fetch_assoc($result5);
$total_doctors = $row5['total'];

$morning = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM appointments WHERE appt_time BETWEEN '06:00:00' AND '11:59:59'"))['total'];
$afternoon = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM appointments WHERE appt_time BETWEEN '12:00:00' AND '16:59:59'"))['total'];
$evening = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM appointments WHERE appt_time >= '17:00:00'"))['total'];

$recent_patients = mysqli_query($conn, "SELECT full_name, gender FROM patients ORDER BY patient_id DESC LIMIT 5");

$upcoming = mysqli_query($conn, "SELECT appointments.appt_date, appointments.appt_time, appointments.status, patients.full_name AS patient_name, doctors.full_name AS doctor_name
    FROM appointments
    JOIN patients ON appointments.patient_id = patients.patient_id
    JOIN doctors ON appointments.doctor_id = doctors.doctor_id
    WHERE appointments.appt_date >= CURDATE()
    ORDER BY appointments.appt_date ASC, appointments.appt_time ASC
    LIMIT 5");
?>
<?php include "../includes/header.php"; ?>
<link rel="stylesheet" href="../assets/css/receptionist_dashboard.css">
<?php include "../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="dashboard-header">
        <div class="header-left">
            <h2>Welcome, <?php echo $_SESSION['username']; ?> 👋</h2>
            <p>Here's what's happening at the front desk today.</p>
        </div>
        <div class="header-right">
            <div class="date-widget">
                <i class="fas fa-calendar-days"></i>
                <div>
                    <span class="date-day"><?php echo date("d M Y"); ?></span><br>
                    <small><?php echo date("l"); ?></small>
                </div>
            </div>
        </div>
    </div>

    <div class="quick-actions">
        <a href="add_patient.php" class="action-btn"><i class="fas fa-user-plus"></i><span>Add Patient</span></a>
        <a href="book_appointment.php" class="action-btn"><i class="fas fa-calendar-plus"></i><span>Book Appointment</span></a>
        <a href="manage_appointments.php" class="action-btn"><i class="fas fa-list-check"></i><span>Manage Appointments</span></a>
        <a href="../admin/manage_doctors.php" class="action-btn outline-btn"><i class="fas fa-user-doctor"></i><span>View Doctors</span></a>
    </div>

    <div class="stats-grid">
        <div class="stat-card border-blue">
            <div class="stat-icon icon-blue"><i class="fas fa-user-injured"></i></div>
            <div class="stat-content">
                <span>Total Patients</span>
                <h2><?php echo $total_patients; ?></h2>
                <small>Registered Patients</small>
            </div>
        </div>
        <div class="stat-card border-orange">
            <div class="stat-icon icon-orange"><i class="fas fa-calendar-day"></i></div>
            <div class="stat-content">
                <span>Today's Appointments</span>
                <h2><?php echo $today_appointments; ?></h2>
                <small>Today's Schedule</small>
            </div>
        </div>
        <div class="stat-card border-green">
            <div class="stat-icon icon-green"><i class="fas fa-circle-check"></i></div>
            <div class="stat-content">
                <span>Completed</span>
                <h2><?php echo $completed_count; ?></h2>
                <small>Appointments</small>
            </div>
        </div>
        <div class="stat-card border-yellow">
            <div class="stat-icon icon-yellow"><i class="fas fa-clock"></i></div>
            <div class="stat-content">
                <span>Pending</span>
                <h2><?php echo $pending_count; ?></h2>
                <small>Waiting Approval</small>
            </div>
        </div>
        <div class="stat-card border-purple">
            <div class="stat-icon icon-purple"><i class="fas fa-user-doctor"></i></div>
            <div class="stat-content">
                <span>Total Doctors</span>
                <h2><?php echo $total_doctors; ?></h2>
                <small>Medical Staff</small>
            </div>
        </div>
    </div>

    <div class="chart-grid">
        <div class="chart-card">
            <div class="card-header"><h3><i class="fas fa-chart-pie"></i> Appointment Status</h3></div>
            <canvas id="statusChart"></canvas>
        </div>
        <div class="chart-card">
            <div class="card-header"><h3><i class="fas fa-chart-column"></i> Appointment Timeline</h3></div>
            <canvas id="scheduleChart"></canvas>
        </div>
    </div>

    <div class="dashboard-grid">
        <div class="list-card">
            <div class="card-header">
                <h3><i class="fas fa-user-group"></i> Recent Patients</h3>
                <a href="add_patient.php">View All</a>
            </div>
            <?php while($p = mysqli_fetch_assoc($recent_patients)) { ?>
            <div class="patient-item">
                <div class="patient-icon"><i class="fas fa-user"></i></div>
                <div class="patient-info">
                    <h4><?php echo $p['full_name']; ?></h4>
                    <small><?php echo $p['gender']; ?></small>
                </div>
            </div>
            <?php } ?>
        </div>

        <div class="list-card">
            <div class="card-header">
                <h3><i class="fas fa-calendar-check"></i> Upcoming Appointments</h3>
                <a href="manage_appointments.php">View All</a>
            </div>
            <table>
                <thead>
                    <tr><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php while($u = mysqli_fetch_assoc($upcoming)) { ?>
                    <tr>
                        <td><?php echo $u['patient_name']; ?></td>
                        <td><?php echo $u['doctor_name']; ?></td>
                        <td><?php echo date("d M", strtotime($u['appt_date'])); ?></td>
                        <td><?php echo date("h:i A", strtotime($u['appt_time'])); ?></td>
                        <td>
                            <?php if($u['status'] == 'Pending') { ?>
                                <span class="badge-pending">Pending</span>
                            <?php } else { ?>
                                <span class="badge-active"><?php echo $u['status']; ?></span>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const statusChart = document.getElementById('statusChart');
    new Chart(statusChart, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Completed'],
            datasets: [{
                data: [<?php echo $pending_count; ?>, <?php echo $completed_count; ?>],
                backgroundColor: ['#F59E0B', '#10B981'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'right' } },
            cutout: '65%'
        }
    });

    const scheduleChart = document.getElementById('scheduleChart');
    new Chart(scheduleChart, {
        type: 'bar',
        data: {
            labels: ['Morning', 'Afternoon', 'Evening'],
            datasets: [{
                label: 'Appointments',
                data: [<?php echo $morning; ?>, <?php echo $afternoon; ?>, <?php echo $evening; ?>],
                backgroundColor: ['#3B82F6', '#10B981', '#F59E0B'],
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
</script>

<?php include "../includes/footer.php"; ?>