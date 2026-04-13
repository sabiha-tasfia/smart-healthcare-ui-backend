<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

include '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

$name = $data['name'] ?? '';
$email = $data['email'] ?? '';
$phone = $data['phone'] ?? '';
$dob = $data['dob'] ?? '';
$address = $data['address'] ?? '';
$password = md5($data['password'] ?? '');

// Check required fields
if (empty($name) || empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Name, email and password are required']);
    exit;
}

// Check if email already exists
$check_sql = "SELECT patient_id FROM patients WHERE email = '$email'";
$check_result = $conn->query($check_sql);

if ($check_result->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Email already registered']);
    exit;
}

// Insert new patient
$sql = "INSERT INTO patients (name, email, phone, dob, address, password) 
        VALUES ('$name', '$email', '$phone', '$dob', '$address', '$password')";

if ($conn->query($sql) === TRUE) {
    $patient_id = $conn->insert_id;
    echo json_encode([
        'success' => true, 
        'message' => 'Registration successful',
        'patient_id' => $patient_id,
        'name' => $name,
        'email' => $email
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
}

$conn->close();
?>