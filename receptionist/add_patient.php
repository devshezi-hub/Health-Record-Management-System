<?php
session_start();
include "../config/db_connect.php";

if(!isset($_SESSION['user_id']) || ($_SESSION['role']) != 'receptionist') {
    header("Location: ../index.php");
    exit();
}
?>

<?php include "../includes/header.php"; ?>
<link rel="stylesheet" href="../assets/css/add_patients.css">
<script src="../assets/js/toggle_password.js"></script>
<?php include "../includes/sidebar.php"; ?>

<div class="main-content">
    <h2>Welcome, <?php echo $_SESSION['username']; ?></h2>
    
    <div class="patient-card">
        <div class="page-header">
            <h2>Add New Patient</h2>
            <p>Register a new patient into the hospital system.</p>
        </div>
        <form action="save_patient.php" method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" required>
                </div>
                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Date of Birth</label>
                    <input type="date" name="dob" required>
                </div>
                <div class="form-group">
                    <label>Contact</label>
                    <input type="text" name="contact" required>
                </div>
                <div class="form-group full-width">
                    <label>Address</label>
                    <textarea name="address" rows="4" required></textarea>
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group full-width">
    <label>Password</label>
    <div class="password-wrapper" style="position:relative;">
        <input type="password" name="password" id="password" placeholder="Enter password" required>
        <i class="fas fa-eye toggle-password" style="position:absolute;right:15px;top:50%;transform:translateY(-50%);cursor:pointer;color:#6b7280;font-size:18px;"></i>
    </div>
</div>
            </div>
            <div class="form-actions">
                <button type="submit" name="submit">
                    <i class="fas fa-user-plus"></i> Add Patient
                </button>
            </div>
        </form>
    </div>
</div>

<?php include "../includes/footer.php"; ?>