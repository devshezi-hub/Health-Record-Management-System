<?php
session_start();
include "../config/db_connect.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$result1 = mysqli_query($conn, "SELECT COUNT(*) total FROM patients");
$total_patients = mysqli_fetch_assoc($result1)['total'];

$result2 = mysqli_query($conn, "SELECT COUNT(*) total FROM appointments");
$total_appointments = mysqli_fetch_assoc($result2)['total'];

$result3 = mysqli_query($conn, "SELECT COUNT(*) total FROM appointments WHERE status = 'Pending'");
$pending_count = mysqli_fetch_assoc($result3)['total'];

$result4 = mysqli_query($conn, "SELECT COUNT(*) total FROM appointments WHERE status = 'Completed'");
$completed_count = mysqli_fetch_assoc($result4)['total'];

$result5 = mysqli_query($conn, "SELECT MONTH(appt_date) AS month_num, COUNT(*) AS total FROM appointments GROUP BY MONTH(appt_date)");
$months = [];
$counts = [];
while($row5 = mysqli_fetch_assoc($result5)) {
    $months[] = $row5['month_num'];
    $counts[] = $row5['total'];
}

$result6 = mysqli_query($conn, "SELECT COUNT(*) total FROM doctors");
$total_doctors = mysqli_fetch_assoc($result6)['total'];

$result7 = mysqli_query($conn, "SELECT COUNT(*) total FROM users");
$total_users = mysqli_fetch_assoc($result7)['total'];

$result8 = mysqli_query($conn, "SELECT COUNT(*) total FROM medical_records");
$total_records = mysqli_fetch_assoc($result8)['total'];

$today_patients = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM patients"))['total'];
$today_appts = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM appointments WHERE appt_date = CURDATE()"))['total'];

$doctors_list = mysqli_query($conn, "SELECT * FROM doctors LIMIT 5");

$recent_appointments = mysqli_query($conn, "SELECT appointments.appt_date, appointments.appt_time, appointments.status, patients.full_name AS patient_name, doctors.full_name AS doctor_name
    FROM appointments
    JOIN patients ON appointments.patient_id = patients.patient_id
    JOIN doctors ON appointments.doctor_id = doctors.doctor_id
    ORDER BY appointments.appointment_id DESC
    LIMIT 5");

$recent_users = mysqli_query($conn, "SELECT username, role, created_at FROM users ORDER BY user_id DESC LIMIT 5");
?>
<?php include "../includes/header.php"; ?>
<link rel="stylesheet" href="../assets/css/admin_dashboard.css">
<?php include "../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="dashboard-header">
        <div class="header-left">
            <h2>Welcome, <?php echo $_SESSION['username']; ?> 👋</h2>
            <p>Here's what's happening today</p>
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
            <div class="stat-icon icon-blue"><i class="fas fa-user-injured"></i></div>
            <div class="stat-content"><span>Total Patients</span><h2><?php echo $total_patients; ?></h2><small>All Registered Patients</small></div>
        </div>
        <div class="stat-card border-green">
            <div class="stat-icon icon-green"><i class="fas fa-user-doctor"></i></div>
            <div class="stat-content"><span>Total Doctors</span><h2><?php echo $total_doctors; ?></h2><small>Medical Staff</small></div>
        </div>
        <div class="stat-card border-purple">
            <div class="stat-icon icon-purple"><i class="fas fa-users"></i></div>
            <div class="stat-content"><span>Total Users</span><h2><?php echo $total_users; ?></h2><small>System Users</small></div>
        </div>
        <div class="stat-card border-teal">
            <div class="stat-icon icon-teal"><i class="fas fa-calendar-check"></i></div>
            <div class="stat-content"><span>Total Appointments</span><h2><?php echo $total_appointments; ?></h2><small>All Appointments</small></div>
        </div>
        <div class="stat-card border-orange">
            <div class="stat-icon icon-orange"><i class="fas fa-clock"></i></div>
            <div class="stat-content"><span>Pending</span><h2><?php echo $pending_count; ?></h2><small>Awaiting Approval</small></div>
        </div>
        <div class="stat-card border-emerald">
            <div class="stat-icon icon-emerald"><i class="fas fa-circle-check"></i></div>
            <div class="stat-content"><span>Completed</span><h2><?php echo $completed_count; ?></h2><small>Completed Appointments</small></div>
        </div>
    </div>

    <div class="chart-grid">
        <div class="chart-card">
            <h3>Appointment Status</h3>
            <canvas id="statusChart"></canvas>
        </div>
        <div class="chart-card">
            <h3>Appointments By Month</h3>
            <canvas id="monthChart"></canvas>
        </div>
    </div>

    <div class="dashboard-grid">
        <div class="list-card">
            <div class="card-header"><h3>Medical Staff</h3><a href="manage_doctors.php">View all doctors →</a></div>
            <table>
                <tr><th>Name</th><th>Specialization</th><th>Contact</th><th>Status</th></tr>
                <?php while($d = mysqli_fetch_assoc($doctors_list)) { ?>
                <tr>
                    <td><?php echo $d['full_name']; ?></td>
                    <td><?php echo $d['specialization']; ?></td>
                    <td><?php echo $d['contact']; ?></td>
                    <td><span class="badge-active">Active</span></td>
                </tr>
                <?php } ?>
            </table>
        </div>

        <div class="list-card">
            <div class="card-header"><h3>Recent Appointments</h3><a href="view_appointments.php">View all appointments →</a></div>
            <table>
                <tr><th>Patient</th><th>Doctor</th><th>Status</th></tr>
                <?php while($a = mysqli_fetch_assoc($recent_appointments)) { ?>
                <tr>
                    <td><?php echo $a['patient_name']; ?></td>
                    <td><?php echo $a['doctor_name']; ?></td>
                    <td>
                        <?php if($a['status'] == 'Pending') { ?>
                            <span class="badge-pending">Pending</span>
                        <?php } else { ?>
                            <span class="badge-active"><?php echo $a['status']; ?></span>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>

    <div class="dashboard-grid">
        <div class="list-card">
            <div class="card-header"><h3>Recent Users</h3><a href="manage_users.php">View all users →</a></div>
            <table>
                <tr><th>Name</th><th>Role</th><th>Joined</th></tr>
                <?php while($u = mysqli_fetch_assoc($recent_users)) { ?>
                <tr>
                    <td><?php echo $u['username']; ?></td>
                    <td><?php echo ucfirst($u['role']); ?></td>
                    <td><?php echo date("d M Y", strtotime($u['created_at'])); ?></td>
                </tr>
                <?php } ?>
            </table>
        </div>

        <div class="list-card">
            <h3>System Overview</h3>
            <div class="overview-grid">
                <div class="overview-item">
                    <div class="overview-icon icon-blue"><i class="fas fa-user-plus"></i></div>
                    <div><span>Today's Patients</span><h3><?php echo $today_patients; ?></h3></div>
                </div>
                <div class="overview-item">
                    <div class="overview-icon icon-green"><i class="fas fa-calendar-day"></i></div>
                    <div><span>Today's Appointments</span><h3><?php echo $today_appts; ?></h3></div>
                </div>
                <div class="overview-item">
                    <div class="overview-icon icon-purple"><i class="fas fa-chart-line"></i></div>
                    <div><span>Total Appointments</span><h3><?php echo $total_appointments; ?></h3></div>
                </div>
                <div class="overview-item">
                    <div class="overview-icon icon-orange"><i class="fas fa-folder"></i></div>
                    <div><span>Medical Records</span><h3><?php echo $total_records; ?></h3></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Completed'],
            datasets: [{ data: [<?php echo $pending_count; ?>,
                <?php echo $completed_count; ?>], backgroundColor: ['#F59E0B', '#10B981'], borderWidth: 0 }]
        },
        options: { plugins: { legend: { position: 'right' } },
        cutout: '65%' }
    });

    new Chart(document.getElementById('monthChart'), {
        type: 'bar',
        data: {
            labels: [<?php echo implode(",", $months); ?>],
            datasets: [{ label: 'Appointments',
                data: [<?php echo implode(",", $counts); ?>],
                backgroundColor: '#14919B', borderRadius: 6 }]
        },
        options: { maintainAspectRatio: false, 
        plugins: { legend: { display: false } } }
    });
</script>

<?php include "../includes/footer.php"; ?>