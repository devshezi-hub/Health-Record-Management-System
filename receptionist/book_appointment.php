<?php
session_start();
include "../config/db_connect.php";

if(!isset($_SESSION['user_id']) || ($_SESSION['role']) != 'receptionist') {
    header("Location: ../index.php");
    exit();
}

if(isset($_POST['submit'])) {
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $appt_date = $_POST['appt_date'];
    $appt_time = $_POST['appt_time'];
    $status = "Pending";

    $stmt = mysqli_prepare($conn, "INSERT INTO appointments (patient_id, doctor_id, appt_date, appt_time, status) 
    VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iisss", $patient_id, $doctor_id, $appt_date, $appt_time, $status);
    mysqli_stmt_execute($stmt);
    header("Location: dashboard.php");
    exit();
}

$total_patients = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM patients"));
$total_doctors = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM doctors"));
$today_appointments = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM appointments WHERE appt_date=CURDATE()"));
?>

<?php include "../includes/header.php"; ?>
<link rel="stylesheet" href="../assets/css/book_appointments.css">
<?php include "../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="page-header">
        <h2>Book Appointment</h2>
        <p>Schedule a new appointment for a patient.</p>
    </div>

    <!-- Stats Row -->
    <div class="stats-row">
        <div class="summary-box patient">
            <div class="summary-icon"><i class="fas fa-user-injured"></i></div>
            <div>
                <span>Total Patients</span>
                <h3><?php echo $total_patients; ?></h3>
            </div>
        </div>
        <div class="summary-box doctor">
            <div class="summary-icon"><i class="fas fa-user-doctor"></i></div>
            <div>
                <span>Total Doctors</span>
                <h3><?php echo $total_doctors; ?></h3>
            </div>
        </div>
        <div class="summary-box appointment">
            <div class="summary-icon"><i class="fas fa-calendar-check"></i></div>
            <div>
                <span>Today's Appointments</span>
                <h3><?php echo $today_appointments; ?></h3>
            </div>
        </div>
    </div>

    <!-- Booking Layout -->
    <div class="booking-layout">
        <div class="booking-card">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-calendar-plus"></i></div>
                <div>
                    <h3>Appointment Details</h3>
                    <p>Search and select patient & doctor below.</p>
                </div>
            </div>

            <form action="book_appointment.php" method="POST">
                <div class="form-grid">

                    <!-- ========================================== -->
                    <!-- PATIENT SEARCH + DROPDOWN -->
                    <!-- ========================================== -->
                    <div class="form-group full-width">
                        <label>Search Patient</label>
                        <div class="search-input-wrapper">
                            <i class="fas fa-search"></i>
                            <input type="text" id="patientSearch" placeholder="Search patient name or contact..." onkeyup="filterPatients()">
                        </div>
                        
                        <label style="margin-top:12px;">Select Patient</label>
                        <select name="patient_id" id="patientSelect" size="5" required>
                            <option value="">-- Select Patient --</option>
                            <?php 
                            $patients = mysqli_query($conn, "SELECT * FROM patients ORDER BY full_name ASC");
                            while($p = mysqli_fetch_assoc($patients)) { 
                            ?>
                            <option value="<?php echo $p['patient_id']; ?>">
                                <?php echo $p['full_name']; ?> | <?php echo $p['contact']; ?>
                            </option>
                            <?php } ?>
                        </select>
                        <div class="result-count" id="patientCount">
                            Showing <?php echo $total_patients; ?> patients
                        </div>
                    </div>

                    <!-- ========================================== -->
                    <!-- DOCTOR SEARCH + DROPDOWN -->
                    <!-- ========================================== -->
                    <div class="form-group full-width">
                        <label>Search Doctor</label>
                        <div class="search-input-wrapper">
                            <i class="fas fa-search"></i>
                            <input type="text" id="doctorSearch" placeholder="Search doctor name or specialization..." onkeyup="filterDoctors()">
                        </div>
                        
                        <label style="margin-top:12px;">Select Doctor</label>
                        <select name="doctor_id" id="doctorSelect" size="5" required>
                            <option value="">-- Select Doctor --</option>
                            <?php 
                            $doctors = mysqli_query($conn, "SELECT * FROM doctors ORDER BY full_name ASC");
                            while($d = mysqli_fetch_assoc($doctors)) { 
                            ?>
                            <option value="<?php echo $d['doctor_id']; ?>">
                                <?php echo $d['full_name']; ?> | <?php echo $d['specialization']; ?>
                            </option>
                            <?php } ?>
                        </select>
                        <div class="result-count" id="doctorCount">
                            Showing <?php echo $total_doctors; ?> doctors
                        </div>
                    </div>

                    <!-- Date & Time -->
                    <div class="form-group">
                        <label>Appointment Date</label>
                        <input type="date" name="appt_date" required>
                    </div>
                    <div class="form-group">
                        <label>Appointment Time</label>
                        <input type="time" name="appt_time" required>
                    </div>

                    <!-- Info Box -->
                    <div class="full-width info-box">
                        <i class="fas fa-circle-info"></i>
                        Every appointment will be saved with <strong>Pending</strong> status.
                    </div>

                    <!-- Submit Button -->
                    <div class="full-width button-row">
                        <button type="submit" name="submit">
                            <i class="fas fa-calendar-check"></i> Book Appointment
                        </button>
                    </div>

                </div>
            </form>
        </div>

        <!-- ========================================== -->
        <!-- SIDE PANEL -->
        <!-- ========================================== -->
        <div class="side-panel">
            <div class="guide-card">
                <h3><i class="fas fa-clipboard-list"></i> Appointment Guidelines</h3>
                <ul>
                    <li>Search and select the correct patient.</li>
                    <li>Search and select the correct doctor.</li>
                    <li>Choose the appointment date carefully.</li>
                    <li>Verify appointment time.</li>
                    <li>Status will be Pending after booking.</li>
                </ul>
            </div>
            <div class="quick-card">
                <h3><i class="fas fa-chart-column"></i> Quick Stats</h3>
                <div class="quick-item">
                    <span>Patients</span>
                    <strong><?php echo $total_patients; ?></strong>
                </div>
                <div class="quick-item">
                    <span>Doctors</span>
                    <strong><?php echo $total_doctors; ?></strong>
                </div>
                <div class="quick-item">
                    <span>Today's Appointments</span>
                    <strong><?php echo $today_appointments; ?></strong>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// ==========================================
// FILTER PATIENTS
// ==========================================
function filterPatients() {
    const input = document.getElementById('patientSearch');
    const filter = input.value.toLowerCase();
    const select = document.getElementById('patientSelect');
    const options = select.getElementsByTagName('option');
    let count = 0;
    
    for (let i = 0; i < options.length; i++) {
        const text = options[i].text.toLowerCase();
        if (text.includes(filter) || options[i].value === '') {
            options[i].style.display = '';
            if (options[i].value !== '') count++;
        } else {
            options[i].style.display = 'none';
        }
    }
    document.getElementById('patientCount').textContent = 'Showing ' + count + ' patients';
}

// ==========================================
// FILTER DOCTORS
// ==========================================
function filterDoctors() {
    const input = document.getElementById('doctorSearch');
    const filter = input.value.toLowerCase();
    const select = document.getElementById('doctorSelect');
    const options = select.getElementsByTagName('option');
    let count = 0;
    
    for (let i = 0; i < options.length; i++) {
        const text = options[i].text.toLowerCase();
        if (text.includes(filter) || options[i].value === '') {
            options[i].style.display = '';
            if (options[i].value !== '') count++;
        } else {
            options[i].style.display = 'none';
        }
    }
    document.getElementById('doctorCount').textContent = 'Showing ' + count + ' doctors';
}

// ==========================================
// CLEAR SEARCH ON ESCAPE
// ==========================================
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const patientSearch = document.getElementById('patientSearch');
        const doctorSearch = document.getElementById('doctorSearch');
        if (document.activeElement === patientSearch) {
            patientSearch.value = '';
            filterPatients();
        }
        if (document.activeElement === doctorSearch) {
            doctorSearch.value = '';
            filterDoctors();
        }
    }
});
</script>

<?php include "../includes/footer.php"; ?>