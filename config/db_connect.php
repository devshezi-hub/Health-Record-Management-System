<?php
$server_name = "localhost";
$username = "root";
$password = "";
$database_name = "health_record_db";

$conn = mysqli_connect($server_name, $username, $password, $database_name);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
