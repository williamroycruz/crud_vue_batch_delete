<?php
require_once 'connect.php';
header('Content-Type: Application/json');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($id <= 0){
    $err = array("success" => false, "message" => "No Data Found");
    echo json_encode($err);
    exit;
}

$sql = "SELECT id, last_name, first_name, middle_name, department, position, mobile_number 
        from employees 
        where id = ? and stat = 0 ";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();


$stmt->close();

if ($row){
    echo json_encode(["success" => true, "data" => $row]);
}else {
    echo json_encode($err);
}



?>