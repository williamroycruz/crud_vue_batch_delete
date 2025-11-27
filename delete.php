<?php  
require_once 'connect.php';

if(isset($_POST['id'])){
    $id = $_POST['id'];

    $sql = "UPDATE employees 
    SET stat = 1 
    WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);

    if($stmt->execute()){
        echo json_encode(["status" => "success"]);
    }else{
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
    $stmt->close();
}else{
    echo json_encode(["status" => "error", "message" => "No ID Provided"]);
}


?>
