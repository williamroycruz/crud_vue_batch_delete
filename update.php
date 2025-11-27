<?php
require_once 'connect.php';
   
$id = (int)$_POST['id'] ?? 0;
$last_name = trim($_POST['last_name'] ?? '');
$first_name = trim($_POST['first_name'] ??'');
$middle_name = trim($_POST['middle_name'] ??'');
$department = trim($_POST['department'] ??'');
$position = trim($_POST['position'] ??'');
$mobile_number = trim($_POST['mobile_number'] ??'');

if($id <= 0){
    die("Invalid ID");
}

$sql = "UPDATE employees 
        set last_name = ?, first_name = ?, middle_name = ?, department = ?, position = ?, mobile_number = ? 
        where id = ? 
        limit 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ssssssi', $last_name, $first_name, $middle_name, $department, $position, $mobile_number, $id);
$stmt->execute();
$stmt->close();

exit;

?>