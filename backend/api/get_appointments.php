<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

include '../config/database.php';

$patient_id = $_GET['patient_id'] ?? 0;

if ($patient_id == 0) {
    echo json_encode(['success' => false, 'message' => 'Patient ID required']);
    exit;
}

$sql = "SELECT a.*, d.name as doctor_name, d.specialty 
        FROM appointments a 
        JOIN doctors d ON a.doctor_id = d.doctor_id 
        WHERE a.patient_id = '$patient_id' 
        ORDER BY a.appointment_date DESC";

$result = $conn->query($sql);

$appointments = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $appointments[] = $row;
    }
}

echo json_encode(['success' => true, 'appointments' => $appointments]);
$conn->close();
?>