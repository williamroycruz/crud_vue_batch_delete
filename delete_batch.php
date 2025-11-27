<?php
require_once 'connect.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$ids = $data['ids'];

$idList = implode(',', $ids);
$sql = "UPDATE employees SET stat = 1 WHERE id IN ($idList)";
if ($conn->query($sql)) {
    echo json_encode(["success" => true, "data" => $idList]);
} else {
    echo json_encode(["success" => false, "message" => $conn->error]);
}
$conn->close();