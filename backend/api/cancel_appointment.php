<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

include '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

$appointment_id = $data['appointment_id'] ?? 0;
$patient_id = $data['patient_id'] ?? 0;

if ($appointment_id == 0 || $patient_id == 0) {
    echo json_encode(['success' => false, 'message' => 'Appointment ID and Patient ID required']);
    exit;
}

// Verify appointment belongs to this patient
$verify_sql = "SELECT appointment_id FROM appointments 
               WHERE appointment_id = '$appointment_id' AND patient_id = '$patient_id'";
$verify_result = $conn->query($verify_sql);

if ($verify_result->num_rows == 0) {
    echo json_encode(['success' => false, 'message' => 'Appointment not found or unauthorized']);
    exit;
}

// Cancel appointment
$sql = "UPDATE appointments SET status = 'cancelled' WHERE appointment_id = '$appointment_id'";

if ($conn->query($sql) === TRUE) {
    echo json_encode(['success' => true, 'message' => 'Appointment cancelled successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
}

$conn->close();
?>