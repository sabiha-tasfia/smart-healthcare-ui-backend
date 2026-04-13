<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

include '../config/database.php';

$patient_id = $_GET['patient_id'] ?? 0;

if ($patient_id == 0) {
    echo json_encode(['success' => false, 'message' => 'Patient ID required']);
    exit;
}

$sql = "SELECT patient_id, name, email, phone, dob, address, created_at 
        FROM patients WHERE patient_id = '$patient_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $patient = $result->fetch_assoc();
    echo json_encode(['success' => true, 'patient' => $patient]);
} else {
    echo json_encode(['success' => false, 'message' => 'Patient not found']);
}

$conn->close();
?>