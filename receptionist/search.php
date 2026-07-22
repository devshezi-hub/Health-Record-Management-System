<?php
include "../config/db_connect.php";

$q = mysqli_real_escape_string($conn, $_GET['q']);
$type = isset($_GET['type']) ? $_GET['type'] : 'patient';

if ($type == 'patient') {
    $query = "SELECT patient_id as id, full_name as name, contact as phone, gender, dob, address FROM patients 
              WHERE full_name LIKE '%$q%' OR contact LIKE '%$q%' ORDER BY full_name ASC LIMIT 10";
} else if ($type == 'doctor') {
    $query = "SELECT doctor_id as id, full_name as name, specialization, contact as phone, email 
              FROM doctors WHERE full_name LIKE '%$q%' OR specialization LIKE '%$q%' ORDER BY full_name ASC LIMIT 10";
}

$result = mysqli_query($conn, $query);
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);
