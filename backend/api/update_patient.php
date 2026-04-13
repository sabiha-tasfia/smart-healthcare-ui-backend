<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

include '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

$patient_id = $data['patient_id'] ?? 0;
$name = $data['name'] ?? '';
$phone = $data['phone'] ?? '';
$address = $data['address'] ?? '';

if ($patient_id == 0) {
    echo json_encode(['success' => false, 'message' => 'Patient ID required']);
    exit;
}

$sql = "UPDATE patients SET name='$name', phone='$phone', address='$address' 
        WHERE patient_id='$patient_id'";

if ($conn->query($sql) === TRUE) {
    echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
}

$conn->close();
?>