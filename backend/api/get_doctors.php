<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

include '../config/database.php';

$sql = "SELECT doctor_id, name, specialty, email, phone FROM doctors";
$result = $conn->query($sql);

$doctors = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $doctors[] = $row;
    }
}

echo json_encode(['success' => true, 'doctors' => $doctors]);
$conn->close();
?>