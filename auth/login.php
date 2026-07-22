<?php
session_start();
include "../config/db_connect.php";

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);
    if (!password_verify($password, $row['password'])) {
        echo "Invalid username or password.";
        exit();
    }
    $_SESSION['user_id'] = $row['user_id'];
    $_SESSION['role'] = $row['role'];
    $_SESSION['email'] = $row['email'];
    $_SESSION['username'] = $row['username'];

    if ($row['role'] == 'admin') {
        header("Location: ../admin/dashboard.php");
    } elseif ($row['role'] == 'doctor') {
        header("Location: ../doctor/dashboard.php");
    } elseif ($row['role'] == 'patient') {
        header("Location: ../patient/dashboard.php");
    } elseif ($row['role'] == 'receptionist') {
        header("location: ../receptionist/dashboard.php");
    }
    exit();
} else {
    echo "Invalid username or password.";
}
