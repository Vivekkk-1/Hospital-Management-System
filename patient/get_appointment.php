<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request']);
    exit;
}

$appointmentId = intval($_GET['id']);

// Fetch appointment details
$stmt = $conn->prepare("SELECT * FROM appointments WHERE id = ? AND patient_id = ?");
$stmt->bind_param("ii", $appointmentId, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(['error' => 'Appointment not found']);
    exit;
}

$appointment = $result->fetch_assoc();
$stmt->close();

// Output appointment details in JSON format
echo json_encode($appointment);
?>
