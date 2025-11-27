<?php
require_once 'connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}


$last_name = trim($_POST['last_name'] ?? '');
$first_name = trim($_POST['first_name'] ??'');
$middle_name = trim($_POST['middle_name'] ??'');
$department = trim($_POST['department'] ??'');
$position = trim($_POST['position'] ??'');
$mobile_number = trim($_POST['mobile_number'] ??'');

$error=[];
if($last_name == '') $error[] = 'Last Name is required';
if($first_name == '') $error[] = 'Last Name is required';
if($department == '') $error[] = 'Last Name is required';
if($position == '') $error[] = 'Last Name is required';


$sql = "INSERT into employees(last_name, first_name, middle_name, department, position, mobile_number) values (?,?,?,?,?,?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ssssss', $last_name, $first_name, $middle_name, $department, $position, $mobile_number);
$ok = $stmt->execute();


if ($ok) {
    $stmt->close(); 
    exit;                        
}else{ 
    die("Execution failed: " . $stmt->error);
}
?>