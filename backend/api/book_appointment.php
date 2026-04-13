<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

include '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

$patient_id = $data['patient_id'] ?? 0;
$doctor_id = $data['doctor_id'] ?? 0;
$appointment_date = $data['date'] ?? '';
$appointment_time = $data['time'] ?? '';
$reason = $data['reason'] ?? '';

// Check required fields
if ($patient_id == 0 || $doctor_id == 0 || empty($appointment_date) || empty($appointment_time)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

// Check if patient exists
$check_patient = "SELECT patient_id FROM patients WHERE patient_id = '$patient_id'";
$patient_result = $conn->query($check_patient);

if ($patient_result->num_rows == 0) {
    echo json_encode(['success' => false, 'message' => 'Patient not found']);
    exit;
}

// Check if doctor exists
$check_doctor = "SELECT doctor_id FROM doctors WHERE doctor_id = '$doctor_id'";
$doctor_result = $conn->query($check_doctor);

if ($doctor_result->num_rows == 0) {
    echo json_encode(['success' => false, 'message' => 'Doctor not found']);
    exit;
}

// Insert appointment
$sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, reason, status) 
        VALUES ('$patient_id', '$doctor_id', '$appointment_date', '$appointment_time', '$reason', 'pending')";

if ($conn->query($sql) === TRUE) {
    echo json_encode([
        'success' => true, 
        'message' => 'Appointment booked successfully',
        'appointment_id' => $conn->insert_id
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
}

$conn->close();
?>