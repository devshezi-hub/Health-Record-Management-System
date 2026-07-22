<?php
session_start();
include "../config/db_connect.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' OR username='$username'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Email or username already exists!";
    } else {
        $query1 = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password', 'doctor')";
        if (mysqli_query($conn, $query1)) {
            $user_id = mysqli_insert_id($conn);
            
            $query2 = "INSERT INTO doctors (user_id, full_name, specialization, contact, email) 
                       VALUES ('$user_id', '$full_name', '$specialization', '$contact', '$email')";
            if (mysqli_query($conn, $query2)) {
                $success = "Doctor added successfully!";
            } else {
                $error = "Failed to add doctor details!";
            }
        } else {
            $error = "Failed to create user account!";
        }
    }
}
?>

<?php include "../includes/header.php"; ?>
<link rel="stylesheet" href="../assets/css/add_doctor.css">
<script src="../assets/js/toggle_password.js"></script>
<?php include "../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="page-header">
        <h2>Add New Doctor</h2>
        <p>Register a new doctor into the hospital system.</p>
    </div>

    <div class="doctor-form-card">
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form action="add_doctor.php" method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" placeholder="Dr. Muhammad Ali" required>
                </div>
                <div class="form-group">
                    <label>Specialization</label>
                    <select name="specialization" required>
                        <option value="">Select Specialization</option>
                        <option value="Cardiologist">Cardiologist</option>
                        <option value="Dermatologist">Dermatologist</option>
                        <option value="Neurologist">Neurologist</option>
                        <option value="Orthopedic">Orthopedic</option>
                        <option value="Pediatrician">Pediatrician</option>
                        <option value="Psychiatrist">Psychiatrist</option>
                        <option value="Radiologist">Radiologist</option>
                        <option value="Surgeon">Surgeon</option>
                        <option value="General Physician">General Physician</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Contact</label>
                    <input type="text" name="contact" placeholder="03XX-XXXXXXX" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="doctor@hospital.com" required>
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="dr_ali" required>
                </div>
                <div class="form-group">
    <label>Password</label>
    <div class="password-wrapper">
        <input type="password" name="password" id="password" placeholder="Enter password" required>
        <i class="fas fa-eye toggle-password" style="position:absolute;right:15px;top:50%;transform:translateY(-50%);cursor:pointer;color:#6b7280;font-size:18px;"></i>
    </div>
</div>
            </div>
            <div class="form-actions">
                <button type="submit" name="submit">
                    <i class="fas fa-user-md"></i> Add Doctor
                </button>
            </div>
        </form>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
