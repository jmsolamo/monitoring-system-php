<?php
require_once 'config.php';

$type = $_GET['type'] ?? '';

if ($type === 'drivers') {
    $result = $conn->query("SELECT id, name FROM drivers ORDER BY name");
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);
} elseif ($type === 'vehicles') {
    $result = $conn->query("SELECT id, plate_number FROM vehicles ORDER BY plate_number");
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);
} elseif ($type === 'destinations') {
    $result = $conn->query("SELECT id, name FROM destinations ORDER BY name");
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);
}
?>
