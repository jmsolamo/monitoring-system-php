<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'error' => 'Not authenticated']);
        exit();
    }
    
    $date = $data['date'];
    $driver_id = $data['driver_id'];
    $vehicle_id = $data['vehicle_id'];
    $destination_id = $data['destination_id'];
    $jo_number = $data['jo_number'];
    $total_expenses = $data['total_expenses'];
    $actual_liters = $data['actual_liters'];
    $fuel_amount = $data['fuel_amount'];
    $toll_fee = $data['toll_fee'];
    $pier_expenses = $data['pier_expenses'];
    $particulars = $data['particulars'];
    $repair_amount = $data['repair_amount'];
    $meals = $data['meals'];
    $load_amount = $data['load_amount'];
    $contingency = $data['contingency'];
    $contingency_amount = $data['contingency_amount'];
    $user_id = $_SESSION['user_id'];
    
    $stmt = $conn->prepare("INSERT INTO expenses (date, driver_id, vehicle_id, destination_id, jo_number, total_expenses, actual_liters, fuel_amount, toll_fee, pier_expenses, particulars, repair_amount, meals, load_amount, contingency, contingency_amount, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param("siiisdddddsdddsdi", $date, $driver_id, $vehicle_id, $destination_id, $jo_number, $total_expenses, $actual_liters, $fuel_amount, $toll_fee, $pier_expenses, $particulars, $repair_amount, $meals, $load_amount, $contingency, $contingency_amount, $user_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to save expense']);
    }
}
?>
