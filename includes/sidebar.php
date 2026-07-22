<div class="sidebar">

    <div class="sidebar-logo">
        <div class="sidebar-logo-icon">
            <i class="fas fa-heart-pulse"></i>
        </div>
        <p>MediCare HRS</p>
    </div>

    <div class="sidebar-links" style="flex-grow:1;">
        <?php if($_SESSION['role'] == 'admin'): ?>
            <a href="../admin/dashboard.php">
                <i class="fas fa-house" style="display:inline-block;width:22px;margin-right:10px;text-align:center;"></i> Dashboard
            </a>
            <a href="../admin/manage_doctors.php">
                <i class="fas fa-user-doctor" style="display:inline-block;width:22px;margin-right:10px;text-align:center;"></i> Doctors
            </a>
            <a href="../admin/add_doctor.php">
                <i class="fas fa-user-plus" style="display:inline-block;width:22px;margin-right:10px;text-align:center;"></i> Add Doctor
            </a>
            <a href="../admin/manage_users.php">
                <i class="fas fa-users" style="display:inline-block;width:22px;margin-right:10px;text-align:center;"></i> Users
            </a>
            <a href="../admin/manage_patients.php">
                <i class="fas fa-user-injured" style="display:inline-block;width:22px;margin-right:10px;text-align:center;"></i> Patients
            </a>
            <a href="../admin/view_appointments.php">
                <i class="fas fa-calendar-check" style="display:inline-block;width:22px;margin-right:10px;text-align:center;"></i> All Appointments
            </a>
            <a href="../admin/add_receptionist.php">
                <i class="fas fa-user-nurse" style="display:inline-block;width:22px;margin-right:10px;text-align:center;"></i> Add Receptionist
            </a>
        <?php elseif($_SESSION['role'] == 'doctor'): ?>
            <a href="../doctor/dashboard.php">
                <i class="fas fa-house" style="display:inline-block;width:22px;margin-right:10px;text-align:center;"></i> Dashboard
            </a>
            <a href="../doctor/view_appointments.php">
                <i class="fas fa-calendar-check" style="display:inline-block;width:22px;margin-right:10px;text-align:center;"></i> Appointments
            </a>
            <a href="../doctor/add_record.php">
                <i class="fas fa-notes-medical" style="display:inline-block;width:22px;margin-right:10px;text-align:center;"></i> Add Record
            </a>
            <a href="../doctor/add_prescription.php">
                <i class="fas fa-pills" style="display:inline-block;width:22px;margin-right:10px;text-align:center;"></i> Add Prescription
            </a>
            <a href="../doctor/view_prescriptions.php">
                <i class="fas fa-file-prescription" style="display:inline-block;width:22px;margin-right:10px;text-align:center;"></i> View Prescriptions
            </a>
        <?php elseif($_SESSION['role'] == 'receptionist'): ?>
            <a href="../receptionist/dashboard.php">
                <i class="fas fa-house" style="display:inline-block;width:22px;margin-right:10px;text-align:center;"></i> Dashboard
            </a>
            <a href="../receptionist/book_appointment.php">
                <i class="fas fa-calendar-plus" style="display:inline-block;width:22px;margin-right:10px;text-align:center;"></i> Book Appointment
            </a>
            <a href="../receptionist/add_patient.php">
                <i class="fas fa-user-plus" style="display:inline-block;width:22px;margin-right:10px;text-align:center;"></i> Add Patient
            </a>
            <a href="../receptionist/manage_appointments.php">
                <i class="fas fa-calendar-days" style="display:inline-block;width:22px;margin-right:10px;text-align:center;"></i> Manage Appointments
            </a>
        <?php elseif($_SESSION['role'] == 'patient'): ?>
            <a href="../patient/dashboard.php">
                <i class="fas fa-house" style="display:inline-block;width:22px;margin-right:10px;text-align:center;"></i> Dashboard
            </a>
            <a href="../patient/my_records.php">
                <i class="fas fa-file-medical" style="display:inline-block;width:22px;margin-right:10px;text-align:center;"></i> My Records
            </a>
            <a href="../patient/my_appointments.php">
                <i class="fas fa-calendar-check" style="display:inline-block;width:22px;margin-right:10px;text-align:center;"></i> My Appointments
            </a>
        <?php endif; ?>
    </div>
    <a href="../auth/logout.php" class="logout-link">
        <i class="fas fa-right-from-bracket" style="display:inline-block;width:22px;margin-right:10px;text-align:center;"></i> Logout
    </a>

</div>