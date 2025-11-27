<?php 
require_once 'connect.php';
header('Content-Type: application/json');

$search = isset($_GET['search']) ? $_GET['search'] : '';
$dept = isset($_GET['dept']) ? $_GET['dept'] : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 5;
$offset = ($page - 1 ) * $limit;


$sql = " WHERE stat = 0";
$params = [];
$types = '';

if ($search !== ''){
    $sql .= " AND (last_name like ? 
    or first_name like ? 
    or middle_name like ?)";
    $likes = "%{$search}%";
    $params[] = $likes;
    $params[] = $likes;
    $params[] = $likes;
    $types .= "sss";

}

if ($dept !== ''){
    $sql.=" AND department = ?";
    $params[] = $dept;
    $types .= "s";
}

$count = "SELECT COUNT(*) as cnt FROM employees " . $sql;
$stmt = $conn->prepare($count);

if($types !== ''){
    $refs=[];
    foreach($params as $key => $value){
        $refs[$key] = &$params[$key];
    }$stmt->bind_param($types, ...$refs);
}

$stmt->execute();
$result = $stmt->get_result();
$totalRows = (int) $result->fetch_assoc()['cnt'];
$stmt->close();

$totalPages = ceil($totalRows/ $limit);

$fetch = "SELECT id, last_name, first_name, middle_name, department, position, mobile_number 
FROM employees {$sql} 
ORDER BY id DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($fetch);

$paramsLimit = $params;
$typesLimit = $types. 'ii';
$paramsLimit[]=$limit;
$paramsLimit[]=$offset;

$refs = [];
foreach($paramsLimit as $key=>$value){
    $refs[$key] = &$paramsLimit[$key];
}
$stmt->bind_param($typesLimit, ...$refs);
$stmt->execute();
$result=$stmt->get_result();
$rows = $result->fetch_all(MYSQLI_ASSOC);

foreach($rows as $r){
    if($r['middle_name'] === 'N/A'){
        $r['middle_name'] = '';
    }
}
$stmt->close();
$conn->close();


echo json_encode([
    "success" => true,
    "data" => $rows,
    "page" => $page,
    "totalPages" => $totalPages,
    "totalrows" => $totalRows
]);
?>