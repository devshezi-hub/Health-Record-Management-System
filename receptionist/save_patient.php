<?php
    session_start();
    include "../config/db_connect.php";

    if(!ISSET($_SESSION['user_id']) || ($_SESSION['role']) != 'receptionist') {
        header("Location: ../index.php");
        exit();
    }

    if(isset($_POST['submit'])) {
        $full_name = $_POST['full_name'];
        $gender = $_POST['gender'];
        $dob = $_POST['dob'];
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
        $role = "patient";

      $stmt1 = mysqli_prepare($conn, "INSERT INTO users (username, email, password, role)
      VALUES (?, ?, ?, ?)");
      mysqli_stmt_bind_param($stmt1, "ssss", $username, $email, $password, $role);
      mysqli_stmt_execute($stmt1);
      $user_id = mysqli_insert_id($conn);

      $stmt2 = mysqli_prepare($conn, "INSERT INTO patients (user_id, full_name, gender, dob, contact, address)
VALUES (?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt2, "isssss", $user_id, $full_name, $gender, $dob, $contact, $address);
mysqli_stmt_execute($stmt2);
header("Location: dashboard.php");
exit();

    }

?>