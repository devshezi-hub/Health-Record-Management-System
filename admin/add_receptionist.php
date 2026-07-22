<?php
    session_start();
    include "../config/db_connect.php";

    if(!isset($_SESSION['user_id']) || ($_SESSION['role']) != 'admin') {
        header("Location: ../index.php");
        exit();
    }

    if(isset($_POST['submit'])) {
        $full_name = $_POST['full_name'];
        $contact = $_POST['contact'];
        $address = $_POST['address'];
        $username = $_POST['username'];
        $email = $_POST['email'];

        $check = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ? OR email = ?");
        mysqli_stmt_bind_param($check, "ss", $username, $email);
        mysqli_stmt_execute($check);
        $check_result = mysqli_stmt_get_result($check);

        if(mysqli_num_rows($check_result) > 0) {
            echo "<script>alert('This username or email is already registered. Please use a different one.'); window.history.back();</script>";
            exit();
        }

        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = "receptionist";

        $stmt = mysqli_prepare($conn, "INSERT INTO users (full_name, contact, address, username, email, password, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssssss", $full_name, $contact, $address, $username, $email, $password, $role);
        mysqli_stmt_execute($stmt);
        header("Location: manage_users.php");
        exit();
    }
?>
<?php include "../includes/header.php"; ?>
<link rel="stylesheet" href="../assets/css/add_patients.css">
<?php include "../includes/sidebar.php"; ?>

<div class="main-content">
    <div class="patient-card">
        <div class="page-header">
            <h2>Add New Receptionist</h2>
            <p>Register a new receptionist into the hospital system.</p>
        </div>
        <form action="add_receptionist.php" method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" required>
                </div>
                <div class="form-group">
                    <label>Contact</label>
                    <input type="text" name="contact" required>
                </div>
                <div class="form-group full-width">
                    <label>Address</label>
                    <textarea name="address" rows="3" required></textarea>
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
                    <i class="fas fa-user-plus"></i>
                    Add Receptionist
                </button>
            </div>
        </form>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
<script>
    document.querySelector('.toggle-password').addEventListener('click', function() {
        const passwordField = document.getElementById('password');
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            this.classList.remove('fa-eye');
            this.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            this.classList.remove('fa-eye-slash');
            this.classList.add('fa-eye');
        }
    });
</script>